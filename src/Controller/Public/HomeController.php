<?php

namespace Danish\Todolist\Controller\Public;

use Danish\Todolist\App\View;

class HomeController
{
    function index()
    {
        $model = [
            "title" => "Aplikasi Todolist",
            "content" => "Aplikasi Todolist"
        ];

        // require __DIR__ . "/../../View/Public/Home/index.php";

        View::render("Public/home", $model);
    }
    function about()
    {
        echo "halaman About";
    }
}
