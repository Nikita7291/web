<h1>Информация о пользователе №<?= (int) $id ?></h1>
<?php if ($value !== null): ?>
    <p><?= htmlspecialchars($key, ENT_QUOTES, 'UTF-8') ?>: <strong><?= htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8') ?></strong></p>
<?php else: ?>
    <p>Пользователь или указанное поле не найдены. Используйте key: name, age или salary.</p>
<?php endif; ?>
