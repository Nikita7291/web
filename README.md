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
- `.github/workflows/deploy.yml` — ручной FTPS-деплой содержимого папки `lab1/` в каталог сайта.

## Локальный запуск

Требуется PHP 8.0 или новее. Из корня репозитория:

```bash
php -S localhost:8000 -t lab1
```

Откройте http://localhost:8000/ или http://localhost:8000/uml.html.

## Деплой на InfinityFree

1. Откройте Settings → Secrets and variables → Actions в репозитории.
2. Создайте следующие Repository secrets:
   - `FTP_SERVER` — `ftpupload.net`
   - `FTP_USERNAME` — имя пользователя FTP из панели InfinityFree
   - `FTP_PASSWORD` — пароль FTP из панели InfinityFree
   - `FTP_SERVER_DIR` — `/htdocs/`
3. Откройте вкладку Actions.
4. Выберите `Deploy to InfinityFree` → `Run workflow` → `Run workflow`.
5. После успешного завершения откройте адрес своего сайта.

Для передачи файлов используется FTPS с шифрованием. В деплой отправляется содержимое `lab1/`, а не сама папка `lab1`, поэтому `index.php` будет находиться в корне сайта.

Не размещайте FTP-пароль в исходном коде или README. Используйте только GitHub Actions Secrets.

Все учётные данные пользователей в примере демонстрационные. Не используйте реальные пароли.
