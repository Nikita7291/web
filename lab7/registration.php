<?php
session_start();

$message = '';
$messageClass = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $imageLoaded = ($_POST['image_loaded'] ?? '0') === '1';
    $answer = strtoupper(trim((string) ($_POST['answer'] ?? '')));

    if (!$imageLoaded) {
        $message = 'Изображение не загрузилось. Проверьте, включён ли показ картинок в браузере.';
        $messageClass = 'error';
        unset($_SESSION['captcha_code']);
    } elseif (!isset($_SESSION['captcha_code'])) {
        $message = 'Код устарел. Обновите страницу и попробуйте ещё раз.';
        $messageClass = 'error';
    } elseif ($answer === '') {
        $message = 'Введите символы с картинки.';
        $messageClass = 'error';
        unset($_SESSION['captcha_code']);
    } elseif (hash_equals($_SESSION['captcha_code'], $answer)) {
        $message = 'Проверка пройдена успешно! Строка введена правильно.';
        $messageClass = 'success';
        unset($_SESSION['captcha_code']);
    } else {
        $message = 'Ошибка! Введённая строка не совпадает с изображением.';
        $messageClass = 'error';
        unset($_SESSION['captcha_code']);
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 700px;
            margin: 20px auto;
            padding: 0 15px;
            line-height: 1.5;
        }

        .captcha-image {
            display: block;
            margin: 8px 0;
            width: 240px;
            height: auto;
        }

        .message {
            margin-top: 16px;
            font-weight: bold;
        }

        .success { color: #167a32; }
        .error { color: #b00020; }
    </style>
</head>
<body>
    <h1>Регистрация</h1>

    <form action="" method="post">
        <div>
            <img
                id="captcha-image"
                class="captcha-image"
                src="noise-picture.php"
                alt="Изображение с кодом подтверждения"
                onload="document.getElementById('image_loaded').value = '1';"
                onerror="document.getElementById('image_loaded').value = '0';"
            >
            <input type="hidden" name="image_loaded" id="image_loaded" value="0">
        </div>

        <div>
            <label for="answer">Введите строку</label>
            <input type="text" id="answer" name="answer" size="5" maxlength="5" autocomplete="off">
        </div>

        <input type="submit" value="Подтвердить">
    </form>

    <?php if ($message !== ''): ?>
        <p class="message <?= htmlspecialchars($messageClass, ENT_QUOTES, 'UTF-8') ?>">
            <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php endif; ?>

    <noscript>
        <p class="message error">Для проверки загрузки изображения необходимо включить JavaScript.</p>
    </noscript>
</body>
</html>
