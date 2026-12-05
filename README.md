# Лабораторная работа № 1 — «Классы и интерфейсы»

Решение на PHP со строгой типизацией.

## Содержимое

- `lab1/index.php` — перенаправляет посетителя на демонстрацию `users.php`.
- `lab1/users.php` — страница с демонстрацией работы классов и объектов.
- `lab1/MyProject/Classes/AbstractUser.php` — абстрактный базовый класс.
- `lab1/MyProject/Classes/User.php` — обычный пользователь, конструктор, деструктор и статический счётчик.
- `lab1/MyProject/Classes/SuperUser.php` — наследник User с ролью и отдельным статическим счётчиком.
- `lab1/MyProject/Classes/SuperUserInterface.php` — интерфейс с методом getInfo().
- `lab1/uml.html` и `lab1/uml.svg` — страница и векторная UML-диаграмма.
- `lab1/lab1.puml` — исходный файл PlantUML.
- `.github/workflows/deploy.yml` — ручной FTP-деплой только содержимого папки `lab1/` в корень сайта.

## Локальный запуск

Требуется PHP 8.0 или новее. Из корня репозитория:

```bash
php -S localhost:8000 -t lab1
```

Откройте http://localhost:8000/ или http://localhost:8000/uml.html.

## Деплой на Sprinthost

Workflow запускается вручную: вкладка Actions → Deploy to Sprinthost → Run workflow.
Добавьте Repository secrets `FTP_SERVER`, `FTP_USERNAME`, `FTP_PASSWORD` и `FTP_SERVER_DIR` в Settings → Secrets and variables → Actions.

`FTP_SERVER` — IP аккаунта из раздела «Сайты» → «IP-адреса» (либо домен, если он делегирован на Sprinthost).
`FTP_USERNAME` и `FTP_PASSWORD` — логин и пароль основного FTP-аккаунта либо отдельного FTP-пользователя.
`FTP_SERVER_DIR` — абсолютный путь к каталогу сайта, например `/home/LOGIN/domains/DOMAIN/public_html/`.

Не запускайте деплой, пока не проверите адрес FTP-сервера и путь назначения в панели хостинга.

Все учётные данные пользователей в примере демонстрационные. Не используйте реальные пароли.
