<?php
require_once dirname(__DIR__) . '/config/database.php';

spl_autoload_register(function ($class) {
    if (strpos($class, 'App\\') === 0) {
        $file = dirname(__DIR__) . '/' . str_replace('\\', '/', $class) . '.php';
        if (file_exists($file)) require_once $file;
    }
});

session_start();
use App\Core\Router;
$router = new Router();

// Store Routes
$router->add('GET', '/', 'HomeController@index');
$router->add('GET', '/shop', 'ProductController@index');
$router->add('GET', '/product/{id}', 'ProductController@show');
$router->add('GET', '/cart', 'CartController@index');
$router->add('POST', '/cart/add', 'CartController@add');
$router->add('GET', '/cart/remove', 'CartController@remove');
$router->add('GET', '/cart/update', 'CartController@update');
$router->add('GET', '/checkout', 'CartController@checkout');
$router->add('GET', '/login', 'AuthController@showLogin');
$router->add('POST', '/login', 'AuthController@login');
$router->add('GET', '/register', 'AuthController@showRegister');
$router->add('POST', '/register', 'AuthController@register');
$router->add('GET', '/logout', 'AuthController@logout');
$router->add('GET', '/journal', 'HomeController@journal');
$router->add('GET', '/article', 'HomeController@article');


// User Elite Routes
$router->add('GET', '/profile', 'UserController@profile');
$router->add('POST', '/profile', 'UserController@profile');
$router->add('GET', '/orders', 'UserController@orders');
$router->add('GET', '/order/{id}', 'UserController@orderDetails');

// Admin Elite Routes
$router->add('GET', '/admin', 'AdminController@dashboard');
$router->add('GET', '/admin/products', 'AdminController@products');
$router->add('POST', '/admin/products', 'AdminController@products');
$router->add('GET', '/admin/orders', 'AdminController@orders');
$router->add('POST', '/admin/orders', 'AdminController@orders');
$router->add('GET', '/admin/users', 'AdminController@users');
$router->add('POST', '/admin/users', 'AdminController@users');

$router->add('GET', '/admin/profile', 'AdminController@profile');
$router->add('POST', '/admin/profile', 'AdminController@profile');

if (php_sapi_name() !== 'cli') {
    $router->dispatch($_SERVER['REQUEST_URI'] ?? '/', $_SERVER['REQUEST_METHOD'] ?? 'GET');
}
