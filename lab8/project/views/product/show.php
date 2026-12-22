<?php if ($product): ?>
    <h1>Продукт "<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>" из категории "<?= htmlspecialchars($product['category'], ENT_QUOTES, 'UTF-8') ?>"</h1>
    <p>Цена: <?= (int) $product['price'] ?>$, количество: <?= (int) $product['quantity'] ?></p>
    <p>Стоимость (цена * количество): <strong><?= (int) ($product['price'] * $product['quantity']) ?>$</strong></p>
<?php else: ?>
    <h1>Продукт не найден</h1>
    <p>Продукта с номером <?= (int) $id ?> нет в массиве.</p>
<?php endif; ?>
