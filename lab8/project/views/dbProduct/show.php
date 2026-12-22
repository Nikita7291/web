<?php if ($product): ?>
    <h1><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></h1>
    <p>Цена: <?= htmlspecialchars((string) $product['price'], ENT_QUOTES, 'UTF-8') ?>$</p>
    <p>Количество: <?= htmlspecialchars((string) $product['quantity'], ENT_QUOTES, 'UTF-8') ?></p>
    <p>Описание: <?= htmlspecialchars($product['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
<?php else: ?>
    <h1>Продукт не найден</h1>
<?php endif; ?>
