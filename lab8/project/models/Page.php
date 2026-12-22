<?php
namespace Project\Models;

use \Core\Model;

class Page extends Model
{
    public function getById($id)
    {
        $id = (int) $id;
        return $this->findOne("SELECT * FROM page WHERE id=$id");
    }

    public function getByRange($from, $to)
    {
        $from = (int) $from;
        $to = (int) $to;
        return $this->findMany("SELECT * FROM page WHERE id >= $from AND id <= $to");
    }

    public function getArticleById($id)
    {
        $id = (int) $id;
        return $this->findOne("SELECT * FROM pages WHERE id=$id");
    }

    public function getAllArticles()
    {
        return $this->findMany('SELECT id, title FROM pages ORDER BY id');
    }
}
