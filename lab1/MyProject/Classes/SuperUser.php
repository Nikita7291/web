<?php
declare(strict_types=1);

namespace MyProject\Classes;

/**
 * Суперпользователь системы с дополнительной ролью.
 *
 * Наследует базовые свойства и поведение класса User и реализует
 * интерфейс получения информации в виде ассоциативного массива.
 */
class SuperUser extends User implements SuperUserInterface
{
    /** @var int Количество созданных экземпляров именно класса SuperUser. */
    public static int $count = 0;

    /** @var string Роль суперпользователя. */
    public string $role;

    /**
     * Создаёт суперпользователя, передавая базовые параметры родителю.
     */
    public function __construct(string $name, string $login, string $password, string $role)
    {
        parent::__construct($name, $login, $password);
        $this->role = $role;
        self::$count++;
    }

    /**
     * Выводит сведения о суперпользователе, включая его роль.
     */
    public function showInfo(): void
    {
        parent::showInfo();
        $role = htmlspecialchars($this->role, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        echo '<p class="role-line"><span>Роль:</span> ' . $role . '</p>';
    }

    /**
     * Возвращает значения свойств объекта в виде ассоциативного массива.
     *
     * @return array<string, string>
     */
    public function getInfo(): array
    {
        return $this->getBaseInfo() + ['role' => $this->role];
    }

    /**
     * Возвращает количество созданных экземпляров класса SuperUser.
     */
    public static function getCount(): int
    {
        return self::$count;
    }
}
