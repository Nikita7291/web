<?php
namespace Core;

error_reporting(E_ALL);
ini_set('display_errors', 'on');

// Определяем путь к папке фреймворка автоматически.
// Так работают оба варианта: /lab8/hello/ и /hello/, если lab8 назначена корнем сайта.
$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/lab8/index.php');
$basePath = rtrim(dirname($scriptName), '/');
if ($basePath === '/' || $basePath === '.') {
    $basePath = '';
}
define('BASE_PATH', $basePath);

require_once __DIR__ . '/project/config/connection.php';

spl_autoload_register(function ($class) {
    preg_match('#(.+)\\\\(.+?)$#', $class, $match);

    $nameSpace = str_replace('\\', DIRECTORY_SEPARATOR, strtolower($match[1]));
    $className = $match[2];
    $path = __DIR__ . DIRECTORY_SEPARATOR . $nameSpace . DIRECTORY_SEPARATOR . $className . '.php';

    if (file_exists($path)) {
        require_once $path;

        if (class_exists($class, false)) {
            return true;
        }

        throw new \Exception("Класс $class не найден в файле $path.");
    }

    throw new \Exception("Для класса $class не найден файл $path.");
});

$routes = require __DIR__ . '/project/config/routes.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (BASE_PATH !== '' && strpos($uri, BASE_PATH) === 0) {
    $uri = substr($uri, strlen(BASE_PATH));
}
$uri = str_replace('/index.php', '', $uri);

if (empty($uri)) {
    $uri = '/';
}

$track = (new Router())->getTrack($routes, $uri);
$page = (new Dispatcher())->getPage($track);

echo (new View())->render($page);
