<?php if ($page): ?>
    <h1><?= htmlspecialchars($page['title'], ENT_QUOTES, 'UTF-8') ?></h1>
    <p><?= nl2br(htmlspecialchars($page['text'], ENT_QUOTES, 'UTF-8')) ?></p>
<?php else: ?>
    <h1>Страница не найдена</h1>
    <p>В таблице pages нет записи с id <?= (int) $id ?>.</p>
<?php endif; ?>
