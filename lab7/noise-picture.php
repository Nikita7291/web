<?php
declare(strict_types=1);

session_start();

// Пути к фоновому изображению и шрифтам.
$backgroundPath = __DIR__ . '/noise.jpg';
$fontPaths = [
    __DIR__ . '/fonts/georgia.ttf',
    __DIR__ . '/fonts/bellb.ttf',
];

// Проверяем, что на сервере доступна библиотека GD с поддержкой TrueType-шрифтов.
if (!function_exists('imagecreatefromjpeg') || !function_exists('imagettftext')) {
    http_response_code(500);
    header('Content-Type: text/plain; charset=UTF-8');
    exit('Для работы изображения требуется PHP GD с поддержкой TrueType-шрифтов.');
}

if (!is_file($backgroundPath)) {
    http_response_code(500);
    header('Content-Type: text/plain; charset=UTF-8');
    exit('Не найден файл noise.jpg.');
}

// Оставляем только существующие файлы шрифтов.
$availableFonts = array_values(array_filter($fontPaths, 'is_file'));

if ($availableFonts === []) {
    http_response_code(500);
    header('Content-Type: text/plain; charset=UTF-8');
    exit('Не найдены шрифты. Поместите georgia.ttf и bellb.ttf в папку fonts.');
}

$image = @imagecreatefromjpeg($backgroundPath);

if ($image === false) {
    http_response_code(500);
    header('Content-Type: text/plain; charset=UTF-8');
    exit('Не удалось открыть фоновое изображение noise.jpg.');
}

// Генерируем случайную строку из пяти символов.
// Похожие друг на друга символы (O/0 и I/1) исключены для удобства ввода.
$alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
$code = '';

for ($i = 0; $i < 5; $i++) {
    $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
}

// Сохраняем строку в сессии для последующей проверки в registration.php.
$_SESSION['captcha_code'] = $code;

// Рисуем каждый символ отдельно со случайными параметрами.
$startX = 20;
$stepX = 40;
$baseY = 30;

for ($i = 0; $i < strlen($code); $i++) {
    $font = $availableFonts[random_int(0, count($availableFonts) - 1)];
    $fontSize = random_int(18, 24);
    $angle = random_int(-15, 15);
    $x = $startX + ($i * $stepX);
    $y = $baseY + random_int(-2, 3);

    // Используем тёмный случайный цвет, чтобы символы были хорошо видны.
    $color = imagecolorallocate(
        $image,
        random_int(0, 90),
        random_int(0, 90),
        random_int(0, 90)
    );

    imagettftext($image, $fontSize, $angle, $x, $y, $color, $font, $code[$i]);
}

// Отправляем результат как JPEG с качеством 50%.
header('Content-Type: image/jpeg');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

imagejpeg($image, null, 50);
imagedestroy($image);
exit;
