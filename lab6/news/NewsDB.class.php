<?php
declare(strict_types=1);

require_once __DIR__ . '/INewsDB.class.php';

/**
 * Работа с новостной лентой через PDO и SQLite.
 *
 * При первичном запуске создание таблиц и заполнение категорий выполняются
 * в одной транзакции. При ошибке изменения откатываются.
 */
class NewsDB implements INewsDB, IteratorAggregate
{
    /** Имя файла базы данных. */
    public const DB_NAME = 'news.db';

    /** Имя RSS-файла. */
    public const RSS_NAME = 'rss.xml';

    /** Заголовок RSS-канала. */
    public const RSS_TITLE = 'Последние новости';

    /** Адрес страницы новостной ленты; замените на публичный URL сайта. */
    public const RSS_LINK = 'news.php';

    /** @var PDO|null Подключение PDO. */
    private ?PDO $_db = null;

    /** @var array<int, string> Категории в формате id => название. */
    private array $items = [];

    /** @var string|null Сообщение об ошибке инициализации. */
    private ?string $_error = null;

    /**
     * Открывает SQLite и при необходимости создаёт базу в транзакции.
     */
    public function __construct()
    {
        $path = __DIR__ . '/' . self::DB_NAME;
        $needsSetup = !is_file($path) || filesize($path) === 0;

        try {
            $this->_db = new PDO('sqlite:' . $path);
            $this->_db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Повторная инициализация также выполняется для неполной базы.
            if (!$needsSetup) {
                $check = $this->_db->query(
                    "SELECT name FROM sqlite_master WHERE type = 'table' AND name = 'category'"
                );
                $needsSetup = $check->fetch(PDO::FETCH_ASSOC) === false;
                $check->closeCursor();
            }

            if ($needsSetup) {
                $this->createSchemaTransaction();
            }

            $this->getCategories();
            if ($needsSetup) {
                $this->createRss();
            }
        } catch (PDOException $exception) {
            $this->logPdoError($exception);
            $this->_error = 'Невозможно создать или открыть базу данных.';
            $this->_db = null;
        }
    }

    /**
     * Создаёт таблицы и заполняет категории внутри одной транзакции.
     *
     * @throws PDOException При ошибке создания структуры.
     */
    private function createSchemaTransaction(): void
    {
        if ($this->_db === null) {
            return;
        }

        $this->_db->beginTransaction();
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
            $this->_db->commit();
        } catch (PDOException $exception) {
            if ($this->_db->inTransaction()) {
                $this->_db->rollBack();
            }
            $this->logPdoError($exception);
            $this->_error = 'Невозможно создать базу данных.';
            throw $exception;
        }
    }

    /**
     * Регистрирует код и сведения об ошибке PDO.
     */
    private function logPdoError(PDOException $exception): void
    {
        $errorCode = $this->_db?->errorCode() ?? (string) $exception->getCode();
        $errorInfo = $this->_db?->errorInfo() ?? ($exception->errorInfo ?? []);

        error_log(
            'NewsDB PDOException: code=' . $errorCode .
            '; info=' . json_encode($errorInfo, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) .
            '; message=' . $exception->getMessage()
        );
    }

    /** Загружает категории в свойство items. */
    private function getCategories(): void
    {
        if ($this->_db === null) {
            return;
        }

        $query = $this->_db->query('SELECT id, name FROM category ORDER BY id');
        $this->items = [];
        while ($row = $query->fetch(PDO::FETCH_ASSOC)) {
            $this->items[(int) $row['id']] = (string) $row['name'];
        }
        $query->closeCursor();
    }

    /** Возвращает итератор для перебора категорий. */
    public function getIterator(): ArrayIterator
    {
        return new ArrayIterator($this->items);
    }

    /** Возвращает ошибку инициализации или null. */
    public function getError(): ?string
    {
        return $this->_error;
    }

    /** Возвращает подключение PDO для классов-наследников. */
    protected function getDb(): ?PDO
    {
        return $this->_db;
    }

    /** Очищает строку от HTML-тегов и пробелов по краям. */
    public function clearStr(string $data): string
    {
        return trim(strip_tags($data));
    }

    /** Приводит входное значение к целому числу. */
    public function clearInt(mixed $data): int
    {
        return (int) $data;
    }

    /**
     * Добавляет новость через PDO::quote() и PDO::exec().
     */
    public function saveNews(string $title, int $category, string $description, string $source): bool
    {
        if ($this->_db === null) {
            return false;
        }

        try {
            $quotedTitle = $this->_db->quote($title);
            $quotedDescription = $this->_db->quote($description);
            $quotedSource = $this->_db->quote($source);

            if ($quotedTitle === false || $quotedDescription === false || $quotedSource === false) {
                return false;
            }

            $sql = 'INSERT INTO msgs (title, category, description, source, datetime) VALUES (' .
                $quotedTitle . ', ' . $category . ', ' . $quotedDescription . ', ' .
                $quotedSource . ', ' . time() . ')';

            $this->_db->exec($sql);
            $this->createRss();
            return true;
        } catch (PDOException $exception) {
            $this->logPdoError($exception);
            return false;
        }
    }

    /**
     * Возвращает все новости от новых к старым через PDO::query() и fetch().
     *
     * @return list<array<string, int|string>>|false
     */
    public function getNews(): array|false
    {
        if ($this->_db === null) {
            return false;
        }

        try {
            $query = $this->_db->query(
                'SELECT msgs.id AS id, msgs.title AS title, category.name AS category,
                        msgs.description AS description, msgs.source AS source,
                        msgs.datetime AS datetime
                 FROM msgs
                 INNER JOIN category ON category.id = msgs.category
                 ORDER BY msgs.id DESC'
            );

            $items = [];
            while ($row = $query->fetch(PDO::FETCH_ASSOC)) {
                $items[] = $row;
            }
            $query->closeCursor();
            return $items;
        } catch (PDOException $exception) {
            $this->logPdoError($exception);
            return false;
        }
    }

    /**
     * Удаляет новость с помощью PDO::exec().
     */
    public function deleteNews(int $id): bool
    {
        if ($this->_db === null || $id < 1) {
            return false;
        }

        try {
            $deleted = $this->_db->exec('DELETE FROM msgs WHERE id = ' . $id);
            if ($deleted === false || $deleted < 1) {
                return false;
            }

            $this->createRss();
            return true;
        } catch (PDOException $exception) {
            $this->logPdoError($exception);
            return false;
        }
    }

    /**
     * Создаёт RSS 2.0 с помощью DOMDocument.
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

    /**
     * Освобождает соединение с базой данных.
     */
    public function __destruct()
    {
        $this->_db = null;
    }
}
