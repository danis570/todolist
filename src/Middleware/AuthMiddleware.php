<?php

namespace Danish\Todolist\Middleware;

class AuthMiddleware implements Middleware
{
    function before(): void
    {
        if(!isset($_SESSION['user'])){
            header("Location: /login");
            exit();
        }
    }
}
