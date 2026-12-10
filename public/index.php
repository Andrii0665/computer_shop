<?php

ini_set('display_errors', '1');
error_reporting(E_ALL);

session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax',
    // 'secure' => true,
]);
session_start();

$GLOBALS['config'] = require __DIR__ . '/../config/config.php';

spl_autoload_register(function (string $class): void {

    $directories = [
        'Core',
        'Controllers',
        'Models'
    ];

    foreach ($directories as $dir) {

        $file = __DIR__ . "/../app/$dir/$class.php";

        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});


$router = new Router();

$router->get('/',           [PageController::class, 'home']);
$router->get('/catalog',    [PageController::class, 'catalog']);
$router->get('/product',    [PageController::class, 'product']);
$router->get('/promotions', [PageController::class, 'promotions']);
$router->get('/gallery',    [PageController::class, 'gallery']);

$router->get('/contact',  [ContactController::class, 'show']);
$router->post('/contact', [ContactController::class, 'submit']);

$router->get('/register',  [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'register']);
$router->get('/login',     [AuthController::class, 'showLogin']);
$router->post('/login',    [AuthController::class, 'login']);
$router->post('/logout',   [AuthController::class, 'logout']);

$router->get('/admin', [AdminController::class, 'index']);

$router->dispatch(
    $_SERVER['REQUEST_METHOD'],
    $_SERVER['REQUEST_URI'],
    $GLOBALS['config']['base_url']
);