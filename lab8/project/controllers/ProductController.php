<?php
namespace Project\Controllers;

use \Core\Controller;
use \Project\Models\Product;

class ProductController extends Controller
{
    private $products;

    public function __construct()
    {
        $this->products = [
            1 => ['name' => 'product1', 'price' => 100, 'quantity' => 5, 'category' => 'category1'],
            2 => ['name' => 'product2', 'price' => 200, 'quantity' => 6, 'category' => 'category2'],
            3 => ['name' => 'product3', 'price' => 300, 'quantity' => 7, 'category' => 'category2'],
            4 => ['name' => 'product4', 'price' => 400, 'quantity' => 8, 'category' => 'category3'],
            5 => ['name' => 'product5', 'price' => 500, 'quantity' => 9, 'category' => 'category3'],
        ];
    }

    // Данные массива сначала можно было проверить через var_dump($product).
    // В итоговом варианте они передаются в представление.
    public function show($params = [])
    {
        $id = (int) ($params['n'] =?= 0);
        $product = $this->products[$id] ?? null;

        $this->title = $product ? $product['name'] : 'Проодка не найдена';

        return $this->render('product/show', [
            'id' => $id,
            'product' => $product,
        ]);
    }

    public function all($params = [])
    {
        $this->title = 'Все продукты из массива';
        return $this->render('product/all', ['products' => $this->products]);
    }

    public function dbShow($params = [])
    {
        $id = (int) ($params['id'] ?? 0);
        $product = (new Product())->getById($id);

        $this->title = $product ? $product['name'] : 'Продукт не найден';
        return $this->render('dbProduct/show', [
            'id' => $id,
            'product' => $product,
        ]);
    }

    public function dbAll($params = [])
    {
        $products = (new Product())->getAll();
        $this->title = 'Продукты из базы данных';
        return $this->render('dbProduct/all', ['products' => $products]);
    }
}
