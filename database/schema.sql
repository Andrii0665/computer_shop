DROP DATABASE IF EXISTS computer_shop;

CREATE DATABASE computer_shop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE computer_shop;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    slug VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE manufacturers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    country VARCHAR(60) NULL
);

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    slug VARCHAR(200) NOT NULL UNIQUE,
    description TEXT NOT NULL,
    price DECIMAL(10, 2) NOT NULL CHECK (price >= 0),
    stock INT NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    discount_percent TINYINT UNSIGNED NOT NULL DEFAULT 0,
    is_in_gallery TINYINT(1) NOT NULL DEFAULT 0,
    category_id INT NOT NULL,
    manufacturer_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_products_price (price),
    INDEX idx_products_name (name),
    FOREIGN KEY (category_id) REFERENCES categories(id),
    FOREIGN KEY (manufacturer_id) REFERENCES manufacturers(id)
);

CREATE TABLE vidiocards (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    memory_size VARCHAR(50) NOT NULL,
    core_clock VARCHAR(50) NOT NULL,
    boost_clock VARCHAR(50) NOT NULL,
    memory_type VARCHAR(50) NOT NULL,
    memory_bus VARCHAR(50) NOT NULL,
    tdp VARCHAR(50) NOT NULL,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE processors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    cores INT NOT NULL,
    threads INT NOT NULL,
    base_clock VARCHAR(50) NOT NULL,
    boost_clock VARCHAR(50) NOT NULL,
    tdp VARCHAR(50) NOT NULL,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE power_unit (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    wattage VARCHAR(50) NOT NULL,
    efficiency VARCHAR(50) NOT NULL,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE img_products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    img_path VARCHAR(255) NOT NULL,
    is_main TINYINT(1) NOT NULL DEFAULT 0,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE products_attributes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    attribute_name VARCHAR(100) NOT NULL,
    attribute_value VARCHAR(255) NOT NULL,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    hash_password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    is_blocked TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    customer_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address VARCHAR(200) NOT NULL,
    city VARCHAR(100) NOT NULL,
    postal_code VARCHAR(10) NOT NULL,
    comment VARCHAR(500) NULL,
    total DECIMAL(12, 2) NOT NULL,
    status ENUM('new', 'processing', 'shipped', 'completed', 'cancelled') NOT NULL DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_orders_status (status),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NULL,
    product_name VARCHAR(200) NOT NULL,
    unit_price DECIMAL(10, 2) NOT NULL,
    quantity INT NOT NULL CHECK (quantity > 0),
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS admin_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT NULL,
    action VARCHAR(50) NOT NULL,
    entity VARCHAR(50) NOT NULL,
    entity_id INT NULL,
    details VARCHAR(255) NULL,
    ip VARCHAR(45) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_admin_log_created (created_at)
);

CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE migrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    migration VARCHAR(255) NOT NULL UNIQUE,
    executed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO categories (name, slug) VALUES
('Laptopy', 'laptopy'),
('Monitory', 'monitory'),
('Karty graficzne', 'karty-graficzne'),
('Pamięci RAM', 'pamieci-ram');

INSERT INTO manufacturers (name, country) VALUES
('Dell', 'USA'),
('HP', 'USA'),
('Asus', 'Taiwan'),
('MSI', 'Taiwan'),
('Gigabyte', 'Taiwan'),
('Corsair', 'USA');

INSERT INTO products (name, slug, description, price, stock, category_id, manufacturer_id) VALUES
('Dell XPS 13', 'dell-xps-13', 'Ultrabook with 13-inch display', 999.99, 10, 1, 1),
('HP Spectre x360', 'hp-spectre-x360', 'Convertible laptop with touch screen', 1199.99, 5, 1, 2),
('Asus ROG Strix', 'asus-rog-strix', 'Gaming laptop with high performance', 1499.99, 8, 1, 3),
('MSI Optix MAG272CQR', 'msi-optix-mag272cqr', '27-inch curved gaming monitor', 399.99, 15, 2, 4),
('Gigabyte GeForce RTX 3080', 'gigabyte-geforce-rtx-3080', 'High-end graphics card for gaming and rendering', 699.99, 20, 3, 5),
('Corsair Vengeance LPX 16GB DDR4', 'corsair-vengeance-lpx-16gb-ddr4', 'High-performance RAM for gaming and multitasking', 79.99, 30, 4, 6);

INSERT INTO img_products (product_id, img_path, is_main) VALUES
(1, 'images/products/dell-xps-13.jpg', 1),
(2, 'images/products/hp-spectre-x360.jpg', 1),
(3, 'images/products/asus-rog-strix.jpg', 1),
(4, 'images/products/msi-optix-mag272cqr.jpg', 1),
(5, 'images/products/gigabyte-rtx-3080.png', 1),
(6, 'images/products/corsair-vengeance-lpx.jpg', 1);

INSERT INTO products_attributes (product_id, attribute_name, attribute_value) VALUES
(1, 'Processor', 'Intel Core i7'),
(1, 'RAM', '16GB'),
(1, 'Storage', '512GB SSD'),
(2, 'Processor', 'Intel Core i5'),
(2, 'RAM', '8GB'),
(2, 'Storage', '256GB SSD'),
(3, 'Processor', 'Intel Core i9'),
(3, 'RAM', '32GB'),
(3, 'Storage', '1TB SSD'),
(4, 'Refresh Rate', '165Hz'),
(4, 'Resolution', '2560x1440'),
(5, 'Memory Size', '10GB GDDR6X'),
(5, 'CUDA Cores', '8704'),
(6, 'Speed', '3200MHz'),
(6, 'Type', 'DDR4');

INSERT INTO messages (name, email, message) VALUES
('John Doe', 'john.doe@example.com', 'Hello, I would like to know more about your products.'),
('Jane Smith', 'jane.smith@example.com', 'I am interested in purchasing one of your laptops.'),
('Bob Johnson', 'bob.johnson@example.com', 'What is the warranty period for your products?');