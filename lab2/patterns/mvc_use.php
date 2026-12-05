<?php
declare(strict_types=1);

require_once __DIR__ . '/autoload.php';

use MVC\Controllers\Controller;

// Маршрут users.md возвращает все записи модели в формате Markdown.
$controller = new Controller('users.md');
header('Content-Type: text/plain; charset=UTF-8');
echo $controller->render();
