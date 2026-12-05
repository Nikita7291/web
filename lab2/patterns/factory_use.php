<?php
declare(strict_types=1);

require_once __DIR__ . '/autoload.php';

use Factory\Router;

$users = Router::parse('users');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Factory Method — Пользователи</title>
    <style>
        body { margin: 0; padding: 38px 18px; background: #f3f5f9; color: #172033; font: 16px/1.6 Arial, sans-serif; }
        main { max-width: 760px; margin: auto; padding: 28px; background: #fff; border: 1px solid #e2e7ef; border-radius: 15px; }
        li { margin: 12px 0; } a { color: #2457b2; }
    </style>
</head>
<body>
<main>
    <h1>Фабричный метод (Factory Method)</h1>
    <p>Вызов <code>Router::parse('users')</code> создаёт объект коллекции пользователей.</p>
    <ol>
        <?= $users->render() ?>
    </ol>
    <p>Всего пользователей: <strong><?= count($users->users) ?></strong>.</p>
    <p><a href="../index.html">← Назад к лабораторной работе</a></p>
</main>
</body>
</html>
