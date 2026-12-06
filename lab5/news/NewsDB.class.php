<?php
declare(strict_types=1);

require_once __DIR__ . '/INewsDB.class.php';

/**
 * SQLite-хранилище новостей с перебором категорий и созданием RSS 2.0.
 */
class NewsDB implements INewsDB, IteratorAggregate
{
    /** Имя файла базы данных. */
    public const DB_NAME = 'news.db';

    /** Имя формируемого RSS-файла. */
    public const RSS_NAME = 'rss.xml';

    /** Заголовок RSS-канала. */
    public const RSS_TITLE = 'Последние новости';

    /** Адрес страницы новостной ленты. Замените на адрес сайта после публикации. */
    public const RSS_LINK = 'news.php';

    /** @var SQLite3|null Подключение к базе данных. */
    private ?SQLite3 $_db = null;

    /** @var array<int, string> Категории в формате id => название. */
    private array $items = [];

    /** @var string|null Ошибка инициализации базы данных. */
    private ?string $_error = null;

    /**
     * Открывает базу, создаёт таблицы при необходимости и загружает категории.
     */
    public function __construct()
    {
        $path = __DIR__ . '/' . self::DB_NAME;
        $needsSetup = !is_file($path) || filesize($path) === 0;

        try {
            $this->_db = new SQLite3($path, SQLITE3_OPEN_READWRITE | SQLITE3_OPEN_CREATE);
            $this->_db->enableExceptions(true);

            if ($needsSetup) {
                $this->createSchema();
            }
            $this->getCategories();
            if ($needsSetup) {
                $this->createRss();
            }
        } catch (Throwable $exception) {
            $this->_error = 'Невозможно создать или открыть базу данных.';
            error_log('NewsDB: ' . $exception->getMessage());
            $this->closeConnection();
        }
    }

