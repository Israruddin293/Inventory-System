<?php
// Simple routing test
session_start();

require_once 'config/database.php';
require_once 'core/Router.php';
require_once 'core/Controller.php';
require_once 'core/Model.php';

echo "<h2>Testing Router</h2>";

// Create router instance
$router = new Router();

// Add a few test routes
$router->add('', 'HomeController@index');
$router->add('login', 'AuthController@login');
$router->add('test', 'TestController@index');

// Test URL processing
$url = $_SERVER['REQUEST_URI'];
$url = parse_url($url, PHP_URL_PATH);

echo "Original URL: " . $_SERVER['REQUEST_URI'] . "<br>";
echo "Parsed URL: " . $url . "<br>";

// Remove script name from URL if present
$scriptName = $_SERVER['SCRIPT_NAME'];
$scriptDir = dirname($scriptName);

echo "Script Name: " . $scriptName . "<br>";
echo "Script Dir: " . $scriptDir . "<br>";

if ($scriptDir !== '/' && strpos($url, $scriptDir) === 0) {
    $url = substr($url, strlen($scriptDir));
}

$url = trim($url, '/');
echo "Final URL: '" . $url . "'<br>";

// Test if we can find HomeController
if (file_exists('controllers/HomeController.php')) {
    echo "<br>✓ HomeController.php exists<br>";
} else {
    echo "<br>✗ HomeController.php missing<br>";
}

// Test if we can find AuthController
if (file_exists('controllers/AuthController.php')) {
    echo "✓ AuthController.php exists<br>";
} else {
    echo "✗ AuthController.php missing<br>";
}

// Test if customer views exist
if (file_exists('views/customer/home.php')) {
    echo "✓ views/customer/home.php exists<br>";
} else {
    echo "✗ views/customer/home.php missing<br>";
}

if (file_exists('views/customer/auth/login.php')) {
    echo "✓ views/customer/auth/login.php exists<br>";
} else {
    echo "✗ views/customer/auth/login.php missing<br>";
}
?>