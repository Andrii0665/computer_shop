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
    user_id INT NULL,
    product_id INT NULL,
    name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE migrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    migration VARCHAR(255) NOT NULL UNIQUE,
    executed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO migrations (migration) VALUES
('001_create_orders.sql'),
('002_create_order_items.sql'),
('003_add_product_images.sql'),
('004_fill_gallery.sql'),
('005_add_product_to_messages.sql'),
('006_add_categories.sql'),
('007_add_manufacturers.sql'),
('008_add_products.sql'),
('009_add_product_photos.sql'),
('010_add_user_to_messages.sql');

INSERT INTO categories (name, slug) VALUES
('Laptopy', 'laptopy'),
('Monitory', 'monitory'),
('Karty graficzne', 'karty-graficzne'),
('Pamięci RAM', 'pamieci-ram'),
('Procesory', 'procesory'),
('Dyski SSD', 'dyski-ssd'),
('Klawiatury', 'klawiatury'),
('Myszy', 'myszy');

INSERT INTO manufacturers (name, country) VALUES
('Dell', 'USA'),
('HP', 'USA'),
('Asus', 'Taiwan'),
('MSI', 'Taiwan'),
('Gigabyte', 'Taiwan'),
('Corsair', 'USA'),
('Acer', 'Taiwan'),
('Apple', 'USA'),
('Lenovo', 'China'),
('LG', 'South Korea'),
('Samsung', 'South Korea'),
('BenQ', 'Taiwan'),
('Inno3D', 'Hong Kong'),
('Palit', 'Taiwan'),
('Kingston', 'USA'),
('G.Skill', 'Taiwan'),
('Crucial', 'USA'),
('Intel', 'USA'),
('AMD', 'USA'),
('Western Digital', 'USA'),
('Plextor', 'Japan'),
('Kioxia', 'Japan'),
('Micron', 'USA'),
('Logitech', 'Switzerland');

INSERT INTO products (name, slug, description, price, stock, category_id, manufacturer_id) VALUES
('Dell XPS 13', 'dell-xps-13', 'Ultrabook with 13-inch display', 999.99, 10, 1, 1),
('HP Spectre x360', 'hp-spectre-x360', 'Convertible laptop with touch screen', 1199.99, 5, 1, 2),
('Asus ROG Strix', 'asus-rog-strix', 'Gaming laptop with high performance', 1499.99, 8, 1, 3),
('MSI Optix MAG272CQR', 'msi-optix-mag272cqr', '27-inch curved gaming monitor', 399.99, 15, 2, 4),
('Gigabyte GeForce RTX 3080', 'gigabyte-geforce-rtx-3080', 'High-end graphics card for gaming and rendering', 699.99, 20, 3, 5),
('Corsair Vengeance LPX 16GB DDR4', 'corsair-vengeance-lpx-16gb-ddr4', 'High-performance RAM for gaming and multitasking', 79.99, 30, 4, 6);

