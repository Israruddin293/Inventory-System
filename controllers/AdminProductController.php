<?php
require_once 'core/Controller.php';
require_once 'models/Product.php';
require_once 'models/Category.php';

class AdminProductController extends Controller {
    private $productModel;
    private $categoryModel;

    public function __construct() {
        $this->requireAdmin();
        $this->productModel = new Product();
        $this->categoryModel = new Category();
    }

    public function index() {
        $products = $this->productModel->getAllProductsWithCategory();
        
        $data = [
            'title' => 'Products Management',
            'pageTitle' => 'Products',
            'products' => $products,
            'breadcrumb' => [['title' => 'Products']],
            'csrf_token' => generateCSRFToken()
        ];
        
        $this->view('admin/products/index', $data);
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCSRF();
            
            $name = sanitizeInput($_POST['name']);
            $categoryId = (int)$_POST['category_id'];
            $description = sanitizeInput($_POST['description']);
            $costPrice = (float)$_POST['cost_price'];
            $sellingPrice = (float)$_POST['selling_price'];
            $stockQuantity = (int)$_POST['stock_quantity'];
            $minStockLevel = (int)$_POST['min_stock_level'];
            $status = sanitizeInput($_POST['status']);
            
            if (empty($name) || $categoryId <= 0 || $costPrice <= 0 || $sellingPrice <= 0) {
                $error = 'Please fill in all required fields with valid values';
            } elseif ($sellingPrice <= $costPrice) {
                $error = 'Selling price must be greater than cost price';
            } else {
                $imageName = '';
                
                // Handle image upload
                if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                    $uploadDir = 'uploads/products/';
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                    }
                    
                    $imageExtension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                    $imageName = uniqid() . '.' . $imageExtension;
                    $uploadPath = $uploadDir . $imageName;
                    
                    if (!move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                        $error = 'Failed to upload image';
                    }
                }
                
                if (!isset($error)) {
                    $productData = [
                        'category_id' => $categoryId,
                        'name' => $name,
                        'description' => $description,
                        'image' => $imageName,
                        'cost_price' => $costPrice,
                        'selling_price' => $sellingPrice,
                        'stock_quantity' => $stockQuantity,
                        'min_stock_level' => $minStockLevel,
                        'status' => $status
                    ];
                    
                    if ($this->productModel->create($productData)) {
                        $_SESSION['success_message'] = 'Product created successfully';
                        $this->redirect('admin/products');
                    } else {
                        $error = 'Failed to create product';
                    }
                }
            }
        }
        
        $categories = $this->categoryModel->getActiveCategories();
        
        $data = [
            'title' => 'Add Product',
            'pageTitle' => 'Add Product',
            'categories' => $categories,
            'error' => $error ?? '',
            'success' => $success ?? '',
            'breadcrumb' => [
                ['title' => 'Products', 'url' => url('admin/products')],
                ['title' => 'Add Product']
            ],
            'csrf_token' => generateCSRFToken()
        ];
        
        $this->view('admin/products/create', $data);
    }

    public function edit($id) {
        $product = $this->productModel->findById($id);
        
        if (!$product) {
            http_response_code(404);
            $this->view('errors/404');
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCSRF();
            
            $name = sanitizeInput($_POST['name']);
            $categoryId = (int)$_POST['category_id'];
            $description = sanitizeInput($_POST['description']);
            $costPrice = (float)$_POST['cost_price'];
            $sellingPrice = (float)$_POST['selling_price'];
            $stockQuantity = (int)$_POST['stock_quantity'];
            $minStockLevel = (int)$_POST['min_stock_level'];
            $status = sanitizeInput($_POST['status']);
            
            if (empty($name) || $categoryId <= 0 || $costPrice <= 0 || $sellingPrice <= 0) {
                $error = 'Please fill in all required fields with valid values';
            } elseif ($sellingPrice <= $costPrice) {
                $error = 'Selling price must be greater than cost price';
            } else {
                $imageName = $product['image'];
                
                // Handle image upload
                if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                    $uploadDir = 'uploads/products/';
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                    }
                    
                    // Delete old image
                    if ($imageName && file_exists($uploadDir . $imageName)) {
                        unlink($uploadDir . $imageName);
                    }
                    
                    $imageExtension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                    $imageName = uniqid() . '.' . $imageExtension;
                    $uploadPath = $uploadDir . $imageName;
                    
                    if (!move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                        $error = 'Failed to upload image';
                    }
                }
                
                if (!isset($error)) {
                    $productData = [
                        'category_id' => $categoryId,
                        'name' => $name,
                        'description' => $description,
                        'image' => $imageName,
                        'cost_price' => $costPrice,
                        'selling_price' => $sellingPrice,
                        'stock_quantity' => $stockQuantity,
                        'min_stock_level' => $minStockLevel,
                        'status' => $status
                    ];
                    
                    if ($this->productModel->update($id, $productData)) {
                        $_SESSION['success_message'] = 'Product updated successfully';
                        $this->redirect('admin/products');
                    } else {
                        $error = 'Failed to update product';
                    }
                }
            }
        }
        
        $categories = $this->categoryModel->findAll();
        
        $data = [
            'title' => 'Edit Product',
            'pageTitle' => 'Edit Product',
            'product' => $product,
            'categories' => $categories,
            'error' => $error ?? '',
            'success' => $success ?? '',
            'breadcrumb' => [
                ['title' => 'Products', 'url' => url('admin/products')],
                ['title' => 'Edit Product']
            ],
            'csrf_token' => generateCSRFToken()
        ];
        
        $this->view('admin/products/edit', $data);
    }

    public function delete($id) {
        $product = $this->productModel->findById($id);
        
        if (!$product) {
            http_response_code(404);
            $this->view('errors/404');
            return;
        }
        
        // Delete image file
        if ($product['image'] && file_exists('uploads/products/' . $product['image'])) {
            unlink('uploads/products/' . $product['image']);
        }
        
        if ($this->productModel->delete($id)) {
            $_SESSION['success_message'] = 'Product deleted successfully';
        } else {
            $_SESSION['error_message'] = 'Failed to delete product';
        }
        
        $this->redirect('admin/products');
    }
}
?>