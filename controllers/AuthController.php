<?php
require_once 'core/Controller.php';
require_once 'models/User.php';

class AuthController extends Controller {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function login() {
        if ($this->isLoggedIn()) {
            $this->redirect('');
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
                $user = $this->userModel->login($email, $password);
                if ($user) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['name'];
                    $_SESSION['user_email'] = $user['email'];
                    $this->redirect('');
                } else {
                    $error = 'Invalid email or password';
                }
            }
        }

        $data = [
            'title' => 'Login - E-Commerce Store',
            'error' => $error ?? '',
            'csrf_token' => generateCSRFToken()
        ];
        
        $this->view('customer/auth/login', $data);
    }

    public function register() {
        if ($this->isLoggedIn()) {
            $this->redirect('');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCSRF();
            
            $name = sanitizeInput($_POST['name']);
            $email = sanitizeInput($_POST['email']);
            $password = $_POST['password'];
            $confirmPassword = $_POST['confirm_password'];
            $phone = sanitizeInput($_POST['phone']);
            $address = sanitizeInput($_POST['address']);
            
            if (empty($name) || empty($email) || empty($password) || empty($confirmPassword)) {
                $error = 'Please fill in all required fields';
            } elseif (!validateEmail($email)) {
                $error = 'Please enter a valid email';
            } elseif (strlen($password) < 6) {
                $error = 'Password must be at least 6 characters';
            } elseif ($password !== $confirmPassword) {
                $error = 'Passwords do not match';
            } elseif ($this->userModel->findByEmail($email)) {
                $error = 'Email already exists';
            } else {
                $userData = [
                    'name' => $name,
                    'email' => $email,
                    'password' => $password,
                    'phone' => $phone,
                    'address' => $address
                ];
                
                if ($this->userModel->register($userData)) {
                    $success = 'Registration successful! Please login.';
                } else {
                    $error = 'Registration failed. Please try again.';
                }
            }
        }

        $data = [
            'title' => 'Register - E-Commerce Store',
            'error' => $error ?? '',
            'success' => $success ?? '',
            'csrf_token' => generateCSRFToken()
        ];
        
        $this->view('customer/auth/register', $data);
    }

    public function logout() {
        session_destroy();
        $this->redirect('');
    }
}
?>