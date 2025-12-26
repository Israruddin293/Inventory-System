<?php
require_once 'core/Controller.php';
require_once 'models/Admin.php';
require_once 'models/Order.php';
require_once 'models/Product.php';

class AdminController extends Controller {
    private $adminModel;
    private $orderModel;
    private $productModel;

    public function __construct() {
        $this->adminModel = new Admin();
        $this->orderModel = new Order();
        $this->productModel = new Product();
    }

    public function dashboard() {
        $this->requireAdmin();
        
        // Get dashboard statistics
        $stats = $this->orderModel->getDashboardStats();
        $lowStockProducts = $this->productModel->getLowStockProducts();
        
        $data = [
            'title' => 'Admin Dashboard',
            'stats' => $stats,
            'lowStockProducts' => $lowStockProducts,
            'csrf_token' => generateCSRFToken()
        ];
        
        $this->view('admin/dashboard', $data);
    }

    public function login() {
        if ($this->isAdmin()) {
            $this->redirect('admin');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCSRF();
            
            $email = sanitizeInput($_POST['email']);
            $password = $_POST['password'];
            
            if (empty($email) || empty($password)) {
                $error = 'Please fill in all fields';
            } elseif (!validateEmail($email)) {
                $error = 'Please enter a valid email';
            } else {
                $admin = $this->adminModel->login($email, $password);
                if ($admin) {
                    $_SESSION['admin_id'] = $admin['id'];
                    $_SESSION['admin_name'] = $admin['name'];
                    $_SESSION['admin_email'] = $admin['email'];
                    $_SESSION['admin_role'] = $admin['role'];
                    $this->redirect('admin');
                } else {
                    $error = 'Invalid email or password';
                }
            }
        }

        $data = [
            'title' => 'Admin Login',
            'error' => $error ?? '',
            'csrf_token' => generateCSRFToken()
        ];
        
        $this->view('admin/auth/login', $data);
    }

    public function logout() {
        unset($_SESSION['admin_id']);
        unset($_SESSION['admin_name']);
        unset($_SESSION['admin_email']);
        unset($_SESSION['admin_role']);
        $this->redirect('admin/login');
    }
}
?>