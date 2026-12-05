<?php
declare(strict_types=1);

namespace MyProject\Classes;

/**
 * Контракт для суперпользователей, предоставляющих данные в виде массива.
 */
interface SuperUserInterface
{
    /**
     * Возвращает свойства суперпользователя в виде ассоциативного массива.
     *
     * @return array<string, string>
     */
    public function getInfo(): array;
}
