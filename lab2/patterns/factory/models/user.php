<?php
declare(strict_types=1);

namespace Factory\Models;

use Factory\Router;

class User extends Router
{
    public function __construct(
        public string $name,
        public string $email,
        public string $role
    ) {
    }

    public function render(): string
    {
        return '<strong>' . htmlspecialchars($this->name, ENT_QUOTES, 'UTF-8') . '</strong>'
            . ' — ' . htmlspecialchars($this->email, ENT_QUOTES, 'UTF-8')
            . ' (' . htmlspecialchars($this->role, ENT_QUOTES, 'UTF-8') . ')';
    }
}
