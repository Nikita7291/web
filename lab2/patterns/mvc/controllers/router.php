<?php
declare(strict_types=1);

namespace MVC\Controllers;

/** Разбирает адрес вида users.md или users/2.md. */
class Router
{
    private function __construct(
        public string $model,
        public string $extension,
        public ?int $id = null
    ) {
    }

    public static function parse(string $path): self
    {
        $path = trim($path, '/');
        if (!preg_match('~^([a-zA-Z]+)(?:/(\d+))?\.([a-zA-Z]+)$~', $path, $matches)) {
            throw new \InvalidArgumentException('Ожидается адрес вида users.md или users/1.md.');
        }

        return new self(
            strtolower($matches[1]),
            strtolower($matches[3]),
            isset($matches[2]) && $matches[2] !== '' ? (int) $matches[2] : null
        );
    }
}
