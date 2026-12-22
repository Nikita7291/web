<?php
namespace Project\Controllers;

use \Core\Controller;

class ErrorController extends Controller
{
    public function notFound($params = [])
    {
        $this->title = 'Страница не найдена';
        return $this->render('error/notFound');
    }
}
