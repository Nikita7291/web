<?php
namespace Project\Controllers;

use \Core\Controller;

class TestController extends Controller
{
    public function act1($params = [])
    {
        $this->title = 'Действие act1 контроллера Test';
        return $this->render('test/act1', [
            'message' => 'Это первое действие контроллера TestController.',
        ]);
    }

    public function act2($params = [])
    {
        $this->title = 'Действие act2 контроллера Test';
        return $this->render('test/act2', [
            'message' => 'Это второе действие контроллера TestController.',
        ]);
    }

    public function act3($params = [])
    {
        $this->title = 'Действие act3 контроллера Test';
        return $this->render('test/act3', [
            'message' => 'Это третье действие контроллера TestController.',
        ]);
    }
}
