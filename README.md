# Лабораторные работы по PHP

Репозиторий содержит шесть практических работ по веб-программированию.

| Каталог | Тема | Точка входа |
|---|---|---|
| lab1 | Классы и интерфейсы | lab1/users.php |
| lab2 | Singleton, Factory Method, MVC | lab2/index.html |
| lab3 | SQLite3 и ООП | lab3/news/news.php |
| lab4 | SPL, Iterator, IteratorAggregate | lab4/numbers_squared.php |
| lab5 | XML и RSS | lab5/news/news.php |
| lab6 | PDO и транзакции | lab6/news/news.php |

## Требования

Для лабораторных 1–2 нужен PHP 8.2+. Для 3–5 — PHP с расширениями SQLite3 и DOM. Для лабораторной 6 дополнительно нужен PDO_SQLITE.

Чтобы запустить проект локально, перейдите в корень репозитория и выполните:

~~~bash
php -S 127.0.0.1:8000
~~~

Затем откройте http://127.0.0.1:8000/. Файлы news.db и rss.xml создаются приложениями во время работы и не добавляются в Git.

На учебном хостинге каталоги lab3/news, lab4/news, lab5/news и lab6/news должны быть доступны PHP-процессу для записи.
