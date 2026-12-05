<?php
declare(strict_types=1);

require_once __DIR__ . '/autoload.php';

use Singleton\Settings;

$settings = Settings::get();
$settings->items_per_page = 20;
$settings->site_title = 'Мой учебный сайт';
$settings->maintenance_mode = false;

$sameInstance = $settings === Settings::get();

function h(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Singleton — Settings</title>
    <style>
        body { margin: 0; padding: 38px 18px; background: #f3f5f9; color: #172033; font: 16px/1.6 Arial, sans-serif; }
        main { max-width: 720px; margin: auto; padding: 28px; background: #fff; border: 1px solid #e2e7ef; border-radius: 15px; }
        h1 { margin-top: 0; } li { margin: 10px 0; } strong { color: #3455ad; }
        a { color: #2457b2; }
    </style>
</head>
<body>
<main>
    <h1>Одиночка (Singleton)</h1>
    <p>Значения записаны в единственный экземпляр класса <code>Settings</code>.</p>
    <ul>
        <li>Числовое значение <strong>items_per_page</strong>: <?= h($settings->items_per_page) ?> (тип: <?= h(gettype($settings->items_per_page)) ?>)</li>
        <li>Строковое значение <strong>site_title</strong>: <?= h($settings->site_title) ?> (тип: <?= h(gettype($settings->site_title)) ?>)</li>
        <li>Логическое значение <strong>maintenance_mode</strong>: <?= $settings->maintenance_mode ? 'true' : 'false' ?> (тип: <?= h(gettype($settings->maintenance_mode)) ?>)</li>
    </ul>
    <p>Проверка единственного экземпляра: <strong><?= $sameInstance ? 'успешно — объект один и тот же' : 'ошибка' ?></strong>.</p>
    <p><a href="../index.html">← Назад к лабораторной работе</a></p>
</main>
</body>
</html>
