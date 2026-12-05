<?php
declare(strict_types=1);

namespace Factory;

/**
 * Базовый класс маршрутизатора и точка создания конкретных моделей.
 */
abstract class Router
{
    public static function parse(string $resource): self
    {
        $resource = strtolower(trim($resource, " /\\t\\n\\r\\0\\x0B"));
        $class = 'Factory\\Models\\' . ucfirst($resource);

        if (!class_exists($class)) {
            throw new \InvalidArgumentException('Неизвестный ресурс: ' . $resource);
        }

        $object = new $class();
        if (!$object instanceof self) {
            throw new \UnexpectedValueException('Созданный объект должен наследовать Factory\\Router.');
        }

        return $object;
    }

    abstract public function render(): string;
}
