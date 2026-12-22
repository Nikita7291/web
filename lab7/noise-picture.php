<?php
session_start();

if (!extension_loaded('gd')) {
    die('Для работы этой страницы необходимо расширение GD.');
}

$image = imagecreatefromjpeg(__DIR__ . '/noise.jpg');

if ($image === false) {
    die('Не удалось открыть файл noise.jpg.');
}

$alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
$code = '';

for ($i = 0; $i < 5; $i++) {
    $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
}

// Сохраняем случайную строку в сессии для проверки в registration.php.
$_SESSION['captcha_code'] = $code;

$fonts = [
    __DIR__ . '/fonts/georgia.ttf',
    __DIR__ . '/fonts/bellb.ttf'
];

// Рисуем каждый символ отдельно со случайным размером, углом и цветом.
for ($i = 0; $i < strlen($code); $i++) {
    $font = $fonts[array_rand($fonts)];
    $size = random_int(18, 30);
    $angle = random_int(-15, 15);
    $x = 20 + $i * 40;
    $y = 30 + random_int(-3, 3);

    $color = imagecolorallocate(
        $image,
        random_int(0, 90),
        random_int(0, 90),
        random_int(0, 90)
    );

    imagettftext($image, $size, $angle, $x, $y, $color, $font, $code[$i]);
}

header('Content-Type: image/jpeg');
header('Cache-Control: no-cache, no-store, must-revalidate');

imagejpeg($image, null, 50);
imagedestroy($image);
