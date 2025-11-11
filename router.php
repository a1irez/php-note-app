<?php

$routes = require('routes.php');

function routeToController($uri, $routes) {
    if(array_key_exists($uri, $routes)) {
        require $routes[$uri];
    } else {
        abort();
    }
}

function abort($code=404) {
    http_response_code($code);
    require "views/{$code}.php";
    die();
}

$uri = parse_url($_SERVER["REQUEST_URI"])["path"];
routeToController($uri, $routes);

// dd($uri);

// if($uri === '/lara-blog/') {
//     require "controllers/index.php";

// } else if($uri === '/lara-blog/about') {
//     require "controllers/about.php";

// } else if($uri === '/lara-blog/contact') {
//     require "controllers/contact.php";
// }