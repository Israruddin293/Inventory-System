<?php
echo "<h1>Route Testing</h1>";

// Test URL parsing
$url = $_SERVER['REQUEST_URI'];
$parsedUrl = parse_url($url, PHP_URL_PATH);

echo "<p><strong>Original URL:</strong> " . $url . "</p>";
echo "<p><strong>Parsed Path:</strong> " . $parsedUrl . "</p>";

// Test script name detection
$scriptName = $_SERVER['SCRIPT_NAME'];
$scriptDir = dirname($scriptName);

echo "<p><strong>Script Name:</strong> " . $scriptName . "</p>";
echo "<p><strong>Script Directory:</strong> " . $scriptDir . "</p>";

// Test URL cleaning
if ($scriptDir !== '/' && strpos($parsedUrl, $scriptDir) === 0) {
    $cleanUrl = substr($parsedUrl, strlen($scriptDir));
} else {
    $cleanUrl = $parsedUrl;
}

$cleanUrl = trim($cleanUrl, '/');

echo "<p><strong>Clean URL:</strong> '" . $cleanUrl . "'</p>";

// Test links
echo "<h2>Test Links:</h2>";
$baseUrl = dirname($_SERVER['SCRIPT_NAME']);
if ($baseUrl === '/') $baseUrl = '';

echo "<ul>";
echo "<li><a href='{$baseUrl}/'>Home</a></li>";
echo "<li><a href='{$baseUrl}/products'>Products</a></li>";
echo "<li><a href='{$baseUrl}/admin'>Admin</a></li>";
echo "<li><a href='{$baseUrl}/login'>Login</a></li>";
echo "</ul>";

echo "<h2>Direct Test:</h2>";
echo "<p>Try accessing your site at:</p>";
echo "<ul>";
echo "<li><strong>Home:</strong> " . $_SERVER['HTTP_HOST'] . $baseUrl . "/</li>";
echo "<li><strong>Admin:</strong> " . $_SERVER['HTTP_HOST'] . $baseUrl . "/admin</li>";
echo "</ul>";
?>