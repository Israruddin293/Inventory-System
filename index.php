<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

// Check if files exist before including
$required_files = [
    'config/database.php',
    'core/Router.php',
    'core/Controller.php',
    'core/Model.php'
];

foreach ($required_files as $file) {
    if (!file_exists($file)) {
        die("Required file missing: {$file}");
    }
}

require_once 'config/database.php';
require_once 'core/Router.php';
require_once 'core/Controller.php';
require_once 'core/Model.php';

// Test database connection
try {
    $database = new Database();
    $conn = $database->getConnection();
} catch (Exception $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Initialize router
$router = new Router();

// Customer routes
$router->add('', 'HomeController@index');
$router->add('home', 'HomeController@index');
$router->add('products', 'ProductController@index');
$router->add('product/{id}', 'ProductController@show');
$router->add('category/{id}', 'ProductController@category');
$router->add('cart', 'CartController@index');
$router->add('cart/add', 'CartController@add');
$router->add('cart/update', 'CartController@update');
$router->add('cart/remove', 'CartController@remove');
$router->add('checkout', 'CheckoutController@index');
$router->add('checkout/process', 'CheckoutController@process');
$router->add('login', 'AuthController@login');
$router->add('register', 'AuthController@register');
$router->add('logout', 'AuthController@logout');
$router->add('orders', 'OrderController@index');
$router->add('order/{id}', 'OrderController@show');

// Admin routes
$router->add('admin', 'AdminController@dashboard');
$router->add('admin/login', 'AdminController@login');
$router->add('admin/logout', 'AdminController@logout');
$router->add('admin/products', 'AdminProductController@index');
$router->add('admin/products/create', 'AdminProductController@create');
$router->add('admin/products/edit/{id}', 'AdminProductController@edit');
$router->add('admin/products/delete/{id}', 'AdminProductController@delete');
$router->add('admin/categories', 'AdminCategoryController@index');
$router->add('admin/categories/create', 'AdminCategoryController@create');
$router->add('admin/categories/edit/{id}', 'AdminCategoryController@edit');
$router->add('admin/categories/delete/{id}', 'AdminCategoryController@delete');
$router->add('admin/orders', 'AdminOrderController@index');
$router->add('admin/orders/{id}', 'AdminOrderController@show');
$router->add('admin/orders/update-status', 'AdminOrderController@updateStatus');
$router->add('admin/orders/update-payment-status', 'AdminOrderController@updatePaymentStatus');
$router->add('admin/users', 'AdminUserController@index');
$router->add('admin/users/update-status', 'AdminUserController@updateStatus');
$router->add('admin/inventory', 'AdminInventoryController@index');
$router->add('admin/inventory/update-stock', 'AdminInventoryController@updateStock');

// Dispatch the request
$router->dispatch();
?>