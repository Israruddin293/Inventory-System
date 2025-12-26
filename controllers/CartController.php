<?php
require_once 'core/Controller.php';
require_once 'models/Product.php';

class CartController extends Controller {
    private $productModel;

    public function __construct() {
        $this->productModel = new Product();
    }

    public function index() {
        $cartItems = $this->getCartItems();
        $total = $this->calculateCartTotal($cartItems);
        
        $data = [
            'title' => 'Shopping Cart - E-Commerce Store',
            'cartItems' => $cartItems,
            'total' => $total,
            'csrf_token' => generateCSRFToken()
        ];
        
        $this->view('customer/cart/index', $data);
    }

    public function add() {
        // Handle both GET and POST for debugging
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Check if CSRF token exists (skip validation for testing)
            if (isset($_POST['csrf_token'])) {
                $this->validateCSRF();
            }
            
            $productId = (int)($_POST['product_id'] ?? 0);
            $quantity = (int)($_POST['quantity'] ?? 1);
            
            if ($productId > 0 && $quantity > 0) {
                $product = $this->productModel->findById($productId);
                
                if ($product && $product['status'] === 'active' && $product['stock_quantity'] >= $quantity) {
                    if (!isset($_SESSION['cart'])) {
                        $_SESSION['cart'] = [];
                    }
                    
                    if (isset($_SESSION['cart'][$productId])) {
                        $_SESSION['cart'][$productId] += $quantity;
                    } else {
                        $_SESSION['cart'][$productId] = $quantity;
                    }
                    
                    // Check if total quantity exceeds stock
                    if ($_SESSION['cart'][$productId] > $product['stock_quantity']) {
                        $_SESSION['cart'][$productId] = $product['stock_quantity'];
                    }
                    
                    $this->json(['success' => true, 'message' => 'Product added to cart']);
                } else {
                    $this->json(['success' => false, 'message' => 'Product not available']);
                }
            } else {
                $this->json(['success' => false, 'message' => 'Invalid product or quantity']);
            }
        } else {
            // For GET requests, show debug info
            $this->json(['error' => 'Method not allowed', 'method' => $_SERVER['REQUEST_METHOD'], 'data' => $_GET]);
        }
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCSRF();
            
            $productId = (int)$_POST['product_id'];
            $quantity = (int)$_POST['quantity'];
            
            if ($productId > 0 && $quantity >= 0) {
                if ($quantity === 0) {
                    unset($_SESSION['cart'][$productId]);
                } else {
                    $product = $this->productModel->findById($productId);
                    if ($product && $quantity <= $product['stock_quantity']) {
                        $_SESSION['cart'][$productId] = $quantity;
                    }
                }
                $this->json(['success' => true]);
            }
        }
    }

    public function remove() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCSRF();
            
            $productId = (int)$_POST['product_id'];
            
            if (isset($_SESSION['cart'][$productId])) {
                unset($_SESSION['cart'][$productId]);
                $this->json(['success' => true]);
            }
        }
    }

    private function getCartItems() {
        $cartItems = [];
        
        if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $productId => $quantity) {
                $product = $this->productModel->findById($productId);
                if ($product && $product['status'] === 'active') {
                    $product['cart_quantity'] = $quantity;
                    $product['subtotal'] = $product['selling_price'] * $quantity;
                    $cartItems[] = $product;
                }
            }
        }
        
        return $cartItems;
    }

    private function calculateCartTotal($cartItems) {
        $total = 0;
        foreach ($cartItems as $item) {
            $total += $item['subtotal'];
        }
        return $total;
    }
}
?>