<?php
namespace Project\Controllers;

use \Core\Controller;
use \Project\Models\Hello;

class HelloController extends Controller
{
    public function index($params = [])
    {
        $this->title = 'Фреймворк работает!';
        new Hello(); // Проверяем подключение к базе данных.
        return $this->render('hello/index');
    }
}
