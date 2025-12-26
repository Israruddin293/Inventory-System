<?php
session_start();
require_once 'config/database.php';

echo "<h1>Final Routing Test</h1>";

// Test 1: URL Helper Functions
echo "<h2>1. URL Helper Test</h2>";
echo "Base URL: " . getBaseUrl() . "<br>";
echo "Home URL: " . url() . "<br>";
echo "Category 2 URL: " . url('category/2') . "<br>";
echo "Cart Add URL: " . url('cart/add') . "<br>";

// Test 2: Route Pattern Matching
echo "<h2>2. Route Pattern Test</h2>";
$test_routes = [
    'category/2' => 'category/{id}',
    'cart/add' => 'cart/add',
    'product/5' => 'product/{id}'
];

foreach ($test_routes as $url => $route) {
    $pattern = '#^' . preg_replace('/\{([^}]+)\}/', '([^/]+)', $route) . '$#';
    $matches = preg_match($pattern, $url);
    echo "URL: '$url' vs Route: '$route' -> " . ($matches ? "✓ MATCH" : "✗ NO MATCH") . "<br>";
}

// Test 3: File Existence
echo "<h2>3. Required Files Check</h2>";
$files = [
    'controllers/ProductController.php',
    'controllers/CartController.php',
    'views/customer/products/category.php',
    'views/customer/cart/index.php'
];

foreach ($files as $file) {
    echo ($file_exists($file) ? "✓" : "✗") . " $file<br>";
}

// Test 4: JavaScript Base URL
echo "<h2>4. JavaScript Test</h2>";
echo "<script>
document.addEventListener('DOMContentLoaded', function() {
    // Test the base URL detection
    function getBaseUrl() {
        const scripts = document.getElementsByTagName('script');
        for (let script of scripts) {
            if (script.src && script.src.includes('main.js')) {
                const url = new URL(script.src);
                return url.origin + url.pathname.replace('/assets/js/main.js', '');
            }
        }
        const path = window.location.pathname;
        const segments = path.split('/');
        if (segments.length > 1 && segments[1] === 'Inventory') {
            return window.location.origin + '/Inventory';
        }
        return window.location.origin;
    }
    
    const baseUrl = getBaseUrl();
    document.getElementById('js-base-url').innerHTML = 'JavaScript Base URL: ' + baseUrl;
    document.getElementById('cart-add-url').innerHTML = 'Cart Add URL: ' + baseUrl + '/cart/add';
});
</script>";

echo "<div id='js-base-url'>Loading...</div>";
echo "<div id='cart-add-url'>Loading...</div>";

// Test 5: Direct Links
echo "<h2>5. Test Links</h2>";
echo "<a href='" . url('category/2') . "'>Category 2</a> | ";
echo "<a href='" . url('cart') . "'>Cart</a> | ";
echo "<a href='" . url('products') . "'>Products</a><br><br>";

echo "<strong>Debug Links:</strong><br>";
echo "<a href='index.php?url=category/2&routing_debug=1'>Category 2 (Debug)</a> | ";
echo "<a href='index.php?url=cart&routing_debug=1'>Cart (Debug)</a><br>";

// Test 6: AJAX Cart Test
echo "<h2>6. AJAX Cart Test</h2>";
echo "<button onclick='testAjaxCart()'>Test Add to Cart</button>";
echo "<div id='ajax-result'></div>";

echo "<script>
function testAjaxCart() {
    const baseUrl = getBaseUrl();
    const resultDiv = document.getElementById('ajax-result');
    
    resultDiv.innerHTML = 'Testing AJAX call to: ' + baseUrl + '/cart/add<br>';
    
    fetch(baseUrl + '/cart/add', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'product_id=1&quantity=1&csrf_token=test'
    })
    .then(response => {
        resultDiv.innerHTML += 'Response Status: ' + response.status + '<br>';
        return response.text();
    })
    .then(data => {
        resultDiv.innerHTML += 'Response Data: ' + data + '<br>';
    })
    .catch(error => {
        resultDiv.innerHTML += 'Error: ' + error + '<br>';
    });
}

function getBaseUrl() {
    const path = window.location.pathname;
    const segments = path.split('/');
    if (segments.length > 1 && segments[1] === 'Inventory') {
        return window.location.origin + '/Inventory';
    }
    return window.location.origin;
}
</script>";
?>