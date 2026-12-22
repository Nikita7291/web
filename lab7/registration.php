<?php
declare(strict_types=1);

session_start();

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $enteredCode = strtoupper(trim((string) ($_POST['captcha'] ?? '')));

    if ($enteredCode === '') {
        $message = 'Введите символы, изображённые на картинке.';
        $messageType = 'error';
        unset($_SESSION['captcha_code']);
    } elseif (!isset($_SESSION['captcha_code'])) {
        $message = 'Срок действия кода истёк. Обновите картинку и попробуйте ещё раз.';
        $messageType = 'error';
    } else {
        $correctCode = (string) $_SESSION['captcha_code'];

        if (hash_equals($correctCode, $enteredCode)) {
            $message = 'Проверка пройдена успешно! Введённая строка совпадает с изображением.';
            $messageType = 'success';
        } else {
            $message = 'Ошибка: введённые символы не совпадают с изображением. Попробуйте ещё раз.';
            $messageType = 'error';
        }

        // Один код можно использовать только для одной проверки.
        unset($_SESSION['captcha_code']);
    }
}

// Уникальный параметр не позволяет браузеру показывать старую CAPTCHA из кэша.
$imageVersion = rawurlencode((string) time() . '-' . (string) random_int(1000, 9999));
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Лабораторная работа № 7 — CAPTCHA и GD</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            padding: 36px 16px;
            display: grid;
            place-items: center;
            background: #f3f5f9;
            color: #172033;
            font-family: Arial, sans-serif;
        }
        main {
            width: min(560px, 100%);
            padding: 30px;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            box-shadow: 0 12px 35px rgba(23, 32, 51, .07);
        }
        h1 { margin: 0 0 10px; font-size: 26px; }
        p { color: #667085; line-height: 1.55; }
        label { display: block; margin: 22px 0 8px; font-weight: 700; }
        .captcha-frame {
            display: inline-block;
            max-width: 100%;
            overflow: hidden;
            border: 1px solid #d5dce7;
            border-radius: 9px;
            background: #eceff3;
        }
        #captcha-image { display: block; max-width: 100%; height: auto; }
        input {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            font-size: 17px;
            letter-spacing: 3px;
            text-transform: uppercase;
        }
        input:focus { outline: 3px solid rgba(54, 105, 210, .16); border-color: #3669d2; }
        button {
            width: 100%;
            margin-top: 16px;
            padding: 13px 18px;
            border: 0;
            border-radius: 9px;
            background: #285dbb;
            color: #fff;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
        }
        button:hover { background: #1d4d9f; }
        .hint { margin: 9px 0 0; font-size: 13px; }
        .message {
            margin-top: 22px;
            padding: 13px 15px;
            border-radius: 9px;
            line-height: 1.5;
        }
        .success { background: #e9f8ef; color: #17653a; }
        .error { background: #fff0ef; color: #a42b24; }
        .warning { color: #a42b24; font-size: 14px; }
        .back { display: inline-block; margin-top: 22px; font-size: 14px; }
    </style>
</head>
<body>
<main>
    <h1>Проверка регистрации</h1>
    <p>
        Введите в поле шесть символов, которые изображены на картинке.
        Код создаётся случайно и хранится в пользовательской сессии.
    </p>

    <form method="post" action="">
        <label for="captcha">Символы с изображения</label>
        <div class="captcha-frame">
            <img
                id="captcha-image"
                src="noise-picture.php?v=<?= htmlspecialchars($imageVersion, ENT_QUOTES, 'UTF-8') ?>"
                alt="Изображение с проверочным кодом"
                width="600"
            >
        </div>
        <p id="image-warning" class="warning" role="status" hidden>
            Изображение не загрузилось. Проверьте, включён ли показ картинок в браузере,
            а также доступность расширения GD на сервере.
        </p>
        <p class="hint">Регистр букв не имеет значения.</p>

        <input
            type="text"
            id="captcha"
            name="captcha"
            maxlength="6"
            minlength="6"
            autocomplete="off"
            autocapitalize="characters"
            spellcheck="false"
            placeholder="Например, A7BC9D"
            required
        >

        <button type="submit">Проверить</button>
    </form>

    <?php if ($message !== ''): ?>
        <div class="message <?= htmlspecialchars($messageType, ENT_QUOTES, 'UTF-8') ?>" role="alert">
            <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <a class="back" href="index.html">← К описанию лабораторной</a>
</main>

<script>
    const captchaImage = document.getElementById('captcha-image');
    const imageWarning = document.getElementById('image-warning');

    function checkCaptchaImage() {
        if (!captchaImage.complete || captchaImage.naturalWidth === 0) {
            imageWarning.hidden = false;
        }
    }

    captchaImage.addEventListener('error', () => {
        imageWarning.hidden = false;
    });

    window.addEventListener('load', checkCaptchaImage);
</script>
</body>
</html>
