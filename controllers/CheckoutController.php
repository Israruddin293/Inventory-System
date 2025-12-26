<?php
require_once 'core/Controller.php';
require_once 'models/Order.php';
require_once 'models/Product.php';

class CheckoutController extends Controller {
    private $orderModel;
    private $productModel;

    public function __construct() {
        $this->orderModel = new Order();
        $this->productModel = new Product();
    }

    public function index() {
        $this->requireAuth();
        
        if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
            $this->redirect('cart');
        }
        
        $cartItems = $this->getCartItems();
        $total = $this->calculateCartTotal($cartItems);
        
        $data = [
            'title' => 'Checkout - E-Commerce Store',
            'cartItems' => $cartItems,
            'total' => $total,
            'csrf_token' => generateCSRFToken()
        ];
        
        $this->view('customer/checkout/index', $data);
    }

    public function process() {
        $this->requireAuth();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $this->validateCSRF();
                
                $shippingAddress = sanitizeInput($_POST['shipping_address']);
                $paymentMethod = sanitizeInput($_POST['payment_method']);
                
                if (empty($shippingAddress)) {
                    throw new Exception('Shipping address is required');
                }
                
                if (empty($paymentMethod) || !in_array($paymentMethod, ['cod', 'online'])) {
                    throw new Exception('Please select a valid payment method');
                }
                
                if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
                    throw new Exception('Your cart is empty');
                }
                
                $cartItems = $this->getCartItems();
                
                if (empty($cartItems)) {
                    throw new Exception('No valid items in cart');
                }
                
                // Validate stock availability
                foreach ($cartItems as $item) {
                    if ($item['stock_quantity'] < $item['cart_quantity']) {
                        throw new Exception("Insufficient stock for {$item['name']}. Available: {$item['stock_quantity']}, Requested: {$item['cart_quantity']}");
                    }
                }
                
                $orderId = $this->orderModel->createOrder(
                    $_SESSION['user_id'],
                    $cartItems,
                    $shippingAddress
                );
                
                if (!$orderId) {
                    throw new Exception('Failed to create order');
                }
                
                // Clear cart
                unset($_SESSION['cart']);
                
                // Redirect to order confirmation
                $this->redirect("order/{$orderId}");
                
            } catch (Exception $e) {
                error_log("Checkout Error: " . $e->getMessage());
                $error = $e->getMessage();
            }
        } else {
            // If not POST, redirect to checkout page
            $this->redirect('checkout');
        }
        
        // If we reach here, there was an error
        $cartItems = $this->getCartItems();
        $total = $this->calculateCartTotal($cartItems);
        
        $data = [
            'title' => 'Checkout - E-Commerce Store',
            'cartItems' => $cartItems,
            'total' => $total,
            'error' => $error ?? 'An unexpected error occurred',
            'csrf_token' => generateCSRFToken()
        ];
        
        $this->view('customer/checkout/index', $data);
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