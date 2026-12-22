<h1>Первые <?= (int) $count ?> пользователей</h1>
<table>
    <tr><th>ID</th><th>Имя</th><th>Возраст</th><th>Зарплата</th></tr>
    <?php foreach ($users as $id => $user): ?>
        <tr>
            <td><?= (int) $id ?></td>
            <td><?= htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($user['age'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= (int) $user['salary'] ?></td>
        </tr>
    <?php endforeach; ?>
</table>
