<?php
require_once 'config/database.php';

echo "<h2>URL Helper Test</h2>";
echo "<p><strong>Base URL:</strong> " . getBaseUrl() . "</p>";
echo "<p><strong>Home URL:</strong> " . url() . "</p>";
echo "<p><strong>Login URL:</strong> " . url('login') . "</p>";
echo "<p><strong>Products URL:</strong> " . url('products') . "</p>";

echo "<h3>Test Links:</h3>";
echo "<a href='" . url() . "'>Home</a> | ";
echo "<a href='" . url('login') . "'>Login</a> | ";
echo "<a href='" . url('products') . "'>Products</a>";
?>