<?php
namespace Project\Controllers;

use \Core\Controller;
use \Project\Models\Page;

class PageController extends Controller
{
    private $pages;

    public function __construct()
    {
        $this->pages = [
            1 => ['title' => 'страница 1', 'text' => 'текст страницы 1'],
            2 => ['title' => 'страница 2', 'text' => 'текст страницы 2'],
            3 => ['title' => 'страница 3', 'text' => 'текст страницы 3'],
        ];
    }

    // Страницы из массива для задания на представления.
    public function show($params = [])
    {
        $id = (int) ($params['id'] ?? 0);
        $page = $this->pages[$id] ?? null;

        $this->title = $page['title'] ?? 'Страница не найдена';
        return $this->render('page/show', [
            'page' => $page,
            'id' => $id,
        ]);
    }

    // Проверка методов модели для таблицы page.
    public function testModel($params = [])
    {
        $model = new Page();
        $byId3 = $model->getById(3);
        $byId5 = $model->getById(5);
        $byRange = $model->getByRange(2, 5);

        $this->title = 'Проверка модели Page';
        return $this->render('page/modelTest', [
            'byId3' => $byId3,
            'byId5' => $byId5,
            'byRange' => $byRange,
        ]);
    }

    // Одна статья из таблицы pages.
    public function one($params = [])
    {
        $id = (int) ($params['id'] ?? 0);
        $page = (new Page())->getArticleById($id);

        $this->title = $page['title'] ?? 'Страница не найдена';
        return $this->render('pages/one', [
            'page' => $page,
            'id' => $id,
        ]);
    }

    // Список статей из таблицы pages.
    public function all($params = [])
    {
        $pages = (new Page())->getAllArticles();
        $this->title = 'Все страницы';
        return $this->render('pages/all', ['pages' => $pages]);
    }
}
