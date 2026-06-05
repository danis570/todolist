<?php

namespace Danish\Todolist\Middleware;

interface Middleware
{
    function before(): void;
}
