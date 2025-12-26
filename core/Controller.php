<?php
class Controller {
    protected function view($view, $data = []) {
        extract($data);
        include "views/{$view}.php";
    }

    protected function redirect($url) {
        $baseUrl = getBaseUrl();
        $url = ltrim($url, '/');
        $fullUrl = $baseUrl . ($url ? '/' . $url : '');
        header("Location: {$fullUrl}");
        exit();
    }

    protected function json($data) {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit();
    }

    protected function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    protected function isAdmin() {
        return isset($_SESSION['admin_id']);
    }

    protected function requireAuth() {
        if (!$this->isLoggedIn()) {
            $this->redirect('login');
        }
    }

    protected function requireAdmin() {
        if (!$this->isAdmin()) {
            $this->redirect('admin/login');
        }
    }

    protected function validateCSRF() {
        if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
            die('CSRF token validation failed');
        }
    }
}
?>