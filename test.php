<?php
echo "<h1>PHP Test Page</h1>";
echo "<p>If you can see this, PHP is working!</p>";

// Test database connection
try {
    require_once 'config/database.php';
    $database = new Database();
    $conn = $database->getConnection();
    echo "<p style='color: green;'>✅ Database connection successful!</p>";
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Database connection failed: " . $e->getMessage() . "</p>";
}

// Test file structure
echo "<h2>File Structure Check:</h2>";
$files = [
    'index.php',
    'core/Router.php',
    'core/Controller.php',
    'core/Model.php',
    'config/database.php',
    'controllers/HomeController.php',
    'views/customer/home.php',
    'views/layouts/customer.php'
];

foreach ($files as $file) {
    if (file_exists($file)) {
        echo "<p style='color: green;'>✅ {$file} exists</p>";
    } else {
        echo "<p style='color: red;'>❌ {$file} missing</p>";
    }
}

// Test mod_rewrite
echo "<h2>URL Rewrite Test:</h2>";
if (isset($_SERVER['REQUEST_URI'])) {
    echo "<p>Current URL: " . $_SERVER['REQUEST_URI'] . "</p>";
}

if (file_exists('.htaccess')) {
    echo "<p style='color: green;'>✅ .htaccess file exists</p>";
} else {
    echo "<p style='color: red;'>❌ .htaccess file missing</p>";
}

// Test if mod_rewrite is working
if (function_exists('apache_get_modules')) {
    $modules = apache_get_modules();
    if (in_array('mod_rewrite', $modules)) {
        echo "<p style='color: green;'>✅ mod_rewrite is enabled</p>";
    } else {
        echo "<p style='color: red;'>❌ mod_rewrite is not enabled</p>";
    }
} else {
    echo "<p style='color: orange;'>⚠️ Cannot check mod_rewrite status</p>";
}

phpinfo();
?>