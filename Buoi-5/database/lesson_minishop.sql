-- Thực thi các câu lệnh trong slide Bài 4 (bài thực hành, KHÔNG phải schema nhóm)
SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS shopdemo
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shopdemo;
DROP TABLE IF EXISTS order_items, orders, products, categories, users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  full_name VARCHAR(120) NOT NULL,
  role ENUM('admin','staff','customer') NOT NULL,
  status ENUM('active','locked') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB;
CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(30) NOT NULL UNIQUE,
  name VARCHAR(120) NOT NULL
) ENGINE=InnoDB;
CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NOT NULL,
  code VARCHAR(30) NOT NULL UNIQUE,
  name VARCHAR(200) NOT NULL,
  price DECIMAL(12,2) NOT NULL,
  stock INT NOT NULL DEFAULT 0,
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  FOREIGN KEY (category_id) REFERENCES categories(id)
) ENGINE=InnoDB;
CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_id INT NOT NULL,
  order_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  status ENUM('pending','paid','cancelled') NOT NULL DEFAULT 'pending',
  FOREIGN KEY (customer_id) REFERENCES users(id)
) ENGINE=InnoDB;
CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  quantity INT NOT NULL,
  unit_price DECIMAL(12,2) NOT NULL,
  UNIQUE(order_id, product_id),
  FOREIGN KEY (order_id) REFERENCES orders(id),
  FOREIGN KEY (product_id) REFERENCES products(id)
) ENGINE=InnoDB;

INSERT INTO users (id,email,password_hash,full_name,role) VALUES
(1001,'khach1@example.com','hash_mau','Nguyễn Thị Hoa','customer'),
(1002,'khach2@example.com','hash_mau','Trần Văn Nam','customer');
INSERT INTO categories (id,code,name) VALUES
(1,'STATIONERY','Văn phòng phẩm'),(2,'BOOK','Sách'),(3,'TECH','Thiết bị số');
INSERT INTO products (id,category_id,code,name,price,stock) VALUES
(1,1,'PEN-01','Bút bi xanh',5000,120),(2,1,'NB-01','Vở A5',12000,80),
(3,2,'BK-SQL','Sách SQL nhập môn',85000,35),(4,3,'USB-32','USB 32GB',120000,0);
INSERT INTO orders (id,customer_id,order_date,status) VALUES
(101,1001,'2026-09-01 09:00:00','paid'),(102,1002,'2026-09-02 10:00:00','pending'),
(103,1001,'2026-09-03 11:00:00','cancelled');
INSERT INTO order_items (order_id,product_id,quantity,unit_price) VALUES
(101,1,2,5000),(101,2,5,12000),(102,3,1,85000),(103,4,1,120000);

-- INNER JOIN
SELECT p.code, c.name FROM products AS p
INNER JOIN categories AS c ON p.category_id = c.id ORDER BY p.id;
-- LEFT JOIN
SELECT p.code, oi.quantity FROM products AS p
LEFT JOIN order_items AS oi ON p.id = oi.product_id;
-- GROUP BY + SUM
SELECT p.code, COALESCE(SUM(oi.quantity),0) AS sold_qty FROM products AS p
LEFT JOIN order_items AS oi ON p.id = oi.product_id GROUP BY p.id, p.code;
-- LIMIT / OFFSET
SELECT id, code FROM products ORDER BY id LIMIT 10 OFFSET 0;
-- Danh sách sản phẩm và số lượng đã bán
SELECT p.id, p.code AS product_code, p.name AS product_name,
  c.name AS category_name, p.price, p.stock,
  COALESCE(SUM(oi.quantity), 0) AS sold_qty,
  p.stock - COALESCE(SUM(oi.quantity), 0) AS available_after_sales
FROM products p
JOIN categories c ON c.id = p.category_id
LEFT JOIN order_items oi ON oi.product_id = p.id
WHERE p.status = 'active'
GROUP BY p.id, p.code, p.name, c.name, p.price, p.stock
ORDER BY c.name, p.code
LIMIT 10 OFFSET 0;
-- Lịch sử đơn hàng (slide dùng :customer_id, ở đây thay bằng 1001)
SELECT o.id, o.order_date, o.status, p.code AS product_code, p.name AS product_name,
  oi.quantity, oi.unit_price, oi.quantity * oi.unit_price AS line_total
FROM orders o
JOIN order_items oi ON oi.order_id = o.id
JOIN products p ON p.id = oi.product_id
WHERE o.customer_id = 1001
ORDER BY o.order_date DESC, o.id DESC;
