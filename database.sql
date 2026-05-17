-- Database untuk Cafe Omah Pertelon
-- Created: February 2026

CREATE DATABASE IF NOT EXISTS cafe_omahpertelon CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cafe_omahpertelon;

-- Tabel Categories
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    icon VARCHAR(50),
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel Products/Menu
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    slug VARCHAR(150) NOT NULL UNIQUE,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    discount_price DECIMAL(10,2),
    image VARCHAR(255),
    coffee_type ENUM('hot','ice') DEFAULT NULL,
    food_type ENUM('mie','other') DEFAULT NULL,
    menu_type VARCHAR(100),
    is_featured BOOLEAN DEFAULT FALSE,
    is_available BOOLEAN DEFAULT TRUE,
    rating DECIMAL(3,2) DEFAULT 0,
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- Tabel Gallery
CREATE TABLE IF NOT EXISTS gallery (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150),
    image VARCHAR(255) NOT NULL,
    description TEXT,
    display_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Reservations
CREATE TABLE IF NOT EXISTS reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    date DATE NOT NULL,
    time TIME NOT NULL,
    guests INT NOT NULL,
    message TEXT,
    status ENUM('pending', 'confirmed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Testimonials
CREATE TABLE IF NOT EXISTS testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    role VARCHAR(100),
    message TEXT NOT NULL,
    rating INT DEFAULT 5,
    image VARCHAR(255),
    is_featured BOOLEAN DEFAULT FALSE,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Settings
CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT,
    setting_type VARCHAR(50) DEFAULT 'text',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel Instagram Posts (manual, tanpa API)
CREATE TABLE IF NOT EXISTS instagram_posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    permalink VARCHAR(255) NOT NULL,
    sort_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel TikTok Posts (manual, tanpa API)
CREATE TABLE IF NOT EXISTS tiktok_posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    permalink VARCHAR(255) NOT NULL,
    sort_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Admin Users
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    full_name VARCHAR(100),
    role ENUM('admin', 'staff') DEFAULT 'staff',
    is_active BOOLEAN DEFAULT TRUE,
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- Tabel Remember Tokens (fitur "Ingat Saya" pada login admin)
-- ============================================================
CREATE TABLE IF NOT EXISTS remember_tokens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    token_hash VARCHAR(64) NOT NULL UNIQUE,  -- SHA-256 hash dari token cookie
    expires_at DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES admin_users(id) ON DELETE CASCADE
);

-- Insert default categories
INSERT INTO categories (name, slug, description, icon, display_order) VALUES
('Kopi', 'kopi', 'Beragam pilihan kopi lokal dan internasional', '☕', 1),
('Non-Kopi', 'non-kopi', 'Minuman segar tanpa kafein', '🥤', 2),
('Makanan', 'makanan', 'Cemilan dan makanan berat', '🍽️', 3),
('Dessert', 'dessert', 'Hidangan penutup yang manis', '🍰', 4);

