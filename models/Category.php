<?php
require_once 'core/Model.php';

class Category extends Model {
    protected $table = 'categories';

    public function getActiveCategories() {
        $query = "SELECT * FROM {$this->table} WHERE status = 'active' ORDER BY name";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCategoriesWithProductCount() {
        $query = "SELECT c.*, COUNT(p.id) as product_count 
                  FROM {$this->table} c 
                  LEFT JOIN products p ON c.id = p.category_id AND p.status = 'active'
                  WHERE c.status = 'active'
                  GROUP BY c.id 
                  ORDER BY c.name";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllCategoriesWithProductCount() {
        $query = "SELECT c.*, COUNT(p.id) as product_count 
                  FROM {$this->table} c 
                  LEFT JOIN products p ON c.id = p.category_id
                  GROUP BY c.id 
                  ORDER BY c.created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>