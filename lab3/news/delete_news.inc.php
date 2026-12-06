<?php
declare(strict_types=1);

$id = filter_var($_GET['del'] ?? null, FILTER_VALIDATE_INT);

if ($id === false || $id === null || $id < 1) {
    $errMsg = 'Некорректный идентификатор новости';
} elseif ($news->deleteNews($id)) {
    header('Location: ' . ($_SERVER['PHP_SELF'] ?? 'news.php'));
    exit;
} else {
    $errMsg = 'Произошла ошибка при удалении новости';
}