    /**
     * Создаёт таблицы и заполняет список категорий в транзакции.
     */
    private function createSchema(): void
    {
        if ($this->_db === null) {
            return;
        }

        $this->_db->exec('BEGIN IMMEDIATE TRANSACTION');
        try {
            $this->_db->exec(
                'CREATE TABLE IF NOT EXISTS msgs (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    title TEXT NOT NULL,
                    category INTEGER NOT NULL,
                    description TEXT NOT NULL,
                    source TEXT NOT NULL,
                    datetime INTEGER NOT NULL
                )'
            );
            $this->_db->exec(
                'CREATE TABLE IF NOT EXISTS category (
                    id INTEGER PRIMARY KEY,
                    name TEXT NOT NULL
                )'
            );
            $this->_db->exec(
                "INSERT OR IGNORE INTO category (id, name) VALUES
                (1, 'Политика'), (2, 'Культура'), (3, 'Спорт')"
            );
            $this->_db->exec('COMMIT');
        } catch (Throwable $exception) {
            $this->_db->exec('ROLLBACK');
            throw $exception;
        }
    }

    /** Загружает категории в свойство items. */
    private function getCategories(): void
    {
        if ($this->_db === null) {
            return;
        }

        $result = $this->_db->query('SELECT id, name FROM category ORDER BY id');
        $this->items = [];
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $this->items[(int) $row['id']] = (string) $row['name'];
        }
        $result->finalize();
    }

    /** Возвращает итератор по категориям для foreach. */
    public function getIterator(): ArrayIterator
    {
        return new ArrayIterator($this->items);
    }

    /** Возвращает ошибку инициализации или null. */
    public function getError(): ?string
    {
        return $this->_error;
    }

    /** Возвращает подключение для классов-наследников. */
    protected function getDb(): ?SQLite3
    {
        return $this->_db;
    }

    /** Удаляет HTML-теги и пробелы по краям строки. */
    public function clearStr(string $data): string
    {
        return trim(strip_tags($data));
    }

    /** Приводит входное значение к целому числу. */
    public function clearInt(mixed $data): int
    {
        return (int) $data;
    }

    /** Добавляет новость и обновляет RSS-файл. */
    public function saveNews(string $title, int $category, string $description, string $source): bool
    {
        if ($this->_db === null) {
            return false;
        }

        try {
            $statement = $this->_db->prepare(
                'INSERT INTO msgs (title, category, description, source, datetime)
                 VALUES (:title, :category, :description, :source, :datetime)'
            );
            $statement->bindValue(':title', $title, SQLITE3_TEXT);
            $statement->bindValue(':category', $category, SQLITE3_INTEGER);
            $statement->bindValue(':description', $description, SQLITE3_TEXT);
            $statement->bindValue(':source', $source, SQLITE3_TEXT);
            $statement->bindValue(':datetime', time(), SQLITE3_INTEGER);

            $result = $statement->execute();
            if ($result === false) {
                return false;
            }
            $result->finalize();
            $this->createRss();
            return true;
        } catch (Throwable $exception) {
            error_log('NewsDB::saveNews: ' . $exception->getMessage());
            return false;
        }
    }

    /**
     * Возвращает новости в обратном порядке.
     *
     * @return list<array<string, int|string>>|false
     */
    public function getNews(): array|false
    {
        if ($this->_db === null) {
            return false;
        }

        try {
            $result = $this->_db->query(
                'SELECT msgs.id AS id, msgs.title AS title, category.name AS category,
                        msgs.description AS description, msgs.source AS source,
                        msgs.datetime AS datetime
                 FROM msgs
                 INNER JOIN category ON category.id = msgs.category
                 ORDER BY msgs.id DESC'
            );
            $items = [];
            while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
                $items[] = $row;
            }
            $result->finalize();
            return $items;
        } catch (Throwable $exception) {
            error_log('NewsDB::getNews: ' . $exception->getMessage());
            return false;
        }
    }

    /** Удаляет новость и пересоздаёт RSS. */
    public function deleteNews(int $id): bool
    {
        if ($this->_db === null || $id < 1) {
            return false;
        }

        try {
            $statement = $this->_db->prepare('DELETE FROM msgs WHERE id = :id');
            $statement->bindValue(':id', $id, SQLITE3_INTEGER);
            $result = $statement->execute();
            if ($result === false) {
                return false;
            }
            $result->finalize();

            if ($this->_db->changes() < 1) {
                return false;
            }

            $this->createRss();
            return true;
        } catch (Throwable $exception) {
            error_log('NewsDB::deleteNews: ' . $exception->getMessage());
            return false;
        }
    }

    /**
     * Генерирует RSS 2.0 с помощью DOMDocument.
     */
    public function createRss(): void
    {
        if ($this->_db === null || !class_exists(DOMDocument::class)) {
            return;
        }

        $news = $this->getNews();
        if ($news === false) {
            return;
        }

        $dom = new DOMDocument('1.0', 'UTF-8');
        $dom->formatOutput = true;
        $dom->preserveWhiteSpace = false;

        $rss = $dom->createElement('rss');
        $dom->appendChild($rss);

        $version = $dom->createAttribute('version');
        $version->value = '2.0';
        $rss->appendChild($version);

        $channel = $dom->createElement('channel');
        $rss->appendChild($channel);

        $title = $dom->createElement('title');
        $title->appendChild($dom->createTextNode(self::RSS_TITLE));
        $channel->appendChild($title);

        $link = $dom->createElement('link');
        $link->appendChild($dom->createTextNode(self::RSS_LINK));
        $channel->appendChild($link);

        foreach ($news as $newsItem) {
            $item = $dom->createElement('item');

            $itemTitle = $dom->createElement('title');
            $itemTitle->appendChild($dom->createTextNode((string) $newsItem['title']));
            $item->appendChild($itemTitle);

            $itemLink = $dom->createElement('link');
            $itemLink->appendChild($dom->createTextNode(
                self::RSS_LINK . '#news-' . (int) $newsItem['id']
            ));
            $item->appendChild($itemLink);

            $description = $dom->createElement('description');
            $cdata = str_replace(']]>', ']]]]><![CDATA[>', (string) $newsItem['description']);
            $description->appendChild($dom->createCDATASection($cdata));
            $item->appendChild($description);

            $pubDate = $dom->createElement('pubDate');
            $pubDate->appendChild($dom->createTextNode(
                date(DATE_RSS, (int) $newsItem['datetime'])
            ));
            $item->appendChild($pubDate);

            $category = $dom->createElement('category');
            $category->appendChild($dom->createTextNode((string) $newsItem['category']));
            $item->appendChild($category);

            $channel->appendChild($item);
        }

        $dom->save(__DIR__ . '/' . self::RSS_NAME);
    }

    /** Закрывает соединение SQLite3. */
    private function closeConnection(): void
    {
        if ($this->_db !== null) {
            $this->_db->close();
            $this->_db = null;
        }
    }

    /** Освобождает соединение. */
    public function __destruct()
    {
        $this->closeConnection();
    }
}
