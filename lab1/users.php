<?php
declare(strict_types=1);

use MyProject\Classes\SuperUser;
use MyProject\Classes\User;

/**
 * Загружает классы из каталога MyProject/Classes по имени пространства имён.
 */
spl_autoload_register(static function (string $class): void {
    $prefix = 'MyProject\\Classes\\';

    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $file = __DIR__ . '/MyProject/Classes/'
        . str_replace('\\', DIRECTORY_SEPARATOR, $relativeClass)
        . '.php';

    if (is_file($file)) {
        require_once $file;
    }
});

$users = [
    new User('Иван Иванов', 'ivan', 'demo_ivan_123'),
    new User('Мария Петрова', 'maria', 'demo_maria_456'),
    new User('Алексей Смирнов', 'alex', 'demo_alex_789'),
];

$admin = new SuperUser(
    'Администратор',
    'admin',
    'demo_admin_123',
    'Главный администратор'
);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Лабораторная работа № 1 — Классы и интерфейсы</title>
    <style>
        :root {
            color-scheme: light;
            font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: #172033;
            background: #f3f5f9;
        }
        * { box-sizing: border-box; }
        body { margin: 0; padding: 40px 18px; }
        main { width: min(940px, 100%); margin: 0 auto; }
        .hero, .panel {
            background: #fff;
            border: 1px solid #e4e8f0;
            border-radius: 18px;
            padding: 26px;
            margin-bottom: 20px;
            box-shadow: 0 8px 26px rgba(30, 45, 75, .045);
        }
        .eyebrow {
            color: #5267c8;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .12em;
            text-transform: uppercase;
        }
        h1 { margin: 8px 0; font-size: clamp(26px, 5vw, 38px); }
        h2 { margin: 0 0 18px; font-size: 21px; }
        .muted { color: #68738a; line-height: 1.6; }
        .users-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 14px;
        }
        .user-card {
            padding: 18px;
            border: 1px solid #e7eaf1;
            border-radius: 13px;
            background: #fbfcff;
        }
        .user-card h3 { margin: 0 0 12px; font-size: 17px; }
        .user-card p, .role-line { margin: 7px 0; color: #59647a; }
        .user-card span, .role-line span { color: #202b42; font-weight: 700; }
        .user-type { color: #74809a !important; font-size: 12px; }
        .role-line { margin: 0 0 12px 18px; }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 12px;
        }
        .stat { border-radius: 13px; padding: 18px; background: #f1f4ff; }
        .stat strong { display: block; font-size: 30px; color: #4359bd; }
        .stat span { color: #59647a; font-size: 13px; }
        pre {
            overflow-x: auto;
            padding: 18px;
            border-radius: 12px;
            background: #111827;
            color: #dce5f7;
            line-height: 1.55;
        }
        .delete-message { margin: 8px 0; color: #7a8497; font-size: 13px; }
        footer { color: #818ba0; text-align: center; font-size: 12px; padding: 8px; }
    </style>
</head>
<body>
<main>
    <header class="hero">
        <div class="eyebrow">Web programming · PHP · ООП</div>
        <h1>Классы и интерфейсы</h1>
        <p class="muted">
            Лабораторная работа № 1. Демонстрация классов, наследования,
            пространства имён, автозагрузки, абстрактного класса, интерфейса
            и статических свойств.
        </p>
    </header>

    <section class="panel">
        <h2>Обычные пользователи</h2>
        <div class="users-grid">
            <?php foreach ($users as $user): ?>
                <?php $user->showInfo(); ?>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="panel">
        <h2>Суперпользователь</h2>
        <?php $admin->showInfo(); ?>
    </section>

    <section class="panel">
        <h2>Результат работы статических счётчиков</h2>
        <div class="stats">
            <div class="stat">
                <strong><?= User::getCount(); ?></strong>
                <span>Всего обычных пользователей</span>
            </div>
            <div class="stat">
                <strong><?= SuperUser::getCount(); ?></strong>
                <span>Всего суперпользователей</span>
            </div>
        </div>
    </section>

    <section class="panel">
        <h2>Результат метода getInfo()</h2>
        <p class="muted">
            Ассоциативный массив свойств объекта SuperUser, выведенный с помощью
            print_r(). Пароль здесь демонстрационный — не используйте реальные пароли.
        </p>
        <pre><?= htmlspecialchars(print_r($admin->getInfo(), true), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></pre>
    </section>

    <section class="panel">
        <h2>Удаление объектов</h2>
        <p class="muted">При удалении объектов вызывается деструктор класса User.</p>
        <?php
        unset($users, $admin, $user);
        ?>
    </section>

    <footer>Лабораторная работа № 1 · PHP</footer>
</main>
</body>
</html>
