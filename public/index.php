<?php

require_once  '../verdor/autoload.php';


$route = new \PlugRoute\PlugRoute();

$route->get('/')
    ->callback(function() {
        echo 'basic route';
    });

$route->run();