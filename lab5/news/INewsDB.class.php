<?php
declare(strict_types=1);

/** Контракт операций с записями новостной ленты. */
interface INewsDB
{
    /** Добавляет запись и возвращает результат операции. */
    public function saveNews(string $title, int $category, string $description, string $source): bool;

    /** Возвращает новости массивом или false при ошибке. */
    public function getNews(): array|false;

    /** Удаляет запись по её идентификатору. */
    public function deleteNews(int $id): bool;
}
