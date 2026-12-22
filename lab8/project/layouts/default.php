<?php $baseUrl = defined('BASE_PATH') ? BASE_PATH : ''; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/project/webroot/styles.css">
    <title><?= htmlspecialchars($title ?: 'Лабораторная работа № 8', ENT_QUOTES, 'UTF-8') ?></title>
</head>
<body>
    <header class="site-header">
        <img src="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/project/webroot/mvc.svg" alt="MVC" class="site-logo">
        <div>хедер сайта</div>
    </header>

    <div class="container">
        <aside class="sidebar left">
            левый сайдбар
            <nav>
                <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/">Главная</a>
                <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/test/act1/">TestController</a>
                <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/nums/2/3/4/">Сумма чисел</a>
                <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/user/all/">Пользователи</a>
                <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/products/all/">Продукты</a>
                <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/pages/">Страницы из БД</a>
            </nav>
        </aside>

        <main>
            <?= $content ?>
        </main>

        <aside class="sidebar right">
            правый сайдбар
            <p>Лабораторная работа № 8</p>
            <img src="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/project/webroot/mvc.svg" alt="Схема MVC" class="side-image">
        </aside>
    </div>

    <footer>футер сайта</footer>
</body>
</html>
