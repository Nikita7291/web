<?php
declare(strict_types=1);

// На локальной машине используем PSR-4 Composer, на хостинге — лёгкую автозагрузку.
$composerAutoload = dirname(__DIR__) . '/vendor/autoload.php';
if (is_file($composerAutoload)) {
    require_once $composerAutoload;
    return;
}

spl_autoload_register(static function (string $class): void {
    $prefixes = [
        'Singleton\\' => __DIR__ . '/singleton/',
        'Factory\\'   => __DIR__ . '/factory/',
        'MVC\\'       => __DIR__ . '/mvc/',
    ];

    foreach ($prefixes as $prefix => $directory) {
        if (!str_starts_with($class, $prefix)) {
            continue;
        }

        $relative = substr($class, strlen($prefix));
        $file = $directory
            . strtolower(str_replace('\\', DIRECTORY_SEPARATOR, $relative))
            . '.php';

        if (is_file($file)) {
            require_once $file;
        }
        return;
    }
});
