# Лабораторная работа № 1 — «Классы и интерфейсы»

Решение на PHP со строгой типизацией.

## Содержимое

- `lab1/users.php` — страница с демонстрацией работы классов и объектов.
- `lab1/MyProject/Classes/AbstractUser.php` — абстрактный базовый класс.
- `lab1/MyProject/Classes/User.php` — обычный пользователь, конструктор, деструктор и статический счётчик.
- `lab1/MyProject/Classes/SuperUser.php` — наследник User с ролью и отдельным статическим счётчиком.
- `lab1/MyProject/Classes/SuperUserInterface.php` — интерфейс с методом getInfo().
- `lab1/lab1.puml` — исходный файл UML-диаграммы PlantUML.
- `.github/workflows/deploy.yml` — заготовка автоматического FTP-деплоя.

## Локальный запуск

Требуется PHP 8.0 или новее. Из корня репозитория:

```bash
php -S localhost:8000 -t lab1
```

Откройте http://localhost:8000/users.php.

## Деплой

Workflow в `.github/workflows/deploy.yml` требует настройки FTP-параметров в Settings → Secrets and variables → Actions. Перед использованием проверьте FTP-хост и путь назначения в соответствии с данными вашего хостинга.

Все учётные данные пользователей в примере демонстрационные. Не используйте реальные пароли.