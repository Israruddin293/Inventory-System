<?php
class Router {
    private $routes = [];

    public function add($route, $controller) {
        $this->routes[$route] = $controller;
    }

    public function dispatch() {
        $url = $this->getUrl();
        
        // Debug output (remove in production)
        if (isset($_GET['debug']) || isset($_GET['routing_debug'])) {
            $this->showDebugInfo($url);
        }
        
        // Try to match routes
        foreach ($this->routes as $route => $controller) {
            $pattern = $this->convertRouteToRegex($route);
            if (preg_match($pattern, $url, $matches)) {
                $this->callController($controller, array_slice($matches, 1));
                return;
            }
        }
        
        // 404 Not Found
        $this->handle404($url);
    }

    private function getUrl() {
        // First check if URL is passed as parameter (from .htaccess)
        if (isset($_GET['url'])) {
            $url = trim($_GET['url'], '/');
            return $url;
        }
        
        // Fallback to REQUEST_URI processing
        $url = $_SERVER['REQUEST_URI'];
        $url = parse_url($url, PHP_URL_PATH);
        
        // Remove script name from URL if present (for subfolder installations)
        $scriptName = $_SERVER['SCRIPT_NAME'];
        $scriptDir = dirname($scriptName);
        
        if ($scriptDir !== '/' && strpos($url, $scriptDir) === 0) {
            $url = substr($url, strlen($scriptDir));
        }
        
        $url = trim($url, '/');
        return $url;
    }

    private function convertRouteToRegex($route) {
        // Handle empty route (home page)
        if ($route === '') {
            return '#^$#';
        }
        
        // Convert route parameters to regex
        $route = preg_replace('/\{([^}]+)\}/', '([^/]+)', $route);
        return '#^' . $route . '$#';
    }

    private function callController($controller, $params = []) {
        try {
            list($controllerName, $method) = explode('@', $controller);
            
            $controllerFile = 'controllers/' . $controllerName . '.php';
            
            if (!file_exists($controllerFile)) {
                throw new Exception("Controller file not found: {$controllerFile}");
            }
            
            require_once $controllerFile;
            
            if (!class_exists($controllerName)) {
                throw new Exception("Controller class not found: {$controllerName}");
            }
            
            $controllerInstance = new $controllerName();
            
            if (!method_exists($controllerInstance, $method)) {
                throw new Exception("Method not found: {$controllerName}::{$method}");
            }
            
            call_user_func_array([$controllerInstance, $method], $params);
            
        } catch (Exception $e) {
            error_log("Router Error: " . $e->getMessage());
            $this->handle404($_SERVER['REQUEST_URI'], $e->getMessage());
        }
    }

    private function handle404($url, $error = null) {
        http_response_code(404);
        
        if (file_exists('views/errors/404.php')) {
            include 'views/errors/404.php';
        } else {
            echo "<h1>404 - Page Not Found</h1>";
            echo "<p>The requested page could not be found.</p>";
            echo "<p>URL: " . htmlspecialchars($url) . "</p>";
            if ($error && isset($_GET['debug'])) {
                echo "<p>Error: " . htmlspecialchars($error) . "</p>";
            }
        }
    }

    private function showDebugInfo($url) {
        echo "<div style='background: #f0f0f0; padding: 10px; margin: 10px 0; border: 1px solid #ccc;'>";
        echo "<h3>Router Debug Information</h3>";
        echo "<strong>Processed URL:</strong> '" . htmlspecialchars($url) . "'<br>";
        echo "<strong>REQUEST_URI:</strong> " . htmlspecialchars($_SERVER['REQUEST_URI']) . "<br>";
        echo "<strong>GET url param:</strong> " . (isset($_GET['url']) ? htmlspecialchars($_GET['url']) : 'NOT SET') . "<br>";
        echo "<strong>Available routes:</strong><br>";
        foreach ($this->routes as $route => $controller) {
            $pattern = $this->convertRouteToRegex($route);
            $matches = preg_match($pattern, $url) ? '✓' : '✗';
            echo "&nbsp;&nbsp;{$matches} '{$route}' -> {$controller} (pattern: {$pattern})<br>";
        }
        echo "</div>";
    }
}
?>