<?php
declare(strict_types=1);

namespace MyProject\Classes;

require_once __DIR__ . '/User.php';
require_once __DIR__ . '/SuperUserInterface.php';

/**
 * Пользователь с расширенными правами доступа.
 *
 * Наследует обычные свойства User и добавляет поле role.
 */
class SuperUser extends User implements SuperUserInterface
{
    /** @var int Количество созданных объектов SuperUser. */
    public static int $count = 0;

    /** @var string Роль суперпользователя. */
    public string $role;

    /**
     * Создаёт суперпользователя.
     */
    public function __construct(string $name, string $login, string $password, string $role)
    {
        parent::__construct($name, $login, $password);
        $this->role = $role;
        self::$count++;
    }

    /**
     * Выводит сведения о суперпользователе и его роль.
     */
    public function showInfo(): void
    {
        parent::showInfo();
        $role = htmlspecialchars($this->role, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        echo '<p class="role-line"><strong>Роль:</strong> ' . $role . '</p>';
    }

    /**
     * Возвращает все свойства объекта в виде ассоциативного массива.
     *
     * @return array<string, string>
     */
    public function getInfo(): array
    {
        return $this->getBaseInfo() + ['role' => $this->role];
    }

    /**
     * Возвращает число созданных суперпользователей.
     */
    public static function getCount(): int
    {
        return self::$count;
    }
}
