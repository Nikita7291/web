<?php
declare(strict_types=1);

namespace MyProject\Classes;

/**
 * Обычный пользователь системы.
 *
 * Хранит имя, логин и пароль, умеет выводить общую информацию
 * и считает количество созданных обычных пользователей.
 */
class User extends AbstractUser
{
    /** @var int Количество созданных экземпляров именно класса User. */
    public static int $count = 0;

    /** @var string Имя пользователя. */
    public string $name;

    /** @var string Логин пользователя. */
    public string $login;

    /** @var string Пароль пользователя. */
    private string $password;

    /**
     * Создаёт пользователя и инициализирует его свойства.
     */
    public function __construct(string $name, string $login, string $password)
    {
        $this->name = $name;
        $this->login = $login;
        $this->password = $password;

        // Экземпляр SuperUser не должен попадать в счётчик обычных User.
        if (static::class === self::class) {
            self::$count++;
        }
    }

    /**
     * Выводит информацию о пользователе без отображения пароля.
     */
    public function showInfo(): void
    {
        $name = htmlspecialchars($this->name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $login = htmlspecialchars($this->login, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

        echo '<article class="user-card">';
        echo '<h3>' . $name . '</h3>';
        echo '<p><span>Логин:</span> ' . $login . '</p>';
        echo '<p class="user-type">Обычный пользователь</p>';
        echo '</article>';
    }

    /**
     * Возвращает данные базовых свойств для метода getInfo() наследника.
     * Пароль включён в массив, поскольку это требуется заданием лабораторной работы.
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
     * Возвращает количество созданных экземпляров класса User.
     */
    public static function getCount(): int
    {
        return self::$count;
    }

    /**
     * Сообщает об удалении пользователя при уничтожении объекта.
     */
    public function __destruct()
    {
        $login = htmlspecialchars($this->login, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        echo '<p class="delete-message">Пользователь ' . $login . ' удален</p>';
    }
}
