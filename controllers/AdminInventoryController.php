<?php
require_once 'core/Controller.php';
require_once 'models/Product.php';

class AdminInventoryController extends Controller {
    private $productModel;

    public function __construct() {
        $this->requireAdmin();
        $this->productModel = new Product();
    }

    public function index() {
        $products = $this->productModel->getAllProductsWithCategory();
        $lowStockProducts = $this->productModel->getLowStockProducts();
        
        // Get inventory logs
        $inventoryLogs = $this->productModel->query("
            SELECT il.*, p.name as product_name 
            FROM inventory_logs il 
            JOIN products p ON il.product_id = p.id 
            ORDER BY il.created_at DESC 
            LIMIT 50
        ");
        
        $data = [
            'title' => 'Inventory Management',
            'pageTitle' => 'Inventory',
            'products' => $products,
            'lowStockProducts' => $lowStockProducts,
            'inventoryLogs' => $inventoryLogs,
            'breadcrumb' => [['title' => 'Inventory']],
            'csrf_token' => generateCSRFToken()
        ];
        
        $this->view('admin/inventory/index', $data);
    }

    public function updateStock() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCSRF();
            
            $productId = (int)$_POST['product_id'];
            $type = sanitizeInput($_POST['type']); // 'stock_in' or 'stock_out'
            $quantity = (int)$_POST['quantity'];
            $notes = sanitizeInput($_POST['notes']);
            
            if ($productId <= 0 || $quantity <= 0 || !in_array($type, ['stock_in', 'stock_out'])) {
                $this->json(['success' => false, 'message' => 'Invalid input data']);
                return;
            }
            
            $product = $this->productModel->findById($productId);
            if (!$product) {
                $this->json(['success' => false, 'message' => 'Product not found']);
                return;
            }
            
            try {
                $this->productModel->db->beginTransaction();
                
                $previousStock = $product['stock_quantity'];
                $newStock = $type === 'stock_in' 
                    ? $previousStock + $quantity 
                    : $previousStock - $quantity;
                
                if ($newStock < 0) {
                    throw new Exception('Insufficient stock for stock out operation');
                }
                
                // Update product stock
                $this->productModel->update($productId, ['stock_quantity' => $newStock]);
                
                // Log inventory change
                $logData = [
                    'product_id' => $productId,
                    'type' => $type,
                    'quantity' => $quantity,
                    'previous_stock' => $previousStock,
                    'new_stock' => $newStock,
                    'reference_type' => 'adjustment',
                    'notes' => $notes
                ];
                
                $this->productModel->execute(
                    "INSERT INTO inventory_logs (product_id, type, quantity, previous_stock, new_stock, reference_type, notes) 
                     VALUES (:product_id, :type, :quantity, :previous_stock, :new_stock, :reference_type, :notes)",
                    $logData
                );
                
                $this->productModel->db->commit();
                $this->json(['success' => true, 'message' => 'Stock updated successfully']);
                
            } catch (Exception $e) {
                $this->productModel->db->rollback();
                $this->json(['success' => false, 'message' => $e->getMessage()]);
            }
        }
    }
}
?>