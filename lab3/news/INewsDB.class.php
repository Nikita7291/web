<?php
declare(strict_types=1);

/**
 * Контракт для операций над новостной лентой.
 */
interface INewsDB
{
    /** Добавляет новость и возвращает результат операции. */
    public function saveNews(string $title, int $category, string $description, string $source): bool;

    /** Возвращает новости в виде массива или false при ошибке. */
    public function getNews(): array|false;

    /** Удаляет запись по идентификатору. */
    public function deleteNews(int $id): bool;
}
