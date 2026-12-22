<h1>Продукты из базы данных</h1>
<?php if ($products): ?>
    <table>
        <tr><th>ID</th><th>Название</th><th>Цена</th><th>Количество</th><th>Описание</th></tr>
        <?php foreach ($products as $product): ?>
            <tr>
                <td><?= (int) $product['id'] ?></td>
                <td><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((string) $product['price'], ENT_QUOTES, 'UTF-8') ?>$</td>
                <td><?= (int) $product['quantity'] ?></td>
                <td><?= htmlspecialchars($product['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php else: ?>
    <p>В таблице products пока нет записей.</p>
<?php endif; ?>
