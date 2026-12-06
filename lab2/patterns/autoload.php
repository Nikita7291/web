<?php
declare(strict_types=1);

/**
 * Автозагрузка классов трёх демонстрационных шаблонов.
 * Если Composer установлен, используется его автозагрузчик.
 */
$composerAutoload = dirname(__DIR__) . '/vendor/autoload.php';
if (is_file($composerAutoload)) {
    require_once $composerAutoload;
    return;
}

spl_autoload_register(static function (string $class): void {
    $directories = [
        'Singleton\\' => __DIR__ . '/singleton/',
        'Factory\\' => __DIR__ . '/factory/',
        'MVC\\' => __DIR__ . '/mvc/',
    ];

    foreach ($directories as $prefix => $directory) {
        if (!str_starts_with($class, $prefix)) {
            continue;
        }

        $relativeClass = substr($class, strlen($prefix));
        $file = $directory
            . strtolower(str_replace('\\', DIRECTORY_SEPARATOR, $relativeClass))
            . '.php';

        if (is_file($file)) {
            require_once $file;
        }
        return;
    }
});
