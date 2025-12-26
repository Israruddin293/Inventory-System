<?php
session_start();

// Simple routing without .htaccess
$page = $_GET['page'] ?? 'home';

switch ($page) {
    case 'home':
        require_once 'config/database.php';
        require_once 'core/Controller.php';
        require_once 'core/Model.php';
        require_once 'models/Product.php';
        require_once 'models/Category.php';
        require_once 'controllers/HomeController.php';
        
        $controller = new HomeController();
        $controller->index();
        break;
        
    case 'admin':
        echo "<h1>Admin Login</h1>";
        echo "<form method='POST'>";
        echo "<input type='email' name='email' placeholder='Email' required><br><br>";
        echo "<input type='password' name='password' placeholder='Password' required><br><br>";
        echo "<button type='submit'>Login</button>";
        echo "</form>";
        echo "<p>Default: admin@ecommerce.com / password</p>";
        break;
        
    default:
        echo "<h1>Welcome to E-Commerce Store</h1>";
        echo "<p><a href='?page=home'>Home</a> | <a href='?page=admin'>Admin</a></p>";
        echo "<p>This is a fallback page. The main system uses clean URLs.</p>";
}
?>