<?php

use Danish\Todolist\App\Router;
use Danish\Todolist\Controller\Home\HomeControllerPublic;
use Danish\Todolist\Controller\TestRegexController;
use Danish\Todolist\Middleware\AuthMiddleware;

require_once __DIR__ . "/../vendor/autoload.php";

// test regex
Router::add("GET", "/regex/([0-9a-zA-Z]*)/categories/([0-9a-zA-Z]*)", TestRegexController::class, "twoParams");
Router::add("GET", "/regex/([0-9a-zA-Z]*)", TestRegexController::class, "twoParams");

// public
Router::add("GET", "/", HomeControllerPublic::class, "index");
Router::add("GET", "/about", HomeControllerPublic::class, "about", [AuthMiddleware::class]);

// users
Router::run();