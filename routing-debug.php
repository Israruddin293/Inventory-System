<?php
session_start();
require_once 'config/database.php';

echo "<h1>Comprehensive Routing Debug</h1>";

// Test URL helper functions
echo "<h2>1. URL Helper Functions</h2>";
echo "<strong>Base URL:</strong> " . getBaseUrl() . "<br>";
echo "<strong>Current REQUEST_URI:</strong> " . $_SERVER['REQUEST_URI'] . "<br>";
echo "<strong>SCRIPT_NAME:</strong> " . $_SERVER['SCRIPT_NAME'] . "<br>";
echo "<strong>HTTP_HOST:</strong> " . $_SERVER['HTTP_HOST'] . "<br>";

// Test URL processing
echo "<h2>2. URL Processing Test</h2>";
$url = $_SERVER['REQUEST_URI'];
$url = parse_url($url, PHP_URL_PATH);
echo "<strong>Parsed URL Path:</strong> " . $url . "<br>";

$scriptName = $_SERVER['SCRIPT_NAME'];
$scriptDir = dirname($scriptName);
echo "<strong>Script Directory:</strong> " . $scriptDir . "<br>";

if ($scriptDir !== '/' && strpos($url, $scriptDir) === 0) {
    $url = substr($url, strlen($scriptDir));
}
$url = trim($url, '/');
echo "<strong>Final processed URL:</strong> '" . $url . "'<br>";

// Test GET parameter
if (isset($_GET['url'])) {
    echo "<strong>GET url parameter:</strong> '" . $_GET['url'] . "'<br>";
} else {
    echo "<strong>GET url parameter:</strong> NOT SET<br>";
}

// Test file existence
echo "<h2>3. File Existence Check</h2>";
$files_to_check = [
    'controllers/HomeController.php',
    'controllers/AuthController.php',
    'controllers/ProductController.php',
    'controllers/CartController.php',
    'views/customer/home.php',
    'views/customer/auth/login.php'
];

foreach ($files_to_check as $file) {
    if (file_exists($file)) {
        echo "✓ $file exists<br>";
    } else {
        echo "✗ $file MISSING<br>";
    }
}

// Test router manually
echo "<h2>4. Manual Router Test</h2>";
require_once 'core/Router.php';

$router = new Router();
$router->add('', 'HomeController@index');
$router->add('login', 'AuthController@login');
$router->add('products', 'ProductController@index');
$router->add('cart', 'CartController@index');

echo "<strong>Testing route matching:</strong><br>";
$test_urls = ['', 'login', 'products', 'cart', 'nonexistent'];

foreach ($test_urls as $test_url) {
    $pattern = '#^' . preg_replace('/\{([^}]+)\}/', '([^/]+)', $test_url) . '$#';
    if (preg_match($pattern, $test_url)) {
        echo "✓ URL '$test_url' matches pattern<br>";
    } else {
        echo "✗ URL '$test_url' does not match<br>";
    }
}

// Test .htaccess
echo "<h2>5. .htaccess Test</h2>";
if (file_exists('.htaccess')) {
    echo "✓ .htaccess file exists<br>";
    echo "<strong>Content:</strong><br>";
    echo "<pre>" . htmlspecialchars(file_get_contents('.htaccess')) . "</pre>";
} else {
    echo "✗ .htaccess file missing<br>";
}

// Test mod_rewrite
echo "<h2>6. Server Configuration</h2>";
if (function_exists('apache_get_modules')) {
    $modules = apache_get_modules();
    if (in_array('mod_rewrite', $modules)) {
        echo "✓ mod_rewrite is enabled<br>";
    } else {
        echo "✗ mod_rewrite is NOT enabled<br>";
    }
} else {
    echo "? Cannot check mod_rewrite status<br>";
}

echo "<h2>7. Test Links</h2>";
echo "<a href='" . url() . "'>Home</a> | ";
echo "<a href='" . url('login') . "'>Login</a> | ";
echo "<a href='" . url('products') . "'>Products</a> | ";
echo "<a href='" . url('cart') . "'>Cart</a><br><br>";

echo "<strong>Direct index.php links:</strong><br>";
echo "<a href='index.php'>Home (direct)</a> | ";
echo "<a href='index.php?url=login'>Login (direct)</a> | ";
echo "<a href='index.php?url=products'>Products (direct)</a> | ";
echo "<a href='index.php?url=cart'>Cart (direct)</a>";
?>