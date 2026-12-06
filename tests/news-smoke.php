<?php
declare(strict_types=1);

/**
 * Небольшой smoke-test для версий NewsDB из лабораторных 3–6.
 *
 * Запуск: php tests/news-smoke.php 3
 */
$lab = (int) ($argv[1] ?? 0);
if (!in_array($lab, [3, 4, 5, 6], true)) {
    fwrite(STDERR, "Укажите номер лабораторной 3, 4, 5 или 6.\n");
    exit(2);
}

$newsDirectory = dirname(__DIR__) . '/lab' . $lab . '/news';
require_once $newsDirectory . '/NewsDB.class.php';

try {
    $news = new NewsDB();
    if ($news->getError() !== null) {
        throw new RuntimeException($news->getError());
    }

    if ($lab >= 4) {
        if (!$news instanceof IteratorAggregate || count(iterator_to_array($news)) !== 3) {
            throw new RuntimeException('Категории не отдаются через IteratorAggregate.');
        }
    }

    if (!$news->saveNews(
        'Тестовая новость',
        2,
        'Проверка добавления записи и чтения из SQLite.',
        'Автоматический тест'
    )) {
        throw new RuntimeException('Не удалось добавить тестовую новость.');
    }

    $items = $news->getNews();
    if (!is_array($items) || count($items) !== 1 || $items[0]['title'] !== 'Тестовая новость') {
        throw new RuntimeException('Метод getNews() вернул неожиданный результат.');
    }

    if ($lab >= 5 && !is_file($newsDirectory . '/rss.xml')) {
        throw new RuntimeException('RSS-файл не был создан.');
    }

    $id = (int) $items[0]['id'];
    if (!$news->deleteNews($id) || $news->getNews() !== []) {
        throw new RuntimeException('Не удалось удалить тестовую новость.');
    }

    unset($news);
    @unlink($newsDirectory . '/news.db');
    @unlink($newsDirectory . '/rss.xml');

    fwrite(STDOUT, "Лабораторная {$lab}: OK\n");
} catch (Throwable $exception) {
    unset($news);
    @unlink($newsDirectory . '/news.db');
    @unlink($newsDirectory . '/rss.xml');
    fwrite(STDERR, "Лабораторная {$lab}: " . $exception->getMessage() . "\n");
    exit(1);
}
