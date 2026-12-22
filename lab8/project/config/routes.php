<?php
use \Core\Route;

return [
    new Route('/', 'hello', 'index'),
    new Route('/hello/', 'hello', 'index'),

    // Контроллер TestController.
    new Route('/test/act1/', 'test', 'act1'),
    new Route('/test/act2/', 'test', 'act2'),
    new Route('/test/act3/', 'test', 'act3'),

    // Контроллер NumController.
    new Route('/nums/:n1/:n2/:n3/', 'num', 'sum'),

    // Контроллер UserController. Статические маршруты идут раньше динамических.
    new Route('/user/all/', 'user', 'all'),
    new Route('/user/first/:n/', 'user', 'first'),
    new Route('/user/:id/:key/', 'user', 'info'),
    new Route('/user/:id/', 'user', 'show'),

    // Продукты из массива в контроллере.
    new Route('/products/all/', 'product', 'all'),
    new Route('/product/:n/', 'product', 'show'),

    // Страницы из массива и проверка модели page.
    new Route('/static-page/:id/', 'page', 'show'),
    new Route('/page-model/test/', 'page', 'testModel'),

    // Статьи из таблицы pages.
    new Route('/pages/', 'page', 'all'),
    new Route('/page/:id/', 'page', 'one'),

    // Продукты из базы данных.
    new Route('/db-products/', 'product', 'dbAll'),
    new Route('/db-product/:id/', 'product', 'dbShow'),
];
