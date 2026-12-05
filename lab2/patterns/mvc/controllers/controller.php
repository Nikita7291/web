<?php
declare(strict_types=1);

namespace MVC\Controllers;

use MVC\Decorators\DecoratorFactory;
use MVC\Views\MarkdownView;

/** Контроллер связывает маршрутизатор, модель, декоратор и представление. */
class Controller
{
    private object $model;
    private Router $route;

    public function __construct(string $path)
    {
        $this->route = Router::parse($path);
        $class = 'MVC\\Models\\' . ucfirst($this->route->model);

        if (!class_exists($class)) {
            throw new \InvalidArgumentException('Модель не найдена: ' . $this->route->model);
        }

        $model = new $class();
        if ($this->route->id !== null) {
            if (!isset($model->collection[$this->route->id])) {
                throw new \OutOfBoundsException('Пользователь с таким номером не найден.');
            }
            $model = $model->collection[$this->route->id];
        }

        $this->model = $model;
    }

    public function render(): string
    {
        if ($this->route->extension !== 'md') {
            throw new \InvalidArgumentException('Для этой лабораторной работы доступно представление .md.');
        }

        $decorator = DecoratorFactory::create($this->model);
        return (new MarkdownView($decorator))->render();
    }
}
