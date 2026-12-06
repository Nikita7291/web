<?php
declare(strict_types=1);

namespace Factory;

/**
 * Общий тип объектов, создаваемых фабричным методом.
 */
abstract class Router
{
    /**
     * Создаёт модель по имени ресурса.
     *
     * @throws \InvalidArgumentException Если запрошенной модели нет.
     */
    public static function parse(string $resource): self
    {
        $resource = strtolower(trim($resource));
        if (!preg_match('/^[a-z][a-z0-9_]*$/', $resource)) {
            throw new \InvalidArgumentException('Некорректное имя ресурса.');
        }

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

    /**
     * Возвращает представление объекта.
     */
    abstract public function render(): string;
}
