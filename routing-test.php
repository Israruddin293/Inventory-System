<?php
session_start();
require_once 'config/database.php';
require_once 'core/Router.php';
require_once 'core/Controller.php';
require_once 'core/Model.php';

// Simple test controller
class TestController extends Controller {
    public function index() {
        echo "<h1>Test Route Works!</h1>";
        echo "<p>If you can see this, routing is working correctly.</p>";
        echo "<a href=''>Go to Home</a> | <a href='login'>Go to Login</a>";
    }
}

$router = new Router();
$router->add('test', 'TestController@index');
$router->add('', 'HomeController@index');
$router->add('login', 'AuthController@login');

$router->dispatch();
?>