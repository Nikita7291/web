<h1>Все страницы</h1>
<?php if ($pages): ?>
    <table>
        <tr><th>ID</th><th>Заголовок</th><th>Ссылка</th></tr>
        <?php foreach ($pages as $page): ?>
            <tr>
                <td><?= (int) $page['id'] ?></td>
                <td><?= htmlspecialchars($page['title'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><a href="<?= htmlspecialchars(BASE_PATH, ENT_QUOTES, 'UTF-8') ?>/page/<?= (int) $page['id'] ?>/">Открыть страницу</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php else: ?>
    <p>В таблице pages пока нет записей.</p>
<?php endif; ?>
