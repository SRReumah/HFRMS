-- =============================================
-- HFRMS - Hungry Fork Restaurant Management System
-- Database: hf_rms
-- =============================================

-- Create database
CREATE DATABASE IF NOT EXISTS hf_rms;
USE hf_rms;

-- =============================================
-- Table: customer
-- =============================================
CREATE TABLE customer (
    customer_id VARCHAR(50) PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =============================================
-- Table: staff
-- =============================================
CREATE TABLE staff (
    staff_id VARCHAR(50) PRIMARY KEY,
    staff_name VARCHAR(100) NOT NULL,
    role VARCHAR(50) NOT NULL,
    email VARCHAR(100) DEFAULT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    salary DECIMAL(10, 2) DEFAULT NULL,
    hire_date DATE DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =============================================
-- Table: menu
-- =============================================
CREATE TABLE menu (
    menu_id VARCHAR(50) PRIMARY KEY,
    item_name VARCHAR(100) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    category VARCHAR(50) DEFAULT NULL,
    is_available BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =============================================
-- Table: orders
-- =============================================
CREATE TABLE orders (
    order_id VARCHAR(50) PRIMARY KEY,
    customer_id VARCHAR(50),
    staff_id VARCHAR(50),
    order_date DATE NOT NULL,
    total_amount DECIMAL(10, 2) DEFAULT 0.00,
    status ENUM('Pending', 'Processing', 'Completed', 'Cancelled') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customer(customer_id) ON DELETE SET NULL,
    FOREIGN KEY (staff_id) REFERENCES staff(staff_id) ON DELETE SET NULL
);

-- =============================================
-- Table: payment
-- =============================================
CREATE TABLE payment (
    payment_id VARCHAR(50) PRIMARY KEY,
    order_id VARCHAR(50),
    amount DECIMAL(10, 2) NOT NULL,
    payment_mode VARCHAR(50) NOT NULL,
    payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('Pending', 'Completed', 'Failed') DEFAULT 'Completed',
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE
);

-- =============================================
-- Sample Data
-- =============================================

-- Sample Customers
INSERT INTO customer (customer_id, customer_name, phone) VALUES
('C001', 'John Doe', '9876543210'),
('C002', 'Jane Smith', '9876543211'),
('C003', 'Mike Johnson', '9876543212');

-- Sample Staff
INSERT INTO staff (staff_id, staff_name, role) VALUES
('S001', 'Alice Brown', 'Manager'),
('S002', 'Bob Wilson', 'Chef'),
('S003', 'Charlie Davis', 'Waiter');

-- Sample Menu Items
INSERT INTO menu (menu_id, item_name, price, category) VALUES
('M001', 'Margherita Pizza', 299.99, 'Pizza'),
('M002', 'Chicken Burger', 199.99, 'Burger'),
('M003', 'Pasta Alfredo', 249.99, 'Pasta'),
('M004', 'Cold Coffee', 99.99, 'Beverage'),
('M005', 'Garlic Bread', 89.99, 'Appetizer');

-- Sample Orders
INSERT INTO orders (order_id, customer_id, staff_id, order_date, total_amount, status) VALUES
('ORD001', 'C001', 'S003', CURDATE(), 299.99, 'Completed'),
('ORD002', 'C002', 'S003', CURDATE(), 199.99, 'Pending');

-- Sample Payments
INSERT INTO payment (payment_id, order_id, amount, payment_mode) VALUES
('PAY001', 'ORD001', 299.99, 'Cash');