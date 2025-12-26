<?php
session_start();
require_once 'config/database.php';
require_once 'core/Router.php';
require_once 'core/Controller.php';
require_once 'core/Model.php';

echo "<h1>Specific Route Testing</h1>";

// Test individual routes
$test_routes = [
    '' => 'HomeController@index',
    'login' => 'AuthController@login',
    'products' => 'ProductController@index',
    'cart' => 'CartController@index'
];

foreach ($test_routes as $route => $controller) {
    echo "<h3>Testing route: '{$route}' -> {$controller}</h3>";
    
    list($controllerName, $method) = explode('@', $controller);
    $controllerFile = 'controllers/' . $controllerName . '.php';
    
    if (file_exists($controllerFile)) {
        echo "✓ Controller file exists: {$controllerFile}<br>";
        
        require_once $controllerFile;
        
        if (class_exists($controllerName)) {
            echo "✓ Controller class exists: {$controllerName}<br>";
            
            $instance = new $controllerName();
            
            if (method_exists($instance, $method)) {
                echo "✓ Method exists: {$method}<br>";
                echo "<a href='" . url($route) . "' target='_blank'>Test Link: " . url($route) . "</a><br>";
            } else {
                echo "✗ Method missing: {$method}<br>";
            }
        } else {
            echo "✗ Controller class missing: {$controllerName}<br>";
        }
    } else {
        echo "✗ Controller file missing: {$controllerFile}<br>";
    }
    
    echo "<hr>";
}

echo "<h3>Direct Test Links</h3>";
echo "<a href='index.php?routing_debug=1'>Home with Debug</a><br>";
echo "<a href='index.php?url=login&routing_debug=1'>Login with Debug</a><br>";
echo "<a href='index.php?url=products&routing_debug=1'>Products with Debug</a><br>";
echo "<a href='index.php?url=cart&routing_debug=1'>Cart with Debug</a><br>";
?>