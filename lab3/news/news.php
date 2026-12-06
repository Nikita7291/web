<?php
declare(strict_types=1);

require_once __DIR__ . '/NewsDB.class.php';

$news = new NewsDB();
$errMsg = $news->getError() ?? '';

/** Экранирует данные перед выводом в HTML. */
function h(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require __DIR__ . '/save_news.inc.php';
}

if (isset($_GET['del'])) {
    require __DIR__ . '/delete_news.inc.php';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Новостная лента</title>
    <style>
        :root { color-scheme: light; font-family: Arial, sans-serif; color: #172033; background: #f3f5f9; }
        * { box-sizing: border-box; }
        body { margin: 0; padding: 34px 16px; }
        main { width: min(900px, 100%); margin: 0 auto; }
        header, section { background: white; border: 1px solid #e3e8f0; border-radius: 15px; padding: 24px; margin-bottom: 17px; }
        h1 { margin-top: 0; }
        label { display: block; margin: 13px 0 5px; font-weight: 600; }
        input, select, textarea { display: block; width: min(100%, 560px); padding: 10px 12px; border: 1px solid #ccd3df; border-radius: 8px; font: inherit; }
        button { margin-top: 15px; padding: 10px 17px; color: white; background: #3f5db8; border: 0; border-radius: 8px; cursor: pointer; }
        .error { padding: 10px 13px; color: #9c2525; background: #fff0f0; border-radius: 8px; }
        .meta { color: #68738a; font-size: 13px; }
        .news-item { padding: 12px 0; border-bottom: 1px solid #e9edf3; }
        .news-item:last-child { border-bottom: 0; }
        .delete-link { color: #a52c2c; }
        .diagram { width: 100%; height: auto; border: 1px solid #e4e8ef; border-radius: 10px; }
        a { color: #3156ac; }
    </style>
</head>
<body>
<main>
    <header>
        <p class="meta">PHP · ООП · SQLite</p>
        <h1>Последние новости</h1>
        <p>Добавление, просмотр и удаление записей новостной ленты.</p>
        <?php if (method_exists($news, 'createRss')): ?>
            <p><a href="rss.xml">Открыть RSS-ленту</a></p>
        <?php endif; ?>
    </header>

    <?php if ($errMsg !== ''): ?>
        <section><p class="error"><?= h($errMsg) ?></p></section>
    <?php endif; ?>

    <section>
        <h2>Добавить новость</h2>
        <form action="<?= h($_SERVER['PHP_SELF'] ?? 'news.php') ?>" method="post">
            <label for="title">Заголовок новости</label>
            <input id="title" type="text" name="title" maxlength="180" required>

            <label for="category">Категория</label>
            <select id="category" name="category" required>
                <?php if ($news instanceof Traversable): ?>
                    <?php foreach ($news as $id => $name): ?>
                        <option value="<?= (int) $id ?>"><?= h($name) ?></option>
                    <?php endforeach; ?>
                <?php else: ?>
                    <option value="1">Политика</option>
                    <option value="2">Культура</option>
                    <option value="3">Спорт</option>
                <?php endif; ?>
            </select>

            <label for="description">Текст новости</label>
            <textarea id="description" name="description" rows="5" maxlength="5000" required></textarea>

            <label for="source">Источник</label>
            <input id="source" type="text" name="source" maxlength="250" required>

            <button type="submit">Добавить новость</button>
        </form>
    </section>

    <section>
        <h2>Новостная лента</h2>
        <?php require __DIR__ . '/get_news.inc.php'; ?>
    </section>

    <?php if (is_file(__DIR__ . '/news.svg')): ?>
        <section>
            <h2>Диаграмма классов</h2>
            <img class="diagram" src="news.svg" alt="Диаграмма классов приложения новостной ленты">
            <p><a href="news.puml">Исходная диаграмма PlantUML</a></p>
        </section>
    <?php endif; ?>
</main>
</body>
</html>