INSERT INTO products (name, slug, description, price, stock, discount_percent, category_id, manufacturer_id) VALUES
('Asus Dual GeForce GTX 1060 6GB', 'asus-dual-geforce-gtx-1060-6gb', 'Graphics card with 6GB of memory for Full HD gaming', 189.99, 8, 0, 3, 3),
('G.Skill Ripjaws X 16GB DDR3', 'g-skill-ripjaws-x-16gb-ddr3', 'DDR3 memory kit for older computers', 49.99, 24, 10, 4, 16),
('Acer Aspire 3 A315', 'acer-aspire-3-a315', 'Affordable 15.6-inch laptop for everyday tasks', 429.99, 18, 10, 1, 7),
('MSI GeForce RTX 3050 Ventus 2X 6G OC', 'msi-geforce-rtx-3050-ventus-2x-6g-oc', 'Graphics card with two fans and low power use', 194.99, 15, 0, 3, 4),
('Logitech K845', 'logitech-k845', 'Full-size mechanical keyboard with backlight', 69.99, 13, 0, 7, 24),
('Samsung 970 EVO Plus 500GB', 'samsung-970-evo-plus-500gb', 'Fast NVMe drive for system and games', 59.99, 32, 0, 6, 11),
('Kioxia BG6 512GB', 'kioxia-bg6-512gb', 'Compact NVMe drive for thin laptops', 49.99, 17, 0, 6, 22),
('Acer Aspire 5 A515', 'acer-aspire-5-a515', '15.6-inch laptop for work and study', 549.99, 12, 0, 1, 7),
('Crucial 32GB DDR5 SO-DIMM', 'crucial-32gb-ddr5-so-dimm', '32GB DDR5 memory for laptops', 109.99, 16, 0, 4, 17),
('Gigabyte GeForce GTX 1070 Mini ITX OC', 'gigabyte-geforce-gtx-1070-mini-itx-oc', 'Short graphics card for small cases', 229.99, 0, 0, 3, 5),
('Crucial 16GB DDR5 SO-DIMM', 'crucial-16gb-ddr5-so-dimm', 'Reliable DDR5 memory for laptops', 59.99, 26, 0, 4, 17),
('Samsung 960 EVO 250GB', 'samsung-960-evo-250gb', 'NVMe drive for the operating system', 44.99, 0, 0, 6, 11),
('Samsung S24F350', 'samsung-s24f350', '24-inch slim monitor for home and office', 129.99, 21, 0, 2, 11),
('G.Skill Trident Z 16GB DDR4', 'g-skill-trident-z-16gb-ddr4', 'Fast DDR4 memory kit for gaming', 89.99, 18, 0, 4, 16),
('Logitech K835 TKL', 'logitech-k835-tkl', 'Mechanical keyboard without number pad', 59.99, 20, 10, 7, 24),
('HP Wireless Mouse 220', 'hp-wireless-mouse-220', 'White wireless mouse for everyday use', 17.99, 29, 0, 8, 2),
('AMD Ryzen 7 7700X', 'amd-ryzen-7-7700x', '8-core processor for the AM5 platform', 299.99, 8, 0, 5, 19),
('Kingston FURY Impact 32GB DDR5', 'kingston-fury-impact-32gb-ddr5', 'Large SO-DIMM memory module for laptops', 119.99, 20, 0, 4, 15),
('LG UltraFine 5K', 'lg-ultrafine-5k', '27-inch 5K monitor with USB-C', 1299.99, 4, 0, 2, 10),
('HP EliteBook 850 G3', 'hp-elitebook-850-g3', '15.6-inch business laptop with Full HD display', 459.99, 11, 20, 1, 2),
('Micron 2550 256GB', 'micron-2550-256gb', 'Small NVMe drive for laptops and mini computers', 34.99, 30, 0, 6, 23),
('Dell S3423DWC', 'dell-s3423dwc', '34-inch curved monitor with USB-C and speakers', 449.99, 9, 0, 2, 1),
('AMD Ryzen 5 2400G', 'amd-ryzen-5-2400g', '4 cores and 8 threads with built-in Radeon graphics', 109.99, 13, 10, 5, 19),
('AMD Ryzen 5 7600', 'amd-ryzen-5-7600', '6-core processor for the AM5 platform', 199.99, 16, 0, 5, 19),
('Acer Chromebook 11', 'acer-chromebook-11', 'Light 11.6-inch laptop with ChromeOS', 229.99, 9, 0, 1, 7),
('Logitech K780', 'logitech-k780', 'Wireless keyboard with stand for phone and tablet', 79.99, 14, 0, 7, 24),
('Asus Designo MX34VQ', 'asus-designo-mx34vq', '34-inch curved ultrawide monitor', 649.99, 5, 0, 2, 3),
('Asus PB278Q', 'asus-pb278q', '27-inch WQHD monitor for graphic work', 349.99, 0, 0, 2, 3),
('Logitech K360', 'logitech-k360', 'Compact wireless keyboard with number pad', 29.99, 0, 0, 7, 24),
('BenQ SW2700PT', 'benq-sw2700pt', '27-inch monitor for photographers with wide colour range', 599.99, 6, 0, 2, 12),
('AMD Ryzen 7 1700', 'amd-ryzen-7-1700', '8-core processor with cooler included', 139.99, 10, 0, 5, 19),
('Intel Core i7-3770K', 'intel-core-i7-3770k', '4 cores and 8 threads for older computers', 89.99, 6, 0, 5, 18),
('Logitech G305 X Superlight', 'logitech-g305-x-superlight', 'Light wireless gaming mouse', 79.99, 18, 0, 8, 24),
('WD Black SN850X 2TB', 'wd-black-sn850x-2tb', 'Large PCIe 4.0 drive for gaming computers', 179.99, 12, 0, 6, 20),
('Inno3D GeForce RTX 2060 Twin X2', 'inno3d-geforce-rtx-2060-twin-x2', 'Compact graphics card with two fans', 289.99, 9, 0, 3, 13),
('Samsung CHG90 49', 'samsung-chg90-49', '49-inch super ultrawide gaming monitor', 999.99, 3, 0, 2, 11),
('Logitech G512 X 98', 'logitech-g512-x-98', 'Gaming keyboard with compact 98-key layout', 149.99, 7, 0, 7, 24),
('AMD Ryzen 3 2200G', 'amd-ryzen-3-2200g', '4-core processor with built-in Radeon graphics', 79.99, 23, 0, 5, 19),
('Asus Dual GeForce GTX 1060 3GB', 'asus-dual-geforce-gtx-1060-3gb', 'Graphics card with two fans for Full HD gaming', 149.99, 14, 0, 3, 3),
('Lenovo ThinkPad X220', 'lenovo-thinkpad-x220', 'Classic 12.5-inch laptop with TrackPoint', 199.99, 0, 0, 1, 9),
('MSI GeForce RTX 3050 Ventus 2X XS White', 'msi-geforce-rtx-3050-ventus-2x-xs-white', 'White graphics card for bright builds', 219.99, 6, 0, 3, 4),
('Acer Chromebook 15', 'acer-chromebook-15', '15.6-inch laptop with ChromeOS and long battery life', 299.99, 0, 0, 1, 7),
('Corsair Vengeance LPX 8GB DDR4', 'corsair-vengeance-lpx-8gb-ddr4', 'Low-profile DDR4 memory', 39.99, 40, 0, 4, 6),
('Logitech Signature K855', 'logitech-signature-k855', 'Wireless mechanical keyboard without number pad', 84.99, 9, 0, 7, 24),
('Logitech MK320', 'logitech-mk320', 'Wireless keyboard for home and office', 34.99, 26, 0, 7, 24),
('Intel Core i7-8700K', 'intel-core-i7-8700k', '6 cores and 12 threads, unlocked for overclocking', 249.99, 9, 0, 5, 18),
('Asus ROG Strix XG32VQR', 'asus-rog-strix-xg32vqr', '32-inch curved gaming monitor with HDR', 499.99, 7, 0, 2, 3),
('Logitech G403', 'logitech-g403', 'Comfortable gaming mouse with RGB lighting', 49.99, 22, 0, 8, 24),
('Gigabyte GeForce RTX 3090 Eagle OC 24G', 'gigabyte-geforce-rtx-3090-eagle-oc-24g', 'Graphics card with 24GB of memory for games and rendering', 1199.99, 2, 0, 3, 5),
('AMD Ryzen 5 1600', 'amd-ryzen-5-1600', '6-core processor with Wraith Spire cooler', 99.99, 18, 0, 5, 19),
('Gigabyte GeForce RTX 3050 Eagle OC 6G', 'gigabyte-geforce-rtx-3050-eagle-oc-6g', 'Graphics card with ray tracing and DLSS', 199.99, 19, 0, 3, 5),
('WD Black SN850X 1TB', 'wd-black-sn850x-1tb', 'PCIe 4.0 drive for gaming computers', 109.99, 21, 0, 6, 20),
('Logitech G903 Lightspeed', 'logitech-g903-lightspeed', 'Wireless gaming mouse for both hands', 129.99, 12, 0, 8, 24),
('G.Skill Ripjaws X 8GB DDR3', 'g-skill-ripjaws-x-8gb-ddr3', 'DDR3 memory for older computers', 29.99, 35, 0, 4, 16),
('Intel Core i7-8700', 'intel-core-i7-8700', '6 cores and 12 threads for games and work', 219.99, 7, 0, 5, 18),
('MSI GeForce GTX 1050 Ti 4GT OC', 'msi-geforce-gtx-1050-ti-4gt-oc', 'Budget graphics card without extra power connector', 129.99, 22, 15, 3, 4),
('Acer Wireless Mouse', 'acer-wireless-mouse', 'Small wireless mouse for laptops', 19.99, 33, 0, 8, 7),
('Palit GeForce GTX 1050 Ti StormX', 'palit-geforce-gtx-1050-ti-stormx', 'Small and quiet graphics card for home computers', 124.99, 17, 0, 3, 14),
('Logitech G900 Chaos Spectrum', 'logitech-g900-chaos-spectrum', 'Wireless gaming mouse with symmetrical shape', 99.99, 5, 15, 8, 24),
('Gigabyte GeForce GTX 1060 Windforce OC', 'gigabyte-geforce-gtx-1060-windforce-oc', 'Quiet graphics card with Windforce cooling', 179.99, 10, 0, 3, 5),
('Logitech G9x', 'logitech-g9x', 'Wired laser gaming mouse with changeable grips', 59.99, 0, 0, 8, 24),
('BenQ XL2420T', 'benq-xl2420t', '24-inch gaming monitor with 120Hz refresh rate', 249.99, 10, 25, 2, 12),
('Samsung C27F591', 'samsung-c27f591', '27-inch curved Full HD monitor', 219.99, 16, 15, 2, 11),
('Dell P2419H', 'dell-p2419h', '24-inch Full HD office monitor', 179.99, 25, 0, 2, 1),
('Apple MacBook Air 13 M1 512GB', 'apple-macbook-air-13-m1-512gb', '13-inch laptop with Apple M1 chip and larger storage', 1099.99, 6, 5, 1, 8),
('Plextor M8Pe 256GB', 'plextor-m8pe-256gb', 'PCI Express drive with heatsink', 79.99, 5, 25, 6, 21),
('Logitech G Pro X Superlight 2', 'logitech-g-pro-x-superlight-2', 'Very light wireless mouse for esports', 149.99, 9, 0, 8, 24),
('Logitech B100', 'logitech-b100', 'Simple wired mouse for office', 9.99, 60, 0, 8, 24),
('Intel Optane Memory 32GB', 'intel-optane-memory-32gb', 'Cache module that speeds up hard drives', 29.99, 15, 0, 6, 18),
('Gigabyte GeForce RTX 2060 OC 6G', 'gigabyte-geforce-rtx-2060-oc-6g', 'Graphics card for Full HD gaming with ray tracing', 299.99, 12, 0, 3, 5),
('LG UltraWide 34WK95U', 'lg-ultrawide-34wk95u', '34-inch ultrawide monitor for multitasking', 999.99, 6, 10, 2, 10),
('Logitech G703', 'logitech-g703', 'Wireless gaming mouse for right hand', 84.99, 15, 0, 8, 24),
('Intel Core i5-8400', 'intel-core-i5-8400', '6-core processor for home and gaming', 129.99, 0, 0, 5, 18),
('Intel SSD 750 400GB', 'intel-ssd-750-400gb', 'PCI Express drive for workstations', 149.99, 4, 0, 6, 18),
('Logitech MX Keys', 'logitech-mx-keys', 'Slim wireless keyboard with smart backlight', 109.99, 17, 0, 7, 24),
('MSI GeForce RTX 2080 Ti Gaming X Trio', 'msi-geforce-rtx-2080-ti-gaming-x-trio', 'Powerful graphics card for 4K gaming', 799.99, 3, 10, 3, 4),
('HP EliteBook x360 1020 G2', 'hp-elitebook-x360-1020-g2', '12.5-inch convertible laptop with touch screen', 849.99, 4, 0, 1, 2),
('Intel Core i5-8600K', 'intel-core-i5-8600k', '6-core processor unlocked for overclocking', 179.99, 12, 0, 5, 18),
('Intel Core i5-3570K', 'intel-core-i5-3570k', '4-core processor for older computers', 59.99, 14, 30, 5, 18),
('Lenovo ThinkPad X260', 'lenovo-thinkpad-x260', 'Durable 12.5-inch laptop with two batteries', 389.99, 10, 0, 1, 9),
('Apple MacBook Air 13 M1 256GB', 'apple-macbook-air-13-m1-256gb', 'Fanless 13-inch laptop with Apple M1 chip', 899.99, 14, 0, 1, 8),
('Acer S235HL', 'acer-s235hl', '23-inch slim LED monitor', 119.99, 0, 0, 2, 7),
('Samsung 970 EVO Plus 1TB', 'samsung-970-evo-plus-1tb', 'Fast 1TB NVMe drive for system and games', 99.99, 27, 10, 6, 11),
('HP EliteBook 850 G5', 'hp-elitebook-850-g5', '15.6-inch business laptop with aluminium case', 799.99, 5, 15, 1, 2),
('Logitech K810', 'logitech-k810', 'Illuminated Bluetooth keyboard for three devices', 89.99, 11, 0, 7, 24),
('G.Skill Trident Z 32GB DDR4', 'g-skill-trident-z-32gb-ddr4', 'Fast DDR4 memory kit for gaming and video editing', 149.99, 0, 0, 4, 16),
('Lenovo ThinkPad T480', 'lenovo-thinkpad-t480', '14-inch business laptop with comfortable keyboard', 599.99, 13, 0, 1, 9),
('WD SN740 512GB', 'wd-sn740-512gb', 'Short M.2 2230 drive for laptops', 54.99, 19, 0, 6, 20),
('HP EliteBook 820 G4', 'hp-elitebook-820-g4', 'Compact 12.5-inch business laptop', 499.99, 8, 0, 1, 2),
('Apple MacBook Air 13 M2', 'apple-macbook-air-13-m2', 'Thin 13-inch laptop with Apple M2 chip', 1199.99, 7, 0, 1, 8),
('Corsair K65 RGB', 'corsair-k65-rgb', 'Compact mechanical gaming keyboard with RGB backlight', 99.99, 10, 20, 7, 6),
('Corsair Vengeance LPX 32GB DDR4', 'corsair-vengeance-lpx-32gb-ddr4', 'Low-profile DDR4 memory kit for demanding tasks', 129.99, 15, 15, 4, 6),
('Samsung Odyssey G5 S32AG500', 'samsung-odyssey-g5-s32ag500', '32-inch gaming monitor with 165Hz refresh rate', 329.99, 11, 0, 2, 11),
('Kingston FURY Impact 16GB DDR5', 'kingston-fury-impact-16gb-ddr5', 'Fast SO-DIMM memory for laptops', 69.99, 28, 0, 4, 15);

