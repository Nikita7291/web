<?php
declare(strict_types=1);

require_once __DIR__ . '/NewsDB.class.php';

header('X-Content-Type-Options: nosniff');

if (!class_exists(DOMDocument::class)) {
    http_response_code(500);
    header('Content-Type: text/plain; charset=UTF-8');
    echo 'Для RSS требуется расширение PHP DOM.';
    exit;
}

$news = new NewsDB();
if ($news->getError() !== null) {
    http_response_code(503);
    header('Content-Type: text/plain; charset=UTF-8');
    echo 'Не удалось открыть базу новостей. Проверьте права на папку news.';
    exit;
}

/*
 * Пересоздаём XML при каждом запросе. Поэтому лента открывается даже тогда,
 * когда база уже существовала до появления файла rss.xml.
 */
$news->createRss();
$rssFile = __DIR__ . '/rss.xml';

if (!is_file($rssFile) || !is_readable($rssFile)) {
    http_response_code(503);
    header('Content-Type: text/plain; charset=UTF-8');
    echo 'Не удалось создать rss.xml. Проверьте права на запись в папку news.';
    exit;
}

$document = new DOMDocument('1.0', 'UTF-8');
$document->preserveWhiteSpace = false;
if (!$document->load($rssFile, LIBXML_NONET)) {
    http_response_code(500);
    header('Content-Type: text/plain; charset=UTF-8');
    echo 'Файл RSS имеет некорректный XML.';
    exit;
}

/* В ответе для RSS-клиентов используем абсолютные ссылки на новости. */
$host = (string) ($_SERVER['HTTP_HOST'] ?? '');
if ($host !== '' && preg_match('/^[a-z0-9.-]+(?::[0-9]{1,5})?$/i', $host)) {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $directory = rtrim(str_replace('\\', '/', dirname((string) ($_SERVER['SCRIPT_NAME'] ?? '/'))), '/');
    $newsUrl = $scheme . '://' . $host . $directory . '/news.php';

    $channel = $document->getElementsByTagName('channel')->item(0);
    if ($channel instanceof DOMElement) {
        $channelLink = $channel->getElementsByTagName('link')->item(0);
        if ($channelLink !== null) {
            $channelLink->nodeValue = $newsUrl;
        }
    }

    foreach ($document->getElementsByTagName('item') as $item) {
        $link = $item->getElementsByTagName('link')->item(0);
        if ($link === null) {
            continue;
        }

        if (preg_match('/#news-(\d+)$/', (string) $link->nodeValue, $matches)) {
            $link->nodeValue = $newsUrl . '#news-' . $matches[1];
        } else {
            $link->nodeValue = $newsUrl;
        }
    }
}

$xml = $document->saveXML();
if ($xml === false) {
    http_response_code(500);
    header('Content-Type: text/plain; charset=UTF-8');
    echo 'Не удалось сформировать RSS.';
    exit;
}

header('Content-Type: application/rss+xml; charset=UTF-8');
header('Cache-Control: no-store, no-cache, must-revalidate');
echo $xml;
