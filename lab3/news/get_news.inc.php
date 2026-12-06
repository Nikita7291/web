<?php
declare(strict_types=1);

$posts = $news->getNews();

if ($posts === false) {
    $errMsg = 'Произошла ошибка при выводе новостной ленты';
    echo '<p class="error">' . h($errMsg) . '</p>';
} elseif ($posts === []) {
    echo '<p>Пока новостей нет. Добавьте первую запись с помощью формы выше.</p>';
} else {
    echo '<p class="meta"><strong>Всего новостей:</strong> ' . count($posts) . '</p>';

    foreach ($posts as $item) {
        $id = (int) $item['id'];
        $title = h($item['title']);
        $category = h($item['category']);
        $description = nl2br(h($item['description']));
        $source = h($item['source']);
        $date = date('d.m.Y H:i', (int) $item['datetime']);

        echo '<article class="news-item" id="news-' . $id . '">';
        echo '<h3><a href="#news-' . $id . '">' . $title . '</a></h3>';
        echo '<p class="meta">Категория: <strong>' . $category . '</strong> · ';
        echo 'Дата: ' . h($date) . ' · Источник: ' . $source . '</p>';
        echo '<p>' . $description . '</p>';
        echo '<p><a class="delete-link" href="?del=' . $id . '">Удалить новость</a></p>';
        echo '</article>';
    }
}
