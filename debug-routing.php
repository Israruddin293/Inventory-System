<?php
// Debug routing script
echo "<h2>Routing Debug Information</h2>";
echo "<strong>REQUEST_URI:</strong> " . $_SERVER['REQUEST_URI'] . "<br>";
echo "<strong>SCRIPT_NAME:</strong> " . $_SERVER['SCRIPT_NAME'] . "<br>";
echo "<strong>PHP_SELF:</strong> " . $_SERVER['PHP_SELF'] . "<br>";

$url = $_SERVER['REQUEST_URI'];
$url = parse_url($url, PHP_URL_PATH);

echo "<strong>Parsed URL Path:</strong> " . $url . "<br>";

// Remove script name from URL if present (for subfolder installations)
$scriptName = $_SERVER['SCRIPT_NAME'];
$scriptDir = dirname($scriptName);

echo "<strong>Script Directory:</strong> " . $scriptDir . "<br>";

if ($scriptDir !== '/' && strpos($url, $scriptDir) === 0) {
    $url = substr($url, strlen($scriptDir));
    echo "<strong>URL after removing script dir:</strong> " . $url . "<br>";
}

$url = trim($url, '/');
echo "<strong>Final processed URL:</strong> '" . $url . "'<br>";

echo "<h3>Available Routes:</h3>";
$routes = [
    '' => 'HomeController@index',
    'home' => 'HomeController@index',
    'login' => 'AuthController@login',
    'register' => 'AuthController@register',
    'products' => 'ProductController@index'
];

foreach ($routes as $route => $controller) {
    echo "Route: '$route' -> $controller<br>";
}
?>