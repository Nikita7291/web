<?php
declare(strict_types=1);

require_once __DIR__ . '/INewsDB.class.php';

/**
 * Работа с новостной лентой на SQLite3.
 *
 * Класс создаёт структуру базы данных при первом запуске и предоставляет
 * методы добавления, получения и удаления новостей.
 */
class NewsDB implements INewsDB
{
    /** Имя файла базы данных. */
    public const DB_NAME = 'news.db';

    /** @var SQLite3|null Подключение к SQLite. */
    private ?SQLite3 $_db = null;

    /** @var string|null Сообщение о проблеме при открытии или создании БД. */
    private ?string $_error = null;

    /**
     * Открывает базу данных и при необходимости создаёт таблицы.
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
        } catch (Throwable $exception) {
            $this->_error = 'Невозможно создать или открыть базу данных.';
            error_log('NewsDB: ' . $exception->getMessage());
            $this->closeConnection();
        }
    }

    /**
     * Создаёт таблицы и заполняет справочник категорий.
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

    /**
     * Возвращает сообщение об ошибке инициализации, если оно возникло.
     */
    public function getError(): ?string
    {
        return $this->_error;
    }

    /**
     * Даёт классам-наследникам доступ к подключению только на чтение.
     */
    protected function getDb(): ?SQLite3
    {
        return $this->_db;
    }

    /**
     * Удаляет HTML-теги и пробелы по краям строки.
     */
    public function clearStr(string $data): string
    {
        return trim(strip_tags($data));
    }

    /**
     * Приводит входное значение к целому числу.
     */
    public function clearInt(mixed $data): int
    {
        return (int) $data;
    }

    /**
     * Добавляет новость в таблицу msgs.
     */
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
            return true;
        } catch (Throwable $exception) {
            error_log('NewsDB::saveNews: ' . $exception->getMessage());
            return false;
        }
    }

    /**
     * Возвращает все новости от новых к старым.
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

    /**
     * Удаляет новость по идентификатору.
     */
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
            return $this->_db->changes() > 0;
        } catch (Throwable $exception) {
            error_log('NewsDB::deleteNews: ' . $exception->getMessage());
            return false;
        }
    }

    /**
     * Закрывает соединение с базой данных.
     */
    private function closeConnection(): void
    {
        if ($this->_db !== null) {
            $this->_db->close();
            $this->_db = null;
        }
    }

    /**
     * Освобождает соединение SQLite3.
     */
    public function __destruct()
    {
        $this->closeConnection();
    }
}
