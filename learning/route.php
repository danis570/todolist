<?php

$cars = [];

$cars = [
    ["1" => "bugati", "8" => "mclarn"],
    ["3" => "mobilio", "4" => "honda"]
];

$cars[] = ["5" => "ferari", "6" => "yamaha"];
$no = 1;
foreach ($cars as $car) {
    
    foreach ($car as $name) {
        echo $no . " mobil name: " .
            $name . PHP_EOL;
        $no++;
    }
}

// print_r($cars);