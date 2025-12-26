<?php
require_once 'core/Controller.php';
require_once 'models/User.php';

class AdminUserController extends Controller {
    private $userModel;

    public function __construct() {
        $this->requireAdmin();
        $this->userModel = new User();
    }

    public function index() {
        $users = $this->userModel->findAll();
        
        $data = [
            'title' => 'Users Management',
            'pageTitle' => 'Users',
            'users' => $users,
            'breadcrumb' => [['title' => 'Users']],
            'csrf_token' => generateCSRFToken()
        ];
        
        $this->view('admin/users/index', $data);
    }

    public function updateStatus() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCSRF();
            
            $userId = (int)$_POST['user_id'];
            $status = sanitizeInput($_POST['status']);
            
            if (in_array($status, ['active', 'blocked'])) {
                if ($this->userModel->updateStatus($userId, $status)) {
                    $this->json(['success' => true, 'message' => 'User status updated successfully']);
                } else {
                    $this->json(['success' => false, 'message' => 'Failed to update user status']);
                }
            } else {
                $this->json(['success' => false, 'message' => 'Invalid status']);
            }
        }
    }
}
?>