<?php
session_start();
require_once 'config/database.php';
require_once 'core/Router.php';
require_once 'core/Controller.php';
require_once 'core/Model.php';

echo "<h1>Category and Cart Route Testing</h1>";

// Test category route specifically
echo "<h2>Testing Category Route: category/2</h2>";

$router = new Router();
$router->add('category/{id}', 'ProductController@category');

// Simulate the URL
$test_url = 'category/2';
$pattern = '#^' . preg_replace('/\{([^}]+)\}/', '([^/]+)', 'category/{id}') . '$#';

echo "<strong>Test URL:</strong> $test_url<br>";
echo "<strong>Pattern:</strong> $pattern<br>";

if (preg_match($pattern, $test_url, $matches)) {
    echo "<strong>✓ Route matches!</strong><br>";
    echo "<strong>Matches:</strong> " . print_r($matches, true) . "<br>";
    
    // Test if controller exists
    if (file_exists('controllers/ProductController.php')) {
        echo "✓ ProductController.php exists<br>";
        
        require_once 'controllers/ProductController.php';
        
        if (class_exists('ProductController')) {
            echo "✓ ProductController class exists<br>";
            
            $controller = new ProductController();
            if (method_exists($controller, 'category')) {
                echo "✓ category method exists<br>";
            } else {
                echo "✗ category method missing<br>";
            }
        } else {
            echo "✗ ProductController class missing<br>";
        }
    } else {
        echo "✗ ProductController.php missing<br>";
    }
} else {
    echo "✗ Route does not match<br>";
}

// Test cart routes
echo "<h2>Testing Cart Routes</h2>";
$cart_routes = [
    'cart' => 'CartController@index',
    'cart/add' => 'CartController@add',
    'cart/update' => 'CartController@update',
    'cart/remove' => 'CartController@remove'
];

foreach ($cart_routes as $route => $controller) {
    $pattern = '#^' . preg_replace('/\{([^}]+)\}/', '([^/]+)', $route) . '$#';
    echo "<strong>Route:</strong> $route -> $controller<br>";
    echo "<strong>Pattern:</strong> $pattern<br>";
    
    if (preg_match($pattern, $route)) {
        echo "✓ Route pattern works<br>";
    } else {
        echo "✗ Route pattern broken<br>";
    }
    echo "<br>";
}

// Test direct links
echo "<h2>Direct Test Links</h2>";
echo "<a href='" . url('category/2') . "' target='_blank'>Category 2: " . url('category/2') . "</a><br>";
echo "<a href='" . url('cart') . "' target='_blank'>Cart: " . url('cart') . "</a><br>";

// Test with debug
echo "<h2>Debug Links</h2>";
echo "<a href='index.php?url=category/2&routing_debug=1' target='_blank'>Category 2 with Debug</a><br>";
echo "<a href='index.php?url=cart&routing_debug=1' target='_blank'>Cart with Debug</a><br>";

// Test AJAX endpoint
echo "<h2>AJAX Test</h2>";
echo "<button onclick='testCartAdd()'>Test Add to Cart (Product ID: 1)</button>";
echo "<div id='ajax-result'></div>";

echo "<script>
function testCartAdd() {
    const baseUrl = '" . getBaseUrl() . "';
    const resultDiv = document.getElementById('ajax-result');
    
    fetch(baseUrl + '/cart/add', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'product_id=1&quantity=1&csrf_token=test'
    })
    .then(response => {
        resultDiv.innerHTML = '<strong>Response Status:</strong> ' + response.status + '<br>';
        return response.text();
    })
    .then(data => {
        resultDiv.innerHTML += '<strong>Response:</strong> ' + data;
    })
    .catch(error => {
        resultDiv.innerHTML = '<strong>Error:</strong> ' + error;
    });
}
</script>";
?>