UPDATE products SET is_in_gallery = 1
WHERE slug IN ('dell-xps-13', 'hp-spectre-x360', 'asus-rog-strix', 'gigabyte-geforce-rtx-3080', 'corsair-vengeance-lpx-16gb-ddr4');

INSERT INTO img_products (product_id, img_path, is_main) VALUES
(1, 'images/products/dell-xps-13.jpg', 1),
(2, 'images/products/hp-spectre-x360.jpg', 1),
(3, 'images/products/asus-rog-strix.jpg', 1),
(4, 'images/products/msi-optix-mag272cqr.jpg', 1),
(5, 'images/products/gigabyte-rtx-3080.png', 1),
(6, 'images/products/corsair-vengeance-lpx.jpg', 1),
(7, 'images/products/asus-dual-geforce-gtx-1060-6gb.jpg', 1),
(8, 'images/products/g-skill-ripjaws-x-8gb-ddr3.jpg', 1),
(9, 'images/products/acer-aspire-3-a315.jpg', 1),
(10, 'images/products/msi-geforce-rtx-3050-ventus-2x-6g-oc.jpg', 1),
(11, 'images/products/logitech-k845.jpg', 1),
(12, 'images/products/samsung-970-evo-plus-500gb.jpg', 1),
(13, 'images/products/kioxia-bg6-512gb.jpg', 1),
(14, 'images/products/acer-aspire-5-a515.jpg', 1),
(15, 'images/products/crucial-16gb-ddr5-so-dimm.jpg', 1),
(16, 'images/products/gigabyte-geforce-gtx-1070-mini-itx-oc.jpg', 1),
(17, 'images/products/crucial-16gb-ddr5-so-dimm.jpg', 1),
(18, 'images/products/samsung-960-evo-250gb.jpg', 1),
(19, 'images/products/samsung-s24f350.jpg', 1),
(20, 'images/products/g-skill-trident-z-16gb-ddr4.jpg', 1),
(21, 'images/products/logitech-k835-tkl.jpg', 1),
(22, 'images/products/hp-wireless-mouse-220.jpg', 1),
(23, 'images/products/amd-ryzen-7-7700x.jpg', 1),
(24, 'images/products/kingston-fury-impact-16gb-ddr5.jpg', 1),
(25, 'images/products/lg-ultrafine-5k.jpg', 1),
(26, 'images/products/hp-elitebook-850-g3.jpg', 1),
(27, 'images/products/micron-2550-256gb.jpg', 1),
(28, 'images/products/dell-s3423dwc.jpg', 1),
(29, 'images/products/amd-ryzen-3-2200g.jpg', 1),
(30, 'images/products/amd-ryzen-5-7600.jpg', 1),
(31, 'images/products/acer-chromebook-11.jpg', 1),
(32, 'images/products/logitech-k780.jpg', 1),
(33, 'images/products/asus-designo-mx34vq.jpg', 1),
(34, 'images/products/asus-pb278q.jpg', 1),
(35, 'images/products/logitech-k360.jpg', 1),
(36, 'images/products/benq-sw2700pt.jpg', 1),
(37, 'images/products/amd-ryzen-5-1600.jpg', 1),
(38, 'images/products/intel-core-i5-3570k.jpg', 1),
(39, 'images/products/logitech-g305-x-superlight.jpg', 1),
(40, 'images/products/wd-black-sn850x-1tb.jpg', 1),
(41, 'images/products/inno3d-geforce-rtx-2060-twin-x2.jpg', 1),
(42, 'images/products/samsung-chg90-49.jpg', 1),
(43, 'images/products/logitech-g512-x-98.jpg', 1),
(44, 'images/products/amd-ryzen-3-2200g.jpg', 1),
(45, 'images/products/asus-dual-geforce-gtx-1060-3gb.jpg', 1),
(46, 'images/products/lenovo-thinkpad-x220.jpg', 1),
(47, 'images/products/msi-geforce-rtx-3050-ventus-2x-xs-white.jpg', 1),
(48, 'images/products/acer-chromebook-15.jpg', 1),
(49, 'images/products/corsair-vengeance-lpx.jpg', 1),
(50, 'images/products/logitech-signature-k855.jpg', 1),
(51, 'images/products/logitech-mk320.jpg', 1),
(52, 'images/products/intel-core-i7-8700k.jpg', 1),
(53, 'images/products/asus-rog-strix-xg32vqr.jpg', 1),
(54, 'images/products/logitech-g403.jpg', 1),
(55, 'images/products/gigabyte-rtx-3080.png', 1),
(56, 'images/products/amd-ryzen-5-1600.jpg', 1),
(57, 'images/products/gigabyte-geforce-rtx-3050-eagle-oc-6g.jpg', 1),
(58, 'images/products/wd-black-sn850x-1tb.jpg', 1),
(59, 'images/products/logitech-g903-lightspeed.jpg', 1),
(60, 'images/products/g-skill-ripjaws-x-8gb-ddr3.jpg', 1),
(61, 'images/products/intel-core-i7-8700k.jpg', 1),
(62, 'images/products/msi-geforce-gtx-1050-ti-4gt-oc.jpg', 1),
(63, 'images/products/acer-wireless-mouse.jpg', 1),
(64, 'images/products/palit-geforce-gtx-1050-ti-stormx.jpg', 1),
(65, 'images/products/logitech-g900-chaos-spectrum.jpg', 1),
(66, 'images/products/gigabyte-geforce-gtx-1060-windforce-oc.jpg', 1),
(67, 'images/products/logitech-g9x.jpg', 1),
(68, 'images/products/benq-xl2420t.jpg', 1),
(69, 'images/products/samsung-c27f591.jpg', 1),
(70, 'images/products/dell-p2419h.jpg', 1),
(71, 'images/products/apple-macbook-air-13-m1-512gb.jpg', 1),
(72, 'images/products/plextor-m8pe-256gb.jpg', 1),
(73, 'images/products/logitech-g-pro-x-superlight-2.jpg', 1),
(74, 'images/products/logitech-b100.jpg', 1),
(75, 'images/products/intel-optane-memory-32gb.jpg', 1),
(76, 'images/products/gigabyte-geforce-rtx-2060-oc-6g.jpg', 1),
(77, 'images/products/lg-ultrawide-34wk95u.jpg', 1),
(78, 'images/products/logitech-g703.jpg', 1),
(79, 'images/products/intel-core-i7-8700k.jpg', 1),
(80, 'images/products/intel-ssd-750-400gb.jpg', 1),
(81, 'images/products/logitech-mx-keys.jpg', 1),
(82, 'images/products/msi-geforce-rtx-2080-ti-gaming-x-trio.jpg', 1),
(83, 'images/products/hp-elitebook-x360-1020-g2.jpg', 1),
(84, 'images/products/intel-core-i7-8700k.jpg', 1),
(85, 'images/products/intel-core-i5-3570k.jpg', 1),
(86, 'images/products/lenovo-thinkpad-x260.jpg', 1),
(87, 'images/products/apple-macbook-air-13-m1-256gb.jpg', 1),
(88, 'images/products/acer-s235hl.jpg', 1),
(89, 'images/products/samsung-970-evo-plus-500gb.jpg', 1),
(90, 'images/products/hp-elitebook-850-g5.jpg', 1),
(91, 'images/products/logitech-k810.jpg', 1),
(92, 'images/products/g-skill-trident-z-16gb-ddr4.jpg', 1),
(93, 'images/products/lenovo-thinkpad-t480.jpg', 1),
(94, 'images/products/wd-sn740-512gb.jpg', 1),
(95, 'images/products/hp-elitebook-820-g4.jpg', 1),
(96, 'images/products/apple-macbook-air-13-m2.jpg', 1),
(97, 'images/products/corsair-k65-rgb.jpg', 1),
(98, 'images/products/corsair-vengeance-lpx.jpg', 1),
(99, 'images/products/samsung-odyssey-g5-s32ag500.jpg', 1),
(100, 'images/products/kingston-fury-impact-16gb-ddr5.jpg', 1);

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