<?php
require_once 'core/Controller.php';
require_once 'models/Order.php';

class AdminOrderController extends Controller {
    private $orderModel;

    public function __construct() {
        $this->requireAdmin();
        $this->orderModel = new Order();
    }

    public function index() {
        $orders = $this->orderModel->getAllOrdersWithUser();
        
        $data = [
            'title' => 'Orders Management',
            'pageTitle' => 'Orders',
            'orders' => $orders,
            'breadcrumb' => [['title' => 'Orders']],
            'csrf_token' => generateCSRFToken()
        ];
        
        $this->view('admin/orders/index', $data);
    }

    public function show($id) {
        $order = $this->orderModel->getOrderWithItems($id);
        
        if (!$order) {
            http_response_code(404);
            $this->view('errors/404');
            return;
        }
        
        $data = [
            'title' => 'Order Details',
            'pageTitle' => 'Order #' . $order['order_number'],
            'order' => $order,
            'breadcrumb' => [
                ['title' => 'Orders', 'url' => url('admin/orders')],
                ['title' => 'Order #' . $order['order_number']]
            ],
            'csrf_token' => generateCSRFToken()
        ];
        
        $this->view('admin/orders/show', $data);
    }

    public function updateStatus() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $this->validateCSRF();
                
                $orderId = (int)$_POST['order_id'];
                $status = sanitizeInput($_POST['status']);
                
                // Validate status
                if (!in_array($status, ['pending', 'processing', 'delivered', 'cancelled'])) {
                    $this->json(['success' => false, 'message' => 'Invalid order status']);
                    return;
                }
                
                if ($this->orderModel->updateStatus($orderId, $status)) {
                    $this->json(['success' => true, 'message' => 'Order status updated successfully']);
                } else {
                    $this->json(['success' => false, 'message' => 'Failed to update order status']);
                }
            } catch (Exception $e) {
                $this->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
            }
        } else {
            $this->json(['success' => false, 'message' => 'Invalid request method']);
        }
    }

    public function updatePaymentStatus() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $this->validateCSRF();
                
                $orderId = (int)$_POST['order_id'];
                $paymentStatus = sanitizeInput($_POST['payment_status']);
                
                // Validate payment status
                if (!in_array($paymentStatus, ['pending', 'paid', 'failed'])) {
                    $this->json(['success' => false, 'message' => 'Invalid payment status']);
                    return;
                }
                
                if ($this->orderModel->updatePaymentStatus($orderId, $paymentStatus)) {
                    $this->json(['success' => true, 'message' => 'Payment status updated successfully']);
                } else {
                    $this->json(['success' => false, 'message' => 'Failed to update payment status']);
                }
            } catch (Exception $e) {
                $this->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
            }
        } else {
            $this->json(['success' => false, 'message' => 'Invalid request method']);
        }
    }
}
?>