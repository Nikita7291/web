<?php
declare(strict_types=1);

namespace MVC\Models;

/** Модель одного пользователя. */
class User
{
    public function __construct(
        public string $name,
        public string $email,
        public string $role
    ) {
    }
}
