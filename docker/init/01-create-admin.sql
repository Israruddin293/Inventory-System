-- Create default admin user
INSERT INTO admins (name, email, password, role) VALUES 
('Admin User', 'admin@ecommerce.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'super_admin');

-- Create sample categories
INSERT INTO categories (name, description, status) VALUES 
('Electronics', 'Electronic devices and gadgets', 'active'),
('Clothing', 'Fashion and apparel', 'active'),
('Books', 'Books and literature', 'active'),
('Home & Garden', 'Home improvement and gardening', 'active');

-- Create sample products
INSERT INTO products (category_id, name, description, cost_price, selling_price, stock_quantity, min_stock_level, status) VALUES 
(1, 'Smartphone', 'Latest smartphone with advanced features', 15000.00, 20000.00, 50, 10, 'active'),
(1, 'Laptop', 'High-performance laptop for work and gaming', 45000.00, 60000.00, 25, 5, 'active'),
(2, 'T-Shirt', 'Comfortable cotton t-shirt', 200.00, 500.00, 100, 20, 'active'),
(2, 'Jeans', 'Premium denim jeans', 800.00, 1500.00, 75, 15, 'active'),
(3, 'Programming Book', 'Learn programming fundamentals', 300.00, 800.00, 30, 5, 'active'),
(4, 'Garden Tools Set', 'Complete set of gardening tools', 1000.00, 2000.00, 20, 5, 'active');