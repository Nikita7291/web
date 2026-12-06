<?php
declare(strict_types=1);

$title = $news->clearStr((string) ($_POST['title'] ?? ''));
$category = filter_var($_POST['category'] ?? null, FILTER_VALIDATE_INT);
$description = $news->clearStr((string) ($_POST['description'] ?? ''));
$source = $news->clearStr((string) ($_POST['source'] ?? ''));

if ($title === '' || $description === '' || $source === '' ||
    $category === false || !in_array($category, [1, 2, 3], true)) {
    $errMsg = 'Заполните все поля формы!';
} elseif ($news->saveNews($title, $category, $description, $source)) {
    header('Location: ' . ($_SERVER['PHP_SELF'] ?? 'news.php'));
    exit;
} else {
    $errMsg = 'Произошла ошибка при добавлении новости';
}
