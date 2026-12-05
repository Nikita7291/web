# Лабораторная работа № 2 — Шаблоны проектирования

Выполнены три практические части задания:

1. **Singleton** — класс Settings хранит числовое, строковое и логическое значения. Повторный вызов Settings::get() возвращает тот же объект.
2. **Factory Method** — Router::parse('users') создаёт коллекцию Users с пятью пользователями. factory_use.php выводит все записи.
3. **MVC** — контроллер получает модель пользователей, декораторы подготавливают данные, а MarkdownView формирует ответ Markdown. mvc_use.php выводит всех пользователей в этом формате.

## Запуск

Требуется PHP 8.2 или новее. Для встроенного веб-сервера PHP из корня репозитория выполните:

~~~bash
php -S localhost:8000
~~~

Затем откройте http://localhost:8000/lab2/.

## Composer и диаграммы

В composer.json подключён dev-пакет smeghead/php-class-diagram. Установите зависимости в этом каталоге:

~~~bash
cd lab2
composer install
~~~

Генерация исходных диаграмм PlantUML из каталога patterns:

~~~bash
vendor/bin/php-class-diagram patterns/singleton > patterns/diagrams/singleton-generated.puml
vendor/bin/php-class-diagram patterns/factory > patterns/diagrams/factory-generated.puml
vendor/bin/php-class-diagram patterns/mvc > patterns/diagrams/mvc-generated.puml
~~~

Для просмотра .puml установите расширение php-class-diagram и расширение PlantUML для Visual Studio Code. Исходные диаграммы, подготовленные для этой работы, находятся в patterns/diagrams/.

## Ссылки

- Singleton — пример: patterns/settings_use.php
- Factory Method — пример: patterns/factory_use.php
- MVC / MarkdownView — пример: patterns/mvc_use.php
- Диаграммы классов: patterns/diagrams/README.md

Все пользователи в примерах — вымышленные демонстрационные данные.
