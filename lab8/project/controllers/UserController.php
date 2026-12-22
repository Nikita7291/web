<?php
namespace Project\Controllers;

use \Core\Controller;

class UserController extends Controller
{
    private $users;

    public function __construct()
    {
        $this->users = [
            1 => ['name' => 'user1', 'age' => '23', 'salary' => 1000],
            2 => ['name' => 'user2', 'age' => '24', 'salary' => 2000],
            3 => ['name' => 'user3', 'age' => '25', 'salary' => 3000],
            4 => ['name' => 'user4', 'age' => '26', 'salary' => 4000],
            5 => ['name' => 'user5', 'age' => '27', 'salary' => 5000],
        ];
    }

    public function show($params = [])
    {
        $id = (int) ($params['id'] ?? 0);
        $user = $this->users[$id] ?? null;
        $this->title = 'Информация о пользователе';

        return $this->render('user/show', [
            'id' => $id,
            'user' => $user,
        ]);
    }

    public function info($params = [])
    {
        $id = (int) ($params['id'] ?? 0);
        $key = (string) ($params['key'] ?? '');
        $user = $this->users[$id] ?? null;
        $value = ($user !== null && array_key_exists($key, $user)) ? $user[$key] : null;

        $this->title = 'Данные пользователя';

        return $this->render('user/info', [
            'id' => $id,
            'key' => $key,
            'value' => $value,
        ]);
    }

    public function all($params = [])
    {
        $this->title = 'Все пользователи';
        return $this->render('user/all', ['users' => $this->users]);
    }

    public function first($params = [])
    {
        $count = max(0, (int) ($params['n'] ?? 0));
        $users = array_slice($this->users, 0, $count, true);

        $this->title = 'Первые пользователи';
        return $this->render('user/first', [
            'users' => $users,
            'count' => $count,
        ]);
    }
}
