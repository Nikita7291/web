<?php
declare(strict_types=1);

namespace MyProject\Classes;

require_once __DIR__ . '/AbstractUser.php';

/**
 * Обычный пользователь системы.
 *
 * Содержит персональные данные пользователя и считает количество
 * созданных объектов User отдельно от экземпляров SuperUser.
 */
class User extends AbstractUser
{
    /** @var int Количество созданных объектов User. */
    public static int $count = 0;

    /** @var string Имя пользователя. */
    public string $name;

    /** @var string Логин пользователя. */
    public string $login;

    /** @var string Пароль пользователя. */
    private string $password;

    /**
     * Создаёт пользователя и сохраняет переданные значения.
     */
    public function __construct(string $name, string $login, string $password)
    {
        $this->name = $name;
        $this->login = $login;
        $this->password = $password;

        // Суперпользователи учитываются отдельным счётчиком.
        if (static::class === self::class) {
            self::$count++;
        }
    }

    /**
     * Выводит основную информацию об объекте.
     */
    public function showInfo(): void
    {
        $name = htmlspecialchars($this->name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $login = htmlspecialchars($this->login, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

        echo '<article class="user-card">';
        echo '<h3>' . $name . '</h3>';
        echo '<p><strong>Логин:</strong> ' . $login . '</p>';
        echo '<p class="user-kind">Обычный пользователь</p>';
        echo '</article>';
    }

    /**
     * Возвращает базовые свойства для формирования информации о наследнике.
     *
     * @return array<string, string>
     */
    protected function getBaseInfo(): array
    {
        return [
            'name' => $this->name,
            'login' => $this->login,
            'password' => $this->password,
        ];
    }

    /**
     * Возвращает число созданных обычных пользователей.
     */
    public static function getCount(): int
    {
        return self::$count;
    }

    /**
     * Сообщает об удалении объекта.
     */
    public function __destruct()
    {
        $login = htmlspecialchars($this->login, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        echo '<p class="delete-message">Пользователь ' . $login . ' удален.</p>';
    }
}
