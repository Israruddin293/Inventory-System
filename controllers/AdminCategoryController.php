<?php
require_once 'core/Controller.php';
require_once 'models/Category.php';

class AdminCategoryController extends Controller {
    private $categoryModel;

    public function __construct() {
        $this->requireAdmin();
        $this->categoryModel = new Category();
    }

    public function index() {
        $categories = $this->categoryModel->getAllCategoriesWithProductCount();
        
        $data = [
            'title' => 'Categories Management',
            'pageTitle' => 'Categories',
            'categories' => $categories,
            'breadcrumb' => [['title' => 'Categories']],
            'csrf_token' => generateCSRFToken()
        ];
        
        $this->view('admin/categories/index', $data);
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCSRF();
            
            $name = sanitizeInput($_POST['name']);
            $description = sanitizeInput($_POST['description']);
            $status = sanitizeInput($_POST['status']);
            
            if (empty($name)) {
                $error = 'Category name is required';
            } else {
                $categoryData = [
                    'name' => $name,
                    'description' => $description,
                    'status' => $status
                ];
                
                if ($this->categoryModel->create($categoryData)) {
                    $_SESSION['success_message'] = 'Category created successfully';
                    $this->redirect('admin/categories');
                } else {
                    $error = 'Failed to create category';
                }
            }
        }
        
        $data = [
            'title' => 'Add Category',
            'pageTitle' => 'Add Category',
            'error' => $error ?? '',
            'breadcrumb' => [
                ['title' => 'Categories', 'url' => '/admin/categories'],
                ['title' => 'Add Category']
            ],
            'csrf_token' => generateCSRFToken()
        ];
        
        $this->view('admin/categories/create', $data);
    }

    public function edit($id) {
        $category = $this->categoryModel->findById($id);
        
        if (!$category) {
            http_response_code(404);
            $this->view('errors/404');
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCSRF();
            
            $name = sanitizeInput($_POST['name']);
            $description = sanitizeInput($_POST['description']);
            $status = sanitizeInput($_POST['status']);
            
            if (empty($name)) {
                $error = 'Category name is required';
            } else {
                $categoryData = [
                    'name' => $name,
                    'description' => $description,
                    'status' => $status
                ];
                
                if ($this->categoryModel->update($id, $categoryData)) {
                    $_SESSION['success_message'] = 'Category updated successfully';
                    $this->redirect('admin/categories');
                } else {
                    $error = 'Failed to update category';
                }
            }
        }
        
        $data = [
            'title' => 'Edit Category',
            'pageTitle' => 'Edit Category',
            'category' => $category,
            'error' => $error ?? '',
            'breadcrumb' => [
                ['title' => 'Categories', 'url' => '/admin/categories'],
                ['title' => 'Edit Category']
            ],
            'csrf_token' => generateCSRFToken()
        ];
        
        $this->view('admin/categories/edit', $data);
    }

    public function delete($id) {
        $category = $this->categoryModel->findById($id);
        
        if (!$category) {
            http_response_code(404);
            $this->view('errors/404');
            return;
        }
        
        // Check if category has products
        $products = $this->categoryModel->query("SELECT COUNT(*) as count FROM products WHERE category_id = ?", [$id]);
        if ($products[0]['count'] > 0) {
            $_SESSION['error_message'] = 'Cannot delete category with existing products';
        } else {
            if ($this->categoryModel->delete($id)) {
                $_SESSION['success_message'] = 'Category deleted successfully';
            } else {
                $_SESSION['error_message'] = 'Failed to delete category';
            }
        }
        
        $this->redirect('admin/categories');
    }
}
?>