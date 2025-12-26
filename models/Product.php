<?php
require_once 'core/Model.php';

class Product extends Model {
    protected $table = 'products';

    public function getActiveProducts() {
        $query = "SELECT p.*, c.name as category_name 
                  FROM {$this->table} p 
                  JOIN categories c ON p.category_id = c.id 
                  WHERE p.status = 'active' AND c.status = 'active'
                  ORDER BY p.created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getProductsByCategory($categoryId) {
        $query = "SELECT p.*, c.name as category_name 
                  FROM {$this->table} p 
                  JOIN categories c ON p.category_id = c.id 
                  WHERE p.category_id = :category_id AND p.status = 'active' AND c.status = 'active'
                  ORDER BY p.name";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':category_id', $categoryId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function searchProducts($keyword) {
        $query = "SELECT p.*, c.name as category_name 
                  FROM {$this->table} p 
                  JOIN categories c ON p.category_id = c.id 
                  WHERE (p.name LIKE :keyword OR p.description LIKE :keyword) 
                  AND p.status = 'active' AND c.status = 'active'
                  ORDER BY p.name";
        $stmt = $this->db->prepare($query);
        $keyword = "%{$keyword}%";
        $stmt->bindParam(':keyword', $keyword);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getProductWithCategory($id) {
        $query = "SELECT p.*, c.name as category_name 
                  FROM {$this->table} p 
                  JOIN categories c ON p.category_id = c.id 
                  WHERE p.id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateStock($id, $quantity) {
        $query = "UPDATE {$this->table} SET stock_quantity = stock_quantity - :quantity WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':quantity', $quantity);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function getLowStockProducts() {
        $query = "SELECT p.*, c.name as category_name 
                  FROM {$this->table} p 
                  JOIN categories c ON p.category_id = c.id 
                  WHERE p.stock_quantity <= p.min_stock_level AND p.status = 'active'
                  ORDER BY p.stock_quantity ASC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllProductsWithCategory() {
        $query = "SELECT p.*, c.name as category_name 
                  FROM {$this->table} p 
                  JOIN categories c ON p.category_id = c.id 
                  ORDER BY p.created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>