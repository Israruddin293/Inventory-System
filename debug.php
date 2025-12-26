<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Debug Information</h1>";

session_start();

echo "<h2>1. Session Test</h2>";
echo "Session ID: " . session_id() . "<br>";

echo "<h2>2. File Includes Test</h2>";
try {
    require_once 'config/database.php';
    echo "✅ config/database.php loaded<br>";
} catch (Exception $e) {
    echo "❌ config/database.php failed: " . $e->getMessage() . "<br>";
}

try {
    require_once 'core/Router.php';
    echo "✅ core/Router.php loaded<br>";
} catch (Exception $e) {
    echo "❌ core/Router.php failed: " . $e->getMessage() . "<br>";
}

try {
    require_once 'core/Controller.php';
    echo "✅ core/Controller.php loaded<br>";
} catch (Exception $e) {
    echo "❌ core/Controller.php failed: " . $e->getMessage() . "<br>";
}

try {
    require_once 'core/Model.php';
    echo "✅ core/Model.php loaded<br>";
} catch (Exception $e) {
    echo "❌ core/Model.php failed: " . $e->getMessage() . "<br>";
}

echo "<h2>3. Router Test</h2>";
try {
    $router = new Router();
    echo "✅ Router instance created<br>";
    
    // Add a simple route
    $router->add('', 'HomeController@index');
    $router->add('debug-test', 'HomeController@index');
    echo "✅ Routes added<br>";
    
    // Test URL parsing
    $url = $_SERVER['REQUEST_URI'] ?? '/';
    echo "Current URL: " . $url . "<br>";
    
    $parsedUrl = parse_url($url, PHP_URL_PATH);
    echo "Parsed URL path: " . $parsedUrl . "<br>";
    
    $cleanUrl = trim($parsedUrl, '/');
    echo "Clean URL: '" . $cleanUrl . "'<br>";
    
} catch (Exception $e) {
    echo "❌ Router test failed: " . $e->getMessage() . "<br>";
}

echo "<h2>4. Controller Test</h2>";
try {
    if (file_exists('controllers/HomeController.php')) {
        require_once 'controllers/HomeController.php';
        echo "✅ HomeController.php exists and loaded<br>";
        
        // Try to create instance
        $controller = new HomeController();
        echo "✅ HomeController instance created<br>";
    } else {
        echo "❌ controllers/HomeController.php not found<br>";
    }
} catch (Exception $e) {
    echo "❌ Controller test failed: " . $e->getMessage() . "<br>";
}

echo "<h2>5. Database Test</h2>";
try {
    $database = new Database();
    $conn = $database->getConnection();
    if ($conn) {
        echo "✅ Database connection successful<br>";
    } else {
        echo "❌ Database connection failed<br>";
    }
} catch (Exception $e) {
    echo "❌ Database test failed: " . $e->getMessage() . "<br>";
}

echo "<h2>6. Manual Route Dispatch</h2>";
echo "<p><a href='debug.php?test=home'>Test Home Route</a></p>";

if (isset($_GET['test']) && $_GET['test'] === 'home') {
    echo "<h3>Testing Home Controller:</h3>";
    try {
        require_once 'models/Product.php';
        require_once 'models/Category.php';
        
        $controller = new HomeController();
        echo "Calling index method...<br>";
        $controller->index();
    } catch (Exception $e) {
        echo "❌ Home controller test failed: " . $e->getMessage() . "<br>";
    }
}

echo "<h2>7. Server Information</h2>";
echo "PHP Version: " . PHP_VERSION . "<br>";
echo "Server Software: " . ($_SERVER['SERVER_SOFTWARE'] ?? 'Unknown') . "<br>";
echo "Document Root: " . ($_SERVER['DOCUMENT_ROOT'] ?? 'Unknown') . "<br>";
echo "Script Name: " . ($_SERVER['SCRIPT_NAME'] ?? 'Unknown') . "<br>";
echo "Request URI: " . ($_SERVER['REQUEST_URI'] ?? 'Unknown') . "<br>";
?>

<style>
body { font-family: Arial, sans-serif; margin: 20px; }
h1, h2, h3 { color: #333; }
</style>