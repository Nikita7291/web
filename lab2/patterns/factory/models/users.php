<?php
declare(strict_types=1);

namespace Factory\Models;

/** Коллекция из пяти демонстрационных пользователей. */
class Users extends Collection
{
    /** @var list<User> */
    public array $users;

    public function __construct()
    {
        $this->users = [
            new User('Иван Иванов', 'ivan@example.com', 'Пользователь'),
            new User('Мария Петрова', 'maria@example.com', 'Редактор'),
            new User('Алексей Смирнов', 'alex@example.com', 'Пользователь'),
            new User('Елена Кузнецова', 'elena@example.com', 'Модератор'),
            new User('Дмитрий Соколов', 'dmitry@example.com', 'Администратор'),
        ];

        parent::__construct($this->users);
    }
}
