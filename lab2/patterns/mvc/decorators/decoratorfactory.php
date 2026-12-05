<?php
declare(strict_types=1);

namespace MVC\Decorators;

use MVC\Models\User;
use MVC\Models\Users;

/** Общий интерфейс декораторов и фабрика подходящего декоратора. */
abstract class DecoratorFactory
{
    public static function create(object $model): self
    {
        return match (true) {
            $model instanceof User  => new UserDecorator($model),
            $model instanceof Users => new UsersDecorator($model),
            default => throw new \InvalidArgumentException('Для этой модели нет декоратора.'),
        };
    }

    abstract public function title(): string;

    abstract public function markdown(): string;
}

class UserDecorator extends DecoratorFactory
{
    public function __construct(private User $user)
    {
    }

    public function title(): string
    {
        return $this->user->name;
    }

    public function markdown(): string
    {
        return '- **' . $this->user->name . '** — ' . $this->user->email
            . ' (' . $this->user->role . ')';
    }
}

class UsersDecorator extends DecoratorFactory
{
    public function __construct(private Users $users)
    {
    }

    public function title(): string
    {
        return 'Список пользователей';
    }

    public function markdown(): string
    {
        $items = array_map(
            static fn (User $user): string => (new UserDecorator($user))->markdown(),
            $this->users->collection
        );

        return implode("\n", $items);
    }
}
