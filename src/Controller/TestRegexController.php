<?php

namespace Danish\Todolist\Controller;

class TestRegexController
{
    function oneParams(string $regexId)
    {
        echo "regex: $regexId";
    }
    function twoParams(string $regexId = null, string $categoryId = null)
    {
        echo "regex: $regexId - Category: $categoryId";
    }
}
