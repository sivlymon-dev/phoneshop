-- Phone Shop Database Schema
-- Created: February 9, 2026

CREATE DATABASE IF NOT EXISTS phoneshop;
USE phoneshop;

-- Users Table (Admin & Customers)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'customer') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Phones Table
CREATE TABLE IF NOT EXISTS phones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    brand VARCHAR(50) NOT NULL,
    price DOUBLE NOT NULL,
    stock INT DEFAULT 0,
    image VARCHAR(255) DEFAULT 'default.png',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Orders Table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    phone_id INT NOT NULL,
    quantity INT NOT NULL,
    total_price DOUBLE NOT NULL,
    status ENUM('Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled') DEFAULT 'Pending',
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    notes TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (phone_id) REFERENCES phones(id) ON DELETE CASCADE,
    INDEX (user_id),
    INDEX (phone_id),
    INDEX (status),
    INDEX (order_date)
);

-- Insert Default Admin User (password: 123 - bcrypt hash)
INSERT INTO users (username, password, role) VALUES 
('admin', '$2y$10$k5865zqMqyVIZG.0M3GkH.jhkCbpqO4WHZTJVxYXD4GU6DjH21dtW', 'admin');

-- Insert Demo Customer User (password: 123 - bcrypt hash)
INSERT INTO users (username, password, role) VALUES 
('customer', '$2y$10$k5865zqMqyVIZG.0M3GkH.jhkCbpqO4WHZTJVxYXD4GU6DjH21dtW', 'customer');

-- Note: Passwords are bcrypt hashes (password_verify() compatible)
-- Both admin and customer accounts use password: 123
-- For production, generate new hashes with: password_hash('your_password', PASSWORD_BCRYPT)

-- Sample Phones Data
INSERT INTO phones (name, brand, price, stock) VALUES
('iPhone 15 Pro', 'Apple', 999.99, 15),
('Samsung Galaxy S24', 'Samsung', 899.99, 20),
('Google Pixel 8 Pro', 'Google', 799.99, 10),
('OnePlus 12', 'OnePlus', 749.99, 8),
('Xiaomi 14 Ultra', 'Xiaomi', 649.99, 12),
('Motorola Edge 50', 'Motorola', 599.99, 5);

-- Create indexes for better query performance
CREATE INDEX idx_users_role ON users(role);
CREATE INDEX idx_phones_brand ON phones(brand);
CREATE INDEX idx_orders_user ON orders(user_id);
CREATE INDEX idx_orders_phone ON orders(phone_id);

-- View: Customer Statistics
CREATE OR REPLACE VIEW customer_stats AS
SELECT 
    u.id,
    u.username,
    COUNT(o.id) AS total_orders,
    SUM(o.total_price) AS total_spent,
    AVG(o.total_price) AS avg_order_value,
    MAX(o.order_date) AS last_order_date
FROM users u
LEFT JOIN orders o ON u.id = o.user_id
WHERE u.role = 'customer'
GROUP BY u.id;

-- View: Product Sales Summary
CREATE OR REPLACE VIEW product_sales AS
SELECT 
    p.id,
    p.name,
    p.brand,
    p.price,
    p.stock,
    COUNT(o.id) AS total_orders,
    SUM(o.quantity) AS units_sold,
    SUM(o.total_price) AS revenue
FROM phones p
LEFT JOIN orders o ON p.id = o.phone_id
GROUP BY p.id
ORDER BY revenue DESC;
