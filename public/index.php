<?php

$GLOBALS['config'] = require __DIR__ . '/../config/config.php';
$base  = $GLOBALS['config']['base_url'];
$debug = (bool) ($GLOBALS['config']['debug'] ?? false);

error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');

$path        = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$relative    = '/' . trim(substr($path, strlen($base)), '/');
$isAdminArea = $relative === '/admin' || str_starts_with($relative, '/admin/');

ini_set('session.use_strict_mode', '1');

session_name($isAdminArea ? 'ADMINSESSID' : 'SITESESSID');

session_set_cookie_params([
    'lifetime' => 0,
    'path'     => $isAdminArea ? $base . '/admin' : '/',
    'httponly' => true,
    'secure'   => !empty($_SERVER['HTTPS']),
    'samesite' => $isAdminArea ? 'Strict' : 'Lax',
]);

session_start();
spl_autoload_register(function (string $class): void {
    $directories = ['Core', 'Controllers', 'Controllers/Admin', 'Models'];

    foreach ($directories as $dir) {
        $file = __DIR__ . "/../app/$dir/$class.php";

        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

ErrorHandler::register($debug);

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

$router->get('/admin',         [AdminController::class, 'index']);
$router->get('/admin/login',   [AdminAuthController::class, 'showLogin']);
$router->post('/admin/login',  [AdminAuthController::class, 'login']);
$router->post('/admin/logout', [AdminAuthController::class, 'logout']);

$router->get('/admin/products',         [AdminProductController::class, 'index']);
$router->post('/admin/products/toggle', [AdminProductController::class, 'toggle']);
$router->post('/admin/products/discount',[AdminProductController::class, 'discount']);

$router->get('/admin/categories',         [AdminCategoryController::class, 'index']);
$router->get('/admin/categories/form',    [AdminCategoryController::class, 'form']);
$router->post('/admin/categories/save',   [AdminCategoryController::class, 'save']);
$router->post('/admin/categories/delete', [AdminCategoryController::class, 'delete']);

$router->get('/admin/manufacturers',         [AdminManufacturerController::class, 'index']);
$router->get('/admin/manufacturers/form',    [AdminManufacturerController::class, 'form']);
$router->post('/admin/manufacturers/save',   [AdminManufacturerController::class, 'save']);
$router->post('/admin/manufacturers/delete', [AdminManufacturerController::class, 'delete']);

$router->get('/admin/users',         [AdminUsersController::class, 'index']);
$router->post('/admin/users/role',   [AdminUsersController::class, 'changeRole']);
$router->post('/admin/users/block',  [AdminUsersController::class, 'block']);
$router->post('/admin/users/delete', [AdminUsersController::class, 'delete']);

$router->get('/admin/products/create', [AdminProductController::class, 'create']);
$router->post('/admin/products/create', [AdminProductController::class, 'store']);

$router->get('/admin/products/edit',     [AdminProductController::class, 'edit']);
$router->post('/admin/products/edit',    [AdminProductController::class, 'update']);
$router->post('/admin/products/delete',  [AdminProductController::class, 'delete']);
$router->post('/admin/products/gallery', [AdminProductController::class, 'gallery']);

$router->get('/admin/orders',         [AdminOrderController::class, 'index']);
$router->get('/admin/orders/view',    [AdminOrderController::class, 'show']);
$router->post('/admin/orders/status', [AdminOrderController::class, 'changeStatus']);

$router->get('/admin/messages',         [AdminMessageController::class, 'index']);
$router->post('/admin/messages/delete', [AdminMessageController::class, 'delete']);

$router->get('/cart',         [CartController::class, 'show']);
$router->post('/cart/add',    [CartController::class, 'add']);
$router->post('/cart/update', [CartController::class, 'update']);
$router->post('/cart/remove', [CartController::class, 'remove']);

$router->get('/checkout',  [OrderController::class, 'showCheckout']);
$router->post('/checkout', [OrderController::class, 'checkout']);
$router->get('/orders',    [OrderController::class, 'index']);
$router->get('/order',     [OrderController::class, 'show']);

$router->get('/product/fragment', [PageController::class, 'productFragment']);
$router->get('/product/json',     [PageController::class, 'productJson']);

$router->dispatch(
    $_SERVER['REQUEST_METHOD'],
    $_SERVER['REQUEST_URI'],
    $base
);