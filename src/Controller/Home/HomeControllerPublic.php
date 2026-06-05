<?php

namespace Danish\Todolist\Controller\Home;

use Danish\Todolist\App\View;

class HomeControllerPublic
{
    function index()
    {
        $model = [
            "title" => "Aplikasi Todolist",
            "content" => "Aplikasi Todolist"
        ];

        // require __DIR__ . "/../../View/Public/Home/index.php";

        View::render("Public/Home/index", $model);
    }
    function about()
    {
        echo "halaman About";
    }
}