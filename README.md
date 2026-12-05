# Лабораторная работа № 1 — «Классы и интерфейсы»

Решение на PHP со строгой типизацией.

## Содержимое

- `lab1/users.php` — страница с демонстрацией работы классов и объектов.
- `lab1/MyProject/Classes/AbstractUser.php` — абстрактный базовый класс.
- `lab1/MyProject/Classes/User.php` — обычный пользователь, конструктор, деструктор и статический счётчик.
- `lab1/MyProject/Classes/SuperUser.php` — наследник User с ролью и отдельным статическим счётчиком.
- `lab1/MyProject/Classes/SuperUserInterface.php` — интерфейс с методом getInfo().
- `lab1/uml.html` — веб-страница с UML-диаграммой классов.
- `lab1/uml.svg` — векторная UML-диаграмма.
- `lab1/lab1.puml` — исходный файл PlantUML.
- `.github/workflows/deploy.yml` — ручной запуск FTP-деплоя после настройки хостинга.

## Локальный запуск

Требуется PHP 8.0 или новее. Из корня репозитория:

```bash
php -S localhost:8000 -t lab1
```

Откройте http://localhost:8000/users.php. UML-диаграмма открывается по адресу http://localhost:8000/uml.html.

## Деплой

Workflow запускается вручную: вкладка Actions → Deploy to Sprinthost → Run workflow.
Перед запуском добавьте в Settings → Secrets and variables → Actions четыре Repository secrets:

- `FTP_SERVER` — адрес FTP-сервера из панели хостинга;
- `FTP_USERNAME` — FTP-логин;
- `FTP_PASSWORD` — FTP-пароль;
- `FTP_SERVER_DIR` — полный путь к каталогу сайта на сервере.

Не запускайте деплой, пока не проверите адрес FTP-сервера и путь назначения в панели хостинга.

Все учётные данные пользователей в примере демонстрационные. Не используйте реальные пароли.
