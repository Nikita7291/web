<?php
declare(strict_types=1);

namespace Singleton;

/**
 * Singleton — гарантирует существование только одного объекта настроек.
 */
final class Settings
{
    private static ?self $instance = null;

    /** @var array<string, mixed> */
    private array $items = [];

    private function __construct()
    {
    }

    private function __clone()
    {
    }

    public function __wakeup(): void
    {
        throw new \LogicException('Нельзя создать второй экземпляр Settings через unserialize().');
    }

    public static function get(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function __get(string $key): mixed
    {
        return $this->items[$key] ?? null;
    }

    public function __set(string $key, mixed $value): void
    {
        $this->items[$key] = $value;
    }

    public function __isset(string $key): bool
    {
        return isset($this->items[$key]);
    }
}
