-- Сначала создайте базу данных <login>_mvc в PhpMyAdmin,
-- выберите её, затем импортируйте этот SQL-файл.

CREATE TABLE IF NOT EXISTS `page` (
    `id` INT NOT NULL PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `text` TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `page` (`id`, `title`, `text`) VALUES
(1, 'Страница 1', 'Текст первой страницы'),
(2, 'Страница 2', 'Текст второй страницы'),
(3, 'Страница 3', 'Текст третьей страницы'),
(4, 'Страница 4', 'Текст четвёртой страницы'),
(5, 'Страница 5', 'Текст пятой страницы')
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`), `text` = VALUES(`text`);

CREATE TABLE IF NOT EXISTS `pages` (
    `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `text` TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `pages` (`id`, `title`, `text`) VALUES
(1, 'Первая статья', 'Текст первой статьи для демонстрации MVC.'),
(2, 'Вторая статья', 'Текст второй статьи для демонстрации MVC.'),
(3, 'Третья статья', 'Текст третьей статьи для демонстрации MVC.')
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`), `text` = VALUES(`text`);

CREATE TABLE IF NOT EXISTS `products` (
    `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL,
    `price` DECIMAL(10, 2) NOT NULL DEFAULT 0,
    `quantity` INT NOT NULL DEFAULT 0,
    `description` TEXT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `products` (`id`, `name`, `price`, `quantity`, `description`) VALUES
(1, 'product1', 100, 5, 'Описание первого продукта'),
(2, 'product2', 200, 6, 'Описание второго продукта'),
(3, 'product3', 300, 7, 'Описание третьего продукта'),
(4, 'product4', 400, 8, 'Описание четвёртого продукта'),
(5, 'product5', 500, 9, 'Описание пятого продукта')
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`), `price` = VALUES(`price`), `quantity` = VALUES(`quantity`), `description` = VALUES(`description`);
