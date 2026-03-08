<?php

class NewsController
{
    public function index()
    {
        include BASE_PATH . '/app/views/news/list.php';
    }

    public function show($id)
    {
        // Load individual news article view
        include BASE_PATH . '/app/views/news/show.php';
    }
}