-- Insert sample products
INSERT INTO products (category_id, name, slug, description, price, is_featured, is_available, rating, display_order) VALUES
-- Kopi Items
(1, 'Espresso', 'espresso', 'Kopi hitam murni dengan rasa yang kuat', 18000, TRUE, TRUE, 4.8, 1),
(1, 'Cappuccino', 'cappuccino', 'Perpaduan espresso dengan susu foam yang creamy', 25000, TRUE, TRUE, 4.9, 2),
(1, 'Cafe Latte', 'cafe-latte', 'Espresso dengan susu steamed yang lembut', 28000, TRUE, TRUE, 4.7, 3),
(1, 'Kopi Susu Gula Aren', 'kopi-susu-gula-aren', 'Kopi susu dengan manisnya gula aren asli', 22000, TRUE, TRUE, 4.9, 4),
-- Non-Kopi Items
(2, 'Matcha Latte', 'matcha-latte', 'Green tea Jepang dengan susu creamy', 30000, TRUE, TRUE, 4.6, 5),
(2, 'Chocolate', 'chocolate', 'Cokelat panas yang kaya rasa', 25000, FALSE, TRUE, 4.5, 6),
(2, 'Lemon Tea', 'lemon-tea', 'Teh segar dengan perasan lemon', 18000, FALSE, TRUE, 4.4, 7),
-- Makanan Items - Sego Lawuhan
(3, 'Ayam Betutut Khas Bali', 'ayam-betutut-khas-bali', 'Ayam betutut dengan sambal matah dan chili padi', 20000, TRUE, TRUE, 4.8, 8),
(3, 'Spicy Chicken Wings', 'spicy-chicken-wings', 'Sayap ayam pedas dengan bumbu khas', 18000, TRUE, TRUE, 4.7, 9),
(3, 'Ayam Sambel Matah', 'ayam-sambel-matah', 'Ayam goreng dengan sambal matah yang segar', 18000, TRUE, TRUE, 4.8, 10),
(3, 'Chicken Teriyaki', 'chicken-teriyaki', 'Daging ayam dengan saus teriyaki yang gurih', 18000, TRUE, TRUE, 4.7, 11),
(3, 'Nasi + Ayam Goreng', 'nasi-ayam-goreng', 'Nasi putih dengan ayam goreng yang renyah', 22000, TRUE, TRUE, 4.8, 12),
(3, 'Nasi Goreng Spesial', 'nasi-goreng-spesial', 'Nasi goreng dengan topping lengkap', 28000, FALSE, TRUE, 4.7, 13),
(3, 'Sandwich Club', 'sandwich-club', 'Sandwich isi daging, sayur dan keju', 32000, FALSE, TRUE, 4.6, 14),
-- Makanan Items - Cemilan
(3, 'Pisang Goreng Wijen', 'pisang-goreng-wijen', 'Pisang goreng crispy dengan taburan wijen', 10000, TRUE, TRUE, 4.7, 15),
(3, 'Kaya Butter Toast', 'kaya-butter-toast', 'Roti panggang dengan selai kaya dan butter', 13000, TRUE, TRUE, 4.6, 16),
(3, 'Berry Butter Toast', 'berry-butter-toast', 'Roti panggang dengan berry dan butter cream', 13000, TRUE, TRUE, 4.6, 17),
(3, 'Mendoan', 'mendoan', 'Tahu goreng tepung kentang dengan sambal kecap', 10000, TRUE, TRUE, 4.7, 18),
(3, 'Kentang Goreng', 'kentang-goreng', 'Kentang goreng crispy dengan saus', 13000, TRUE, TRUE, 4.5, 19),
(3, 'Ekado', 'ekado', 'Telur puyuh isi daging dan kentang goreng', 15000, TRUE, TRUE, 4.7, 20),
(3, 'Mix Platter', 'mix-platter', 'Paket cemilan dengan kentang goreng, sosis, dan nugget', 15000, TRUE, TRUE, 4.8, 21),
(3, 'French Fries', 'french-fries', 'Kentang goreng crispy dengan saus', 20000, FALSE, TRUE, 4.5, 22),
-- Dessert Items
(4, 'Tiramisu', 'tiramisu', 'Dessert Italia dengan kopi dan mascarpone', 35000, TRUE, TRUE, 4.9, 23),
(4, 'Brownies', 'brownies', 'Brownies cokelat dengan es krim', 28000, FALSE, TRUE, 4.7, 24);

-- Insert sample gallery
INSERT INTO gallery (title, image, description, display_order, is_active) VALUES
('Interior Modern', 'interior-1.jpg', 'Suasana nyaman dengan desain modern', 1, TRUE),
('Coffee Bar', 'coffee-bar.jpg', 'Area coffee bar dengan peralatan premium', 2, TRUE),
('Outdoor Area', 'outdoor.jpg', 'Area outdoor yang asri dan nyaman', 3, TRUE),
('Signature Drink', 'signature-drink.jpg', 'Minuman signature kami', 4, TRUE);

-- Insert sample testimonials
INSERT INTO testimonials (name, role, message, rating, is_featured, is_active) VALUES
('Budi Santoso', 'Food Blogger', 'Tempatnya cozy banget, kopinya enak, dan pelayanannya ramah. Recommended!', 5, TRUE, TRUE),
('Siti Aminah', 'Mahasiswa', 'Perfect untuk nongkrong dan ngerjain tugas. WiFi cepat dan suasana tenang.', 5, TRUE, TRUE),
('Ahmad Rizki', 'Pengusaha', 'Menu variatif dan harga terjangkau. Jadi langganan kalau meeting di Sidoarjo.', 5, TRUE, TRUE);

-- Insert default settings
INSERT INTO settings (setting_key, setting_value, setting_type) VALUES
('site_name', 'Omah Pertelon', 'text'),
('site_tagline', 'Where Coffee Meets Comfort', 'text'),
('site_description', 'Cafe modern di Sidoarjo dengan nuansa nyaman dan menu berkualitas', 'textarea'),
('phone', '081234567890', 'text'),
('email', 'info@omahpertelon.com', 'text'),
('address', 'Jl. Raya Sidoarjo No. 123, Sidoarjo, Jawa Timur', 'textarea'),
('instagram', '@omah_pertelon', 'text'),
('facebook', 'Omah Pertelon', 'text'),
('whatsapp', '6281234567890', 'text'),
('open_hours', 'Senin - Minggu: 08.00 - 22.00 WIB', 'textarea'),
('maps_embed', '', 'textarea'),
('hero_title', 'Selamat Datang di Omah Pertelon', 'text'),
('hero_subtitle', 'Nikmati Secangkir Kopi di Suasana yang Nyaman', 'text'),
('about_text', 'Omah Pertelon adalah cafe modern yang menghadirkan pengalaman menikmati kopi dan makanan berkualitas dalam suasana yang nyaman dan Instagrammable. Berlokasi di Sidoarjo, kami berkomitmen untuk memberikan pelayanan terbaik dan produk berkualitas tinggi.', 'textarea');

