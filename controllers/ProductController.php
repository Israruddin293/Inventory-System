<?php
require_once 'core/Controller.php';
require_once 'models/Product.php';
require_once 'models/Category.php';

class ProductController extends Controller {
    private $productModel;
    private $categoryModel;

    public function __construct() {
        $this->productModel = new Product();
        $this->categoryModel = new Category();
    }

    public function index() {
        $search = $_GET['search'] ?? '';
        $categoryId = $_GET['category'] ?? '';
        
        if (!empty($search)) {
            $products = $this->productModel->searchProducts($search);
        } elseif (!empty($categoryId)) {
            $products = $this->productModel->getProductsByCategory($categoryId);
        } else {
            $products = $this->productModel->getActiveProducts();
        }
        
        $categories = $this->categoryModel->getCategoriesWithProductCount();
        
        $data = [
            'title' => 'Products - E-Commerce Store',
            'products' => $products,
            'categories' => $categories,
            'search' => $search,
            'selectedCategory' => $categoryId,
            'csrf_token' => generateCSRFToken()
        ];
        
        $this->view('customer/products/index', $data);
    }

    public function show($id) {
        $product = $this->productModel->getProductWithCategory($id);
        
        if (!$product || $product['status'] !== 'active') {
            http_response_code(404);
            $this->view('errors/404');
            return;
        }
        
        $categories = $this->categoryModel->getCategoriesWithProductCount();
        
        $data = [
            'title' => $product['name'] . ' - E-Commerce Store',
            'product' => $product,
            'categories' => $categories,
            'csrf_token' => generateCSRFToken()
        ];
        
        $this->view('customer/products/show', $data);
    }

    public function category($id) {
        $category = $this->categoryModel->findById($id);
        
        if (!$category || $category['status'] !== 'active') {
            http_response_code(404);
            $this->view('errors/404');
            return;
        }
        
        $products = $this->productModel->getProductsByCategory($id);
        $categories = $this->categoryModel->getCategoriesWithProductCount();
        
        $data = [
            'title' => $category['name'] . ' - E-Commerce Store',
            'products' => $products,
            'categories' => $categories,
            'currentCategory' => $category,
            'csrf_token' => generateCSRFToken()
        ];
        
        $this->view('customer/products/category', $data);
    }
}
?>