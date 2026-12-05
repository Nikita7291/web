<?php
declare(strict_types=1);

namespace MVC\Models;

/** Модель коллекции из пяти демонстрационных пользователей. */
class Users
{
    /** @var list<User> */
    public array $collection;

    public function __construct()
    {
        $this->collection = [
            new User('Иван Иванов', 'ivan@example.com', 'Пользователь'),
            new User('Мария Петрова', 'maria@example.com', 'Редактор'),
            new User('Алексей Смирнов', 'alex@example.com', 'Пользователь'),
            new User('Елена Кузнецова', 'elena@example.com', 'Модератор'),
            new User('Дмитрий Соколов', 'dmitry@example.com', 'Администратор'),
        ];
    }
}
