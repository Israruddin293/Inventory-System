<?php
require_once 'core/Controller.php';
require_once 'models/Order.php';

class OrderController extends Controller {
    private $orderModel;

    public function __construct() {
        $this->orderModel = new Order();
    }

    public function index() {
        $this->requireAuth();
        
        $orders = $this->orderModel->getUserOrders($_SESSION['user_id']);
        
        $data = [
            'title' => 'My Orders - E-Commerce Store',
            'orders' => $orders,
            'csrf_token' => generateCSRFToken()
        ];
        
        $this->view('customer/orders/index', $data);
    }

    public function show($id) {
        $this->requireAuth();
        
        $order = $this->orderModel->getOrderWithItems($id);
        
        if (!$order || $order['user_id'] != $_SESSION['user_id']) {
            http_response_code(404);
            $this->view('errors/404');
            return;
        }
        
        $data = [
            'title' => 'Order #' . $order['order_number'] . ' - E-Commerce Store',
            'order' => $order,
            'csrf_token' => generateCSRFToken()
        ];
        
        $this->view('customer/orders/show', $data);
    }
}
?>