-- Insert default admin (username: admin, password: admin123)
INSERT INTO admin_users (username, password, email, full_name, role) VALUES
('admin', '$2y$10$jFrhAqKhuQZaq12tNhMtueB1uxGfY3qWX1WIJEmTYNKtva985MFFa', 'admin@omahpertelon.com', 'Administrator', 'admin');

-- ====================================================
-- USEFUL QUERIES - Uncomment & Run as needed
-- ====================================================

-- Check all products
-- SELECT p.id, p.name, c.name as category, p.price, p.is_featured FROM products p JOIN categories c ON p.category_id = c.id ORDER BY c.name;

-- View all Kopi
-- SELECT p.id, p.name, p.price FROM products p WHERE p.category_id = 1 ORDER BY p.display_order;

-- View all Non-Kopi
-- SELECT p.id, p.name, p.price FROM products p WHERE p.category_id = 2 ORDER BY p.display_order;

-- View all Makanan
-- SELECT p.id, p.name, p.price FROM products p WHERE p.category_id = 3 ORDER BY p.display_order;

-- View all Dessert
-- SELECT p.id, p.name, p.price FROM products p WHERE p.category_id = 4 ORDER BY p.display_order;

-- Add new product (Kopi)
-- INSERT INTO products (category_id, name, slug, description, price, is_featured, is_available, rating, display_order) VALUES (1, 'Americano', 'americano', 'Kopi hitam dengan air panas', 20000, TRUE, TRUE, 4.8, 5);

-- Add new product (Non-Kopi)
-- INSERT INTO products (category_id, name, slug, description, price, is_featured, is_available, rating, display_order) VALUES (2, 'Iced Tea', 'iced-tea', 'Teh dingin segar', 18000, TRUE, TRUE, 4.6, 8);

-- Add new product (Makanan)
-- INSERT INTO products (category_id, name, slug, description, price, is_featured, is_available, rating, display_order) VALUES (3, 'Lumpia Goreng', 'lumpia-goreng', 'Lumpia crispy dengan isian daging', 14000, TRUE, TRUE, 4.7, 25);

-- Add new product (Dessert)
-- INSERT INTO products (category_id, name, slug, description, price, is_featured, is_available, rating, display_order) VALUES (4, 'Cheesecake', 'cheesecake', 'Kue keju premium', 38000, TRUE, TRUE, 4.9, 25);

-- Update price
-- UPDATE products SET price = 25000 WHERE slug = 'cappuccino';

-- Update rating
-- UPDATE products SET rating = 4.9 WHERE slug = 'ayam-sambel-matah';

-- Update description
-- UPDATE products SET description = 'Deskripsi baru di sini' WHERE slug = 'cappuccino';

-- Make featured
-- UPDATE products SET is_featured = TRUE WHERE slug = 'sandwich-club';

-- Make not featured
-- UPDATE products SET is_featured = FALSE WHERE slug = 'french-fries';

-- Mark unavailable
-- UPDATE products SET is_available = FALSE WHERE slug = 'mendoan';

-- Mark available again
-- UPDATE products SET is_available = TRUE WHERE slug = 'mendoan';

-- Delete product
-- DELETE FROM products WHERE slug = 'nama-menu';

-- Search product by name
-- SELECT * FROM products WHERE name LIKE '%Ayam%' ORDER BY price;

-- View featured products
-- SELECT p.id, p.name, p.price, c.name as category FROM products p JOIN categories c ON p.category_id = c.id WHERE p.is_featured = TRUE ORDER BY p.display_order;

-- View unavailable products
-- SELECT p.id, p.name, p.price, c.name as category FROM products p JOIN categories c ON p.category_id = c.id WHERE p.is_available = FALSE;

-- View products by price range
-- SELECT * FROM products WHERE price BETWEEN 15000 AND 25000 ORDER BY price;

-- Count total products by category
-- SELECT COUNT(*) as total_menu, SUM(CASE WHEN category_id = 1 THEN 1 ELSE 0 END) as kopi, SUM(CASE WHEN category_id = 2 THEN 1 ELSE 0 END) as non_kopi, SUM(CASE WHEN category_id = 3 THEN 1 ELSE 0 END) as makanan, SUM(CASE WHEN category_id = 4 THEN 1 ELSE 0 END) as dessert FROM products;
