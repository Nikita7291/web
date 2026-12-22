<h1>Пользователь №<?= (int) $id ?></h1>
<?php if ($user): ?>
    <p>Имя: <?= htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8') ?></p>
    <p>Возраст: <?= htmlspecialchars($user['age'], ENT_QUOTES, 'UTF-8') ?></p>
    <p>Зарплата: <?= (int) $user['salary'] ?></p>
<?php else: ?>
    <p>Пользователь с таким id не найден.</p>
<?php endif; ?>
