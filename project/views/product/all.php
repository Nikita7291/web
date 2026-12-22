<h1>Все продукты из массива</h1>
<table>
    <tr><th>ID</th><th>Название</th><th>Цена</th><th>Количество</th><th>Категория</th><th>Стоимость</th></tr>
    <?php foreach ($products as $id => $product): ?>
        <tr>
            <td><?= (int) $id ?></td>
            <td><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= (int) $product['price'] ?>$</td>
            <td><?= (int) $product['quantity'] ?></td>
            <td><?= htmlspecialchars($product['category'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= (int) ($product['price'] * $product['quantity']) ?>$</td>
        </tr>
    <?php endforeach; ?>
</table>
