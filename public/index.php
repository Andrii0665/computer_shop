<?php

require_once __DIR__ . '/../app/Core/Router.php';
require_once __DIR__ . '/../app/Core/View.php';
require_once __DIR__ . '/../app/Controllers/PageController.php';

$GLOBALS['config'] = require __DIR__ . '/../config/config.php';

$router = new Router();

$router->get('/', [PageController::class, 'home']);
$router->get('/catalog', [PageController::class, 'catalog']);
$router->get('/promotions', [PageController::class, 'promotions']);
$router->get('/gallery', [PageController::class, 'gallery']);

$router->dispatch(
    $_SERVER['REQUEST_METHOD'],
    $_SERVER['REQUEST_URI'],
    $GLOBALS['config']['base_url']
);