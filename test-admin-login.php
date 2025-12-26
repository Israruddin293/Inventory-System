<?php
session_start();
require_once 'config/database.php';
require_once 'models/Admin.php';

echo "<h1>Admin Login Test</h1>";

// Test database connection and admin table
try {
    $database = new Database();
    $conn = $database->getConnection();
    echo "✓ Database connection successful<br>";
    
    // Check if admin table exists and has data
    $stmt = $conn->query("SELECT COUNT(*) as count FROM admins");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "✓ Admin table exists with {$result['count']} admin(s)<br>";
    
    // Get admin details
    $stmt = $conn->query("SELECT id, name, email, role FROM admins LIMIT 1");
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($admin) {
        echo "<h3>Default Admin Account:</h3>";
        echo "<strong>ID:</strong> {$admin['id']}<br>";
        echo "<strong>Name:</strong> {$admin['name']}<br>";
        echo "<strong>Email:</strong> {$admin['email']}<br>";
        echo "<strong>Role:</strong> {$admin['role']}<br>";
    }
    
    // Test admin model login
    echo "<h3>Testing Admin Login:</h3>";
    $adminModel = new Admin();
    $loginResult = $adminModel->login('admin@ecommerce.com', 'password');
    
    if ($loginResult) {
        echo "✓ Admin login test successful<br>";
        echo "<strong>Login Result:</strong> " . print_r($loginResult, true) . "<br>";
    } else {
        echo "✗ Admin login test failed<br>";
    }
    
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "<br>";
}

echo "<h3>Admin Panel Links:</h3>";
echo "<a href='" . url('admin/login') . "'>Admin Login Page</a><br>";
echo "<a href='" . url('admin') . "'>Admin Dashboard</a> (requires login)<br>";

echo "<h3>Credentials:</h3>";
echo "<strong>Email:</strong> admin@ecommerce.com<br>";
echo "<strong>Password:</strong> password<br>";
?>