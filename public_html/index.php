<?php
require __DIR__ . '/../config/app.php';
spl_autoload_register(function (string $class) {
    foreach (['core', 'models', 'controllers'] as $directory) {
        $file = __DIR__ . "/../app/$directory/$class.php";
        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});
ErrorHandler::init();
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../app/helpers/functions.php';

$router = new Router();
$router->add('GET', '/', 'Product', 'index');
$router->add('GET', '/products/list', 'Product', 'index');
foreach (['GET', 'POST'] as $method) {
    $router->add($method, '/products/create', 'Product', 'form');
    $router->add($method, '/products/edit/([1-9][0-9]*)', 'Product', 'form');
}
if (is_file(__DIR__ . '/../app/api.php')) {
    require __DIR__ . '/../app/api.php';
}
if (!str_starts_with($_SERVER['REQUEST_URI'], '/api/')) {
    session_start(['cookie_httponly'=>true, 'cookie_samesite'=>'Lax']);
}
$router->dispatch($_SERVER['REQUEST_URI']);
