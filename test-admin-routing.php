<?php
session_start();
require_once 'config/database.php';

echo "<h1>Admin Routing Test</h1>";

// Test admin routes
$admin_routes = [
    'admin' => 'AdminController@dashboard',
    'admin/products' => 'AdminProductController@index',
    'admin/categories' => 'AdminCategoryController@index',
    'admin/orders' => 'AdminOrderController@index',
    'admin/users' => 'AdminUserController@index',
    'admin/inventory' => 'AdminInventoryController@index'
];

echo "<h2>Admin Route URLs:</h2>";
foreach ($admin_routes as $route => $controller) {
    echo "<strong>$route:</strong> " . url($route) . "<br>";
}

echo "<h2>Test Links:</h2>";
foreach ($admin_routes as $route => $controller) {
    echo "<a href='" . url($route) . "' target='_blank'>" . ucfirst(str_replace('admin/', '', $route)) . "</a> | ";
}

echo "<br><br><h2>Debug Links:</h2>";
foreach ($admin_routes as $route => $controller) {
    echo "<a href='index.php?url=$route&routing_debug=1' target='_blank'>" . ucfirst(str_replace('admin/', '', $route)) . " (Debug)</a> | ";
}

echo "<br><br><h2>Controller File Check:</h2>";
$admin_controllers = [
    'AdminController.php',
    'AdminProductController.php', 
    'AdminCategoryController.php',
    'AdminOrderController.php',
    'AdminUserController.php',
    'AdminInventoryController.php'
];

foreach ($admin_controllers as $controller) {
    $path = "controllers/$controller";
    echo (file_exists($path) ? "✓" : "✗") . " $controller<br>";
}

echo "<h2>Admin Session Check:</h2>";
if (isset($_SESSION['admin_id'])) {
    echo "✓ Admin logged in: " . $_SESSION['admin_name'] . " (ID: " . $_SESSION['admin_id'] . ")<br>";
} else {
    echo "✗ Admin not logged in<br>";
    echo "<a href='" . url('admin/login') . "'>Login as Admin</a><br>";
}
?>