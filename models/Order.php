<?php
require_once 'core/Model.php';

class Order extends Model {
    protected $table = 'orders';

    public function createOrder($userId, $cartItems, $shippingAddress) {
        try {
            $this->db->beginTransaction();
            
            // Generate order number
            $orderNumber = 'ORD' . date('Ymd') . rand(1000, 9999);
            
            // Calculate totals
            $totalAmount = 0;
            $totalProfit = 0;
            
            foreach ($cartItems as $item) {
                $totalAmount += $item['selling_price'] * $item['cart_quantity'];
                $totalProfit += ($item['selling_price'] - $item['cost_price']) * $item['cart_quantity'];
            }
            
            // Create order
            $orderData = [
                'user_id' => $userId,
                'order_number' => $orderNumber,
                'total_amount' => $totalAmount,
                'total_profit' => $totalProfit,
                'shipping_address' => $shippingAddress,
                'status' => 'pending',
                'payment_status' => 'pending'
            ];
            
            $query = "INSERT INTO {$this->table} (user_id, order_number, total_amount, total_profit, shipping_address, status, payment_status) 
                      VALUES (:user_id, :order_number, :total_amount, :total_profit, :shipping_address, :status, :payment_status)";
            $stmt = $this->db->prepare($query);
            $stmt->execute($orderData);
            
            $orderId = $this->db->lastInsertId();
            
            // Create order items and update stock
            foreach ($cartItems as $item) {
                $itemData = [
                    'order_id' => $orderId,
                    'product_id' => $item['id'],
                    'quantity' => $item['cart_quantity'],
                    'unit_cost_price' => $item['cost_price'],
                    'unit_selling_price' => $item['selling_price'],
                    'total_cost' => $item['cost_price'] * $item['cart_quantity'],
                    'total_price' => $item['selling_price'] * $item['cart_quantity'],
                    'profit' => ($item['selling_price'] - $item['cost_price']) * $item['cart_quantity']
                ];
                
                $query = "INSERT INTO order_items (order_id, product_id, quantity, unit_cost_price, unit_selling_price, total_cost, total_price, profit) 
                          VALUES (:order_id, :product_id, :quantity, :unit_cost_price, :unit_selling_price, :total_cost, :total_price, :profit)";
                $stmt = $this->db->prepare($query);
                $stmt->execute($itemData);
                
                // Update product stock
                $query = "UPDATE products SET stock_quantity = stock_quantity - :quantity WHERE id = :product_id";
                $stmt = $this->db->prepare($query);
                $stmt->execute(['quantity' => $item['cart_quantity'], 'product_id' => $item['id']]);
                
                // Log inventory
                $query = "INSERT INTO inventory_logs (product_id, type, quantity, previous_stock, new_stock, reference_type, reference_id) 
                          SELECT :product_id, 'stock_out', :quantity, stock_quantity + :quantity, stock_quantity, 'sale', :order_id 
                          FROM products WHERE id = :product_id";
                $stmt = $this->db->prepare($query);
                $stmt->execute([
                    'product_id' => $item['id'],
                    'quantity' => $item['cart_quantity'],
                    'order_id' => $orderId
                ]);
            }
            
            $this->db->commit();
            return $orderId;
            
        } catch (Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    public function getUserOrders($userId) {
        $query = "SELECT * FROM {$this->table} WHERE user_id = :user_id ORDER BY created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getOrderWithItems($id) {
        $query = "SELECT o.*, u.name as user_name, u.email as user_email 
                  FROM {$this->table} o 
                  JOIN users u ON o.user_id = u.id 
                  WHERE o.id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $order = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($order) {
            $query = "SELECT oi.*, p.name as product_name 
                      FROM order_items oi 
                      JOIN products p ON oi.product_id = p.id 
                      WHERE oi.order_id = :order_id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':order_id', $id);
            $stmt->execute();
            $order['items'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        
        return $order;
    }

    public function getAllOrdersWithUser() {
        $query = "SELECT o.*, u.name as user_name, u.email as user_email,
                         COUNT(oi.id) as total_items
                  FROM {$this->table} o 
                  JOIN users u ON o.user_id = u.id 
                  LEFT JOIN order_items oi ON o.id = oi.order_id
                  GROUP BY o.id
                  ORDER BY o.created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateStatus($id, $status) {
        return $this->update($id, ['status' => $status]);
    }

    public function updatePaymentStatus($id, $paymentStatus) {
        return $this->update($id, ['payment_status' => $paymentStatus]);
    }

    public function getDashboardStats() {
        $stats = [];
        
        // Total sales
        $query = "SELECT SUM(total_amount) as total_sales FROM {$this->table} WHERE status != 'cancelled'";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $stats['total_sales'] = $stmt->fetch(PDO::FETCH_ASSOC)['total_sales'] ?? 0;
        
        // Total profit
        $query = "SELECT SUM(total_profit) as total_profit FROM {$this->table} WHERE status != 'cancelled'";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $stats['total_profit'] = $stmt->fetch(PDO::FETCH_ASSOC)['total_profit'] ?? 0;
        
        // Daily revenue
        $query = "SELECT SUM(total_amount) as daily_revenue FROM {$this->table} WHERE DATE(created_at) = CURDATE() AND status != 'cancelled'";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $stats['daily_revenue'] = $stmt->fetch(PDO::FETCH_ASSOC)['daily_revenue'] ?? 0;
        
        // Monthly revenue
        $query = "SELECT SUM(total_amount) as monthly_revenue FROM {$this->table} WHERE MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE()) AND status != 'cancelled'";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $stats['monthly_revenue'] = $stmt->fetch(PDO::FETCH_ASSOC)['monthly_revenue'] ?? 0;
        
        // Total orders
        $query = "SELECT COUNT(*) as total_orders FROM {$this->table}";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $stats['total_orders'] = $stmt->fetch(PDO::FETCH_ASSOC)['total_orders'] ?? 0;
        
        return $stats;
    }
}
?>