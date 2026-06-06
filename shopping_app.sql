-- ============================================================
--  Shopping App Database
--  Import this file in phpMyAdmin:
--  1. Open phpMyAdmin (http://localhost/phpmyadmin)
--  2. Click "New" to create database OR use the SQL tab
--  3. Paste/import this entire file and click Go
-- ============================================================

CREATE DATABASE IF NOT EXISTS shopping_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shopping_app;

-- --------------------------------------------------------
-- Table: users
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    name         VARCHAR(100)        NOT NULL,
    email        VARCHAR(150) UNIQUE NOT NULL,
    password_hash VARCHAR(255)       NOT NULL,
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- --------------------------------------------------------
-- Table: categories
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS categories (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    name      VARCHAR(100) NOT NULL,
    image_url VARCHAR(255) DEFAULT NULL
);

-- --------------------------------------------------------
-- Table: products
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS products (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT          NOT NULL,
    name        VARCHAR(200) NOT NULL,
    description TEXT,
    price       DECIMAL(10,2) NOT NULL,
    image_url   VARCHAR(255) DEFAULT NULL,
    stock       INT DEFAULT 0,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- --------------------------------------------------------
-- Table: cart
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS cart (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT NOT NULL,
    product_id INT NOT NULL,
    quantity   INT DEFAULT 1,
    UNIQUE KEY unique_user_product (user_id, product_id),
    FOREIGN KEY (user_id)    REFERENCES users(id)    ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- --------------------------------------------------------
-- Table: orders
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS orders (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    user_id     INT           NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    address     TEXT          NOT NULL,
    status      ENUM('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- --------------------------------------------------------
-- Table: order_items
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS order_items (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    order_id   INT           NOT NULL,
    product_id INT           NOT NULL,
    quantity   INT           NOT NULL,
    price      DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id)   REFERENCES orders(id)   ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- ============================================================
-- SAMPLE DATA
-- ============================================================

-- Categories
INSERT INTO categories (name, image_url) VALUES
('Electronics',   'https://images.unsplash.com/photo-1498049794561-7780e7231661?w=200'),
('Clothing',      'https://images.unsplash.com/photo-1523381210434-271e8be1f52b?w=200'),
('Books',         'https://images.unsplash.com/photo-1495446815901-a7297e633e8d?w=200'),
('Home & Kitchen','https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=200'),
('Sports',        'https://images.unsplash.com/photo-1517649763962-0c623066013b?w=200');

-- Products — Electronics (category_id = 1)
INSERT INTO products (category_id, name, description, price, image_url, stock) VALUES
(1, 'Wireless Bluetooth Headphones',
 'Premium sound quality with 30-hour battery life and active noise cancellation.',
 2999.00, 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400', 50),

(1, 'Smartphone Stand & Charger',
 '3-in-1 wireless charging stand compatible with all Qi-enabled devices.',
 1499.00, 'https://images.unsplash.com/photo-1583394838336-acd977736f90?w=400', 35),

(1, 'USB-C Hub 7-in-1',
 'Expand your laptop ports with HDMI, SD card, USB 3.0, and more.',
 1799.00, 'https://images.unsplash.com/photo-1625695921613-9d87e06eae34?w=400', 40),

(1, 'Mechanical Keyboard',
 'RGB backlit mechanical keyboard with tactile switches for gaming and typing.',
 3499.00, 'https://images.unsplash.com/photo-1541140532154-b024d705b90a?w=400', 25);

-- Products — Clothing (category_id = 2)
INSERT INTO products (category_id, name, description, price, image_url, stock) VALUES
(2, 'Classic White T-Shirt',
 '100% cotton comfortable everyday t-shirt, available in all sizes.',
 599.00, 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=400', 100),

(2, 'Slim Fit Jeans',
 'Modern slim fit denim jeans with stretch fabric for all-day comfort.',
 1999.00, 'https://images.unsplash.com/photo-1542272604-787c3835535d?w=400', 60),

(2, 'Hooded Sweatshirt',
 'Fleece-lined hoodie perfect for cool weather. Multiple colors available.',
 1299.00, 'https://images.unsplash.com/photo-1556821840-3a63f15732ce?w=400', 45);

-- Products — Books (category_id = 3)
INSERT INTO products (category_id, name, description, price, image_url, stock) VALUES
(3, 'Flutter & Dart Complete Guide',
 'Master Flutter app development from beginner to advanced with real projects.',
 899.00, 'https://images.unsplash.com/photo-1532012197267-da84d127e765?w=400', 30),

(3, 'Clean Code by Robert Martin',
 'A handbook of agile software craftsmanship. Must-read for every developer.',
 799.00, 'https://images.unsplash.com/photo-1589998059171-988d887df646?w=400', 20),

(3, 'Database Design Fundamentals',
 'Learn MySQL, relational modeling, and query optimization from scratch.',
 749.00, 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=400', 15);

-- Products — Home & Kitchen (category_id = 4)
INSERT INTO products (category_id, name, description, price, image_url, stock) VALUES
(4, 'Stainless Steel Water Bottle',
 'Double-walled insulated bottle keeps drinks cold 24hrs and hot 12hrs.',
 899.00, 'https://images.unsplash.com/photo-1602143407151-7111542de6e8?w=400', 80),

(4, 'Non-Stick Frying Pan Set',
 'Set of 3 ceramic non-stick pans with heat-resistant handles.',
 2499.00, 'https://images.unsplash.com/photo-1584568694244-14fbdf83bd30?w=400', 30),

(4, 'LED Desk Lamp',
 'Touch-controlled LED lamp with 5 brightness levels and USB charging port.',
 1199.00, 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?w=400', 55);

-- Products — Sports (category_id = 5)
INSERT INTO products (category_id, name, description, price, image_url, stock) VALUES
(5, 'Yoga Mat Premium',
 '6mm thick non-slip yoga mat with alignment lines. Eco-friendly material.',
 1499.00, 'https://images.unsplash.com/photo-1601925228008-24dc09ab6c3f?w=400', 40),

(5, 'Adjustable Dumbbell Set',
 'Space-saving adjustable dumbbells from 5kg to 25kg per pair.',
 8999.00, 'https://images.unsplash.com/photo-1526401485004-46910ecc8e51?w=400', 20),

(5, 'Running Shoes',
 'Lightweight breathable running shoes with cushioned sole. Unisex design.',
 3999.00, 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=400', 35);
