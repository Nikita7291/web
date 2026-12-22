<?php
declare(strict_types=1);

session_start();

if (!extension_loaded('gd')) {
    http_response_code(500);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Для создания CAPTCHA необходимо включить расширение GD в настройках PHP.';
    exit;
}

/**
 * Создаёт фоновую текстуру, если noise.jpg ещё не добавлен в папку lab7.
 * При желании этот файл можно заменить исходным noise.jpg из задания.
 */
function createNoiseBackground(int $width = 600, int $height = 170)
{
    $image = imagecreatetruecolor($width, $height);
    $background = imagecolorallocate($image, 232, 235, 239);
    imagefill($image, 0, 0, $background);

    // Мелкие светлые и серые точки создают шумовой фон.
    for ($i = 0; $i < 9000; $i++) {
        $gray = random_int(145, 245);
        $color = imagecolorallocate($image, $gray, $gray, $gray);
        imagesetpixel(
            $image,
            random_int(0, $width - 1),
            random_int(0, $height - 1),
            $color
        );
    }

    // Несколько полупрозрачных на вид линий затрудняют автоматическое распознавание.
    for ($i = 0; $i < 22; $i++) {
        $gray = random_int(105, 175);
        $color = imagecolorallocate($image, $gray, $gray, $gray);
        imageline(
            $image,
            random_int(0, $width - 1),
            random_int(0, $height - 1),
            random_int(0, $width - 1),
            random_int(0, $height - 1),
            $color
        );
    }

    return $image;
}

/**
 * Ищет TTF/OTF-шрифты в папке проекта и среди стандартных системных шрифтов.
 */
function getCaptchaFonts(): array
{
    $fonts = glob(__DIR__ . '/fonts/*.{ttf,TTF,otf,OTF}', GLOB_BRACE) ?: [];

    $systemFonts = [
        'C:/Windows/Fonts/arial.ttf',
        'C:/Windows/Fonts/verdana.ttf',
        'C:/Windows/Fonts/calibri.ttf',
        '/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf',
        '/usr/share/fonts/truetype/liberation2/LiberationSans-Regular.ttf',
    ];

    foreach ($systemFonts as $font) {
        if (is_file($font)) {
            $fonts[] = $font;
        }
    }

    return array_values(array_unique($fonts));
}

$backgroundPath = __DIR__ . '/noise.jpg';

if (is_file($backgroundPath)) {
    $image = @imagecreatefromjpeg($backgroundPath);
} else {
    $image = false;
}

if ($image === false) {
    $image = createNoiseBackground();

    // Сохраняем созданную текстуру, чтобы в следующих запросах использовать noise.jpg.
    @imagejpeg($image, $backgroundPath, 85);
}

$width = imagesx($image);
$height = imagesy($image);

// Символы, которые легко отличить друг от друга (без O/0 и I/1).
$alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
$captcha = '';

for ($i = 0; $i < 6; $i++) {
    $captcha .= $alphabet[random_int(0, strlen($alphabet) - 1)];
}

// Сохраняем правильную строку в сессии, а не в HTML-коде страницы.
$_SESSION['captcha_code'] = $captcha;
session_write_close();

// Добавляем случайные линии поверх фонового изображения.
for ($i = 0; $i < 12; $i++) {
    $gray = random_int(80, 160);
    $lineColor = imagecolorallocate($image, $gray, $gray, $gray);
    imageline(
        $image,
        random_int(0, $width - 1),
        random_int(0, $height - 1),
        random_int(0, $width - 1),
        random_int(0, $height - 1),
        $lineColor
    );
}

$fonts = getCaptchaFonts();
$useTtf = function_exists('imagettftext') && count($fonts) > 0;

$padding = max(18, (int) round($width * 0.045));
$usableWidth = max(1, $width - 2 * $padding);
$step = $usableWidth / strlen($captcha);

$inkPalette = [
    [25, 45, 80],
    [120, 35, 45],
    [20, 85, 75],
    [65, 50, 105],
];

for ($i = 0; $i < strlen($captcha); $i++) {
    $rgb = $inkPalette[random_int(0, count($inkPalette) - 1)];
    $textColor = imagecolorallocate($image, $rgb[0], $rgb[1], $rgb[2]);

    $x = (int) round($padding + $i * $step + random_int(-4, 4));

    if ($useTtf) {
        $font = $fonts[array_rand($fonts)];
        $fontSize = random_int(28, 38);
        $angle = random_int(-18, 18);
        $baseline = (int) round($height * 0.70 + random_int(-9, 9));

        imagettftext(
            $image,
            $fontSize,
            $angle,
            $x,
            $baseline,
            $textColor,
            $font,
            $captcha[$i]
        );
    } else {
        // Резервный вариант: встроенный шрифт GD, если TTF-шрифты недоступны.
        imagestring(
            $image,
            5,
            $x,
            (int) round($height / 2 - 8 + random_int(-5, 5)),
            $captcha[$i],
            $textColor
        );
    }
}

header('Content-Type: image/jpeg');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

// Выводим JPEG с качеством 50%, как требуется в задании.
imagejpeg($image, null, 50);
imagedestroy($image);
