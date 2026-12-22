<?php if ($page): ?>
    <h1><?= htmlspecialchars($page['title'], ENT_QUOTES, 'UTF-8') ?></h1>
    <p><?= htmlspecialchars($page['text'], ENT_QUOTES, 'UTF-8') ?></p>
<?php else: ?>
    <h1>Страница не найдена</h1>
    <p>Страницы с номером <?= (int) $id ?> нет в массиве.</p>
<?php endif; ?>
