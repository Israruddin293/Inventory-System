<?php
require_once 'core/Controller.php';
require_once 'models/Product.php';
require_once 'models/Category.php';

class HomeController extends Controller {
    private $productModel;
    private $categoryModel;

    public function __construct() {
        $this->productModel = new Product();
        $this->categoryModel = new Category();
    }

    public function index() {
        $products = $this->productModel->getActiveProducts();
        $categories = $this->categoryModel->getCategoriesWithProductCount();
        
        $data = [
            'title' => 'Home - E-Commerce Store',
            'products' => array_slice($products, 0, 8), // Show only 8 products on home
            'categories' => $categories,
            'csrf_token' => generateCSRFToken()
        ];
        
        $this->view('customer/home', $data);
    }
}
?>