-- ============================================================================
-- Basket Bazaar Official Supermarket Website - MySQL Database Schema & Seed
-- Group 59 | EER4189 Software Design in Group | Open University of Sri Lanka
-- 10 Tables: customer, admin, category, product, promotion, cart, cartitem,
--            order, orderitem, inquiry
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `basket_bazar`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `basket_bazar`;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `orderitem`;
DROP TABLE IF EXISTS `order`;
DROP TABLE IF EXISTS `cartitem`;
DROP TABLE IF EXISTS `cart`;
DROP TABLE IF EXISTS `promotion`;
DROP TABLE IF EXISTS `product`;
DROP TABLE IF EXISTS `category`;
DROP TABLE IF EXISTS `inquiry`;
DROP TABLE IF EXISTS `admin`;
DROP TABLE IF EXISTS `customer`;

SET FOREIGN_KEY_CHECKS = 1;

-- 1. Customer table (FR01, FR02, NFR04)
CREATE TABLE `customer` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `email` VARCHAR(160) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `address` VARCHAR(255) NOT NULL DEFAULT '',
  `city` VARCHAR(60) NOT NULL DEFAULT 'Akkaraipattu',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_customer_email` (`email`),
  UNIQUE KEY `uq_customer_phone` (`phone`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Admin table (FR16, NFR04)
CREATE TABLE `admin` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(80) NOT NULL,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(160) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` VARCHAR(40) NOT NULL DEFAULT 'admin',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_admin_username` (`username`),
  UNIQUE KEY `uq_admin_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Category table (FR03, FR18)
CREATE TABLE `category` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(100) NOT NULL,
  `image_url` VARCHAR(255) NOT NULL DEFAULT '',
  `description` VARCHAR(255) NOT NULL DEFAULT '',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_category_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Product table (FR03, FR04, FR05, FR17, FR19)
CREATE TABLE `product` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` INT UNSIGNED NOT NULL,
  `name` VARCHAR(150) NOT NULL,
  `subtitle` VARCHAR(120) NOT NULL DEFAULT '',
  `description` TEXT NOT NULL,
  `price` DECIMAL(10, 2) NOT NULL,
  `stock` INT NOT NULL DEFAULT 0,
  `image_url` VARCHAR(255) NOT NULL DEFAULT '',
  `is_available` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_product_category` (`category_id`),
  CONSTRAINT `fk_product_category`
    FOREIGN KEY (`category_id`) REFERENCES `category` (`id`)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Promotion table (FR06, FR20)
CREATE TABLE `promotion` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `offer_name` VARCHAR(120) NOT NULL,
  `product_id` INT UNSIGNED NULL,
  `discount_percent` DECIMAL(5, 2) NOT NULL,
  `valid_from` DATE NOT NULL,
  `valid_to` DATE NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_promotion_product` (`product_id`),
  CONSTRAINT `fk_promotion_product`
    FOREIGN KEY (`product_id`) REFERENCES `product` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Cart table (FR07, FR08)
CREATE TABLE `cart` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `customer_id` INT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_cart_customer` (`customer_id`),
  CONSTRAINT `fk_cart_customer`
    FOREIGN KEY (`customer_id`) REFERENCES `customer` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. CartItem table (FR07, FR08)
CREATE TABLE `cartitem` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cart_id` INT UNSIGNED NOT NULL,
  `product_id` INT UNSIGNED NOT NULL,
  `quantity` INT NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_cartitem_cart_product` (`cart_id`, `product_id`),
  KEY `idx_cartitem_product` (`product_id`),
  CONSTRAINT `fk_cartitem_cart`
    FOREIGN KEY (`cart_id`) REFERENCES `cart` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_cartitem_product`
    FOREIGN KEY (`product_id`) REFERENCES `product` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Order table (FR09, FR10, FR11, FR12, FR21)
CREATE TABLE `order` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_code` VARCHAR(20) NOT NULL,
  `customer_id` INT UNSIGNED NOT NULL,
  `full_name` VARCHAR(120) NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `address` VARCHAR(255) NOT NULL,
  `city` VARCHAR(60) NOT NULL,
  `payment_method` VARCHAR(30) NOT NULL DEFAULT 'COD',
  `subtotal` DECIMAL(10, 2) NOT NULL,
  `delivery_fee` DECIMAL(10, 2) NOT NULL DEFAULT 100.00,
  `total` DECIMAL(10, 2) NOT NULL,
  `status` ENUM('Pending', 'Out for Delivery', 'Shipped', 'Delivered', 'Cancelled') NOT NULL DEFAULT 'Pending',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_order_code` (`order_code`),
  KEY `idx_order_customer` (`customer_id`),
  CONSTRAINT `fk_order_customer`
    FOREIGN KEY (`customer_id`) REFERENCES `customer` (`id`)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. OrderItem table (FR11, FR12)
CREATE TABLE `orderitem` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` INT UNSIGNED NOT NULL,
  `product_id` INT UNSIGNED NOT NULL,
  `product_name` VARCHAR(150) NOT NULL,
  `unit_price` DECIMAL(10, 2) NOT NULL,
  `quantity` INT NOT NULL,
  `line_total` DECIMAL(10, 2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_orderitem_order` (`order_id`),
  KEY `idx_orderitem_product` (`product_id`),
  CONSTRAINT `fk_orderitem_order`
    FOREIGN KEY (`order_id`) REFERENCES `order` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_orderitem_product`
    FOREIGN KEY (`product_id`) REFERENCES `product` (`id`)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. Inquiry table (FR15, FR22)
CREATE TABLE `inquiry` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `address` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `message` TEXT NOT NULL,
  `admin_response` TEXT NULL,
  `status` ENUM('Pending', 'Resolved') NOT NULL DEFAULT 'Pending',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `responded_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- Seed Data
-- ============================================================================

-- Demo Admin Account: username = admin, password = password
INSERT INTO `admin` (`id`, `username`, `name`, `email`, `password_hash`, `role`) VALUES
(1, 'admin', 'Basket Bazaar Manager', 'admin@basketbazaar.lk', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Demo Customers (password = password for all seeded demo accounts)
INSERT INTO `customer` (`id`, `name`, `phone`, `email`, `password_hash`, `address`, `city`) VALUES
(1, 'Fernando', '0771234567', 'fernando@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '42 Main Street', 'Akkaraipattu'),
(2, 'Ashna', '0772345678', 'ashna@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '18 Mosque Road', 'Addalaichenai'),
(3, 'Kavya', '0773456789', 'kavya@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '07 Beach Road', 'Palamunai'),
(4, 'Risvy', '0774567890', 'risvy@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '55 Pottuvil Road', 'Akkaraipattu');

-- Categories (matching Home page Shop By Category wireframe)
INSERT INTO `category` (`id`, `name`, `slug`, `image_url`, `description`) VALUES
(1, 'Groceries', 'groceries', '/images/categories/groceries.svg', 'Everyday grains, tea, spices, rice, and pantry staples'),
(2, 'Fruits & Veg', 'fruits-veg', '/images/categories/fruits-veg.svg', 'Fresh local and imported fruits and vegetables'),
(3, 'Beverages', 'beverages', '/images/categories/beverages.svg', 'Soft drinks, juices, tea, coffee, and bottled water'),
(4, 'Household', 'household', '/images/categories/household.svg', 'Cleaning supplies, kitchen essentials, and home care'),
(5, 'Personal Care', 'personal-care', '/images/categories/personal-care.svg', 'Soaps, shampoos, skincare, and hygiene products'),
(6, 'Snacks', 'snacks', '/images/categories/snacks.svg', 'Chocolates, biscuits, crisps, and bakery treats'),
(7, 'Dairy & Eggs', 'dairy-eggs', '/images/categories/dairy-eggs.svg', 'Fresh milk, cheese, yoghurt, butter, and farm eggs');

-- Products (matching Category Page, Product Details, Special Offers, and Admin Manage Products wireframes)
INSERT INTO `product` (`id`, `category_id`, `name`, `subtitle`, `description`, `price`, `stock`, `image_url`, `is_available`) VALUES
-- Fruits & Veg (9 items matching Category Page wireframe)
(1, 2, 'Apple', 'Apple - Red', 'Sweet, Juicy apple, Picked fresh', 150.00, 75, '/images/products/apple.svg', 1),
(2, 2, 'Orange', 'Fresh Valencia Orange', 'Sweet citrus oranges rich in Vitamin C, hand-picked daily.', 120.00, 90, '/images/products/orange.svg', 1),
(3, 2, 'Pomegranate', 'Ruby Pomegranate', 'Juicy ruby-red pomegranates packed with antioxidants.', 600.00, 40, '/images/products/pomegranate.svg', 1),
(4, 2, 'Dragon Fruit', 'Fresh Dragon Fruit', 'Vibrant tropical dragon fruit with refreshing sweet pulp.', 500.00, 30, '/images/products/dragon-fruit.svg', 1),
(5, 2, 'Watermelon', 'Sweet Red Watermelon', 'Crisp, hydrating red watermelon ideal for warm Akkaraipattu days.', 130.00, 52, '/images/products/watermelon.svg', 1),
(6, 2, 'Grapes', 'Black Seedless Grapes', 'Sweet seedless grapes, chilled and ready to serve.', 1100.00, 28, '/images/products/grapes.svg', 1),
(7, 2, 'Pineapple', 'Sweet Sri Lankan Pineapple', 'Aromatic golden pineapple, ripe and naturally sweet.', 450.00, 36, '/images/products/pineapple.svg', 1),
(8, 2, 'Pears', 'Green Juicy Pears', 'Crisp and tender green pears, great for snacking.', 550.00, 32, '/images/products/pears.svg', 1),
(9, 2, 'Mango', 'Karthakolomban Mango', 'Richly fragrant ripe local mangoes.', 350.00, 60, '/images/products/mango.svg', 1),

-- Special Offers & Admin Manage Products items
(10, 7, 'Ambewala Milk', '1L UHT Fresh Milk', 'Pure Ambewela full cream fresh milk, 1 Litre pack.', 600.00, 86, '/images/products/ambewala-milk.svg', 1),
(11, 1, 'Watawala Tea', 'Watawala Kahata 400g', 'Rich Ceylon black tea blend for a refreshing morning cup.', 610.00, 70, '/images/products/watawala-tea.svg', 1),
(12, 1, 'Kiri Samba Rice 5kg', 'Premium Kiri Samba', 'Aromatic Sri Lankan Kiri Samba rice, 5kg family pack.', 1450.00, 120, '/images/products/rice.svg', 1),
(13, 7, 'Fresh Milk 1L', 'Daily Dairy Milk', 'Farm-fresh pasteurized milk 1L bottle.', 380.00, 86, '/images/products/fresh-milk.svg', 1),
(14, 1, 'Ambul Bananas 1Kg', 'Fresh Farm Bananas', 'Naturally ripened sweet Ambul bananas, 1Kg bunch.', 290.00, 45, '/images/products/bananas.svg', 1),
(15, 1, 'Tomatoes 500g', 'Ripe Red Tomatoes', 'Fresh garden tomatoes for curries and salads, 500g pack.', 220.00, 64, '/images/products/tomatoes.svg', 1),
(16, 6, 'Sandwich Bread', 'Soft White Loaf', 'Freshly baked soft sandwich bread loaf.', 190.00, 38, '/images/products/bread.svg', 1),
(17, 6, 'Chocolate', 'Dark Milk Chocolate Bar', 'Smooth creamy chocolate bar for everyday treats.', 200.00, 95, '/images/products/chocolate.svg', 1),
(18, 3, 'Orange Juice 1L', '100% Citrus Blend', 'Chilled refreshing orange fruit drink, 1L.', 480.00, 50, '/images/products/beverage.svg', 1),
(19, 4, 'Dishwash Liquid 500ml', 'Lemon Fresh Clean', 'Concentrated grease-cutting dishwashing liquid.', 360.00, 55, '/images/products/household.svg', 1),
(20, 5, 'Herbal Care Soap', '3-Pack Bath Soap', 'Gentle moisturizing herbal bath soap pack of 3.', 420.00, 65, '/images/products/personal-care.svg', 1);

-- Promotions (matching Home Special Offers + Admin Manage Offers wireframe)
INSERT INTO `promotion` (`id`, `offer_name`, `product_id`, `discount_percent`, `valid_from`, `valid_to`, `is_active`) VALUES
(1, 'Ambewala Milk Offer', 10, 10.00, '2026-06-01', '2026-12-31', 1),
(2, 'Watawala Tea Offer', 11, 10.00, '2026-06-01', '2026-12-31', 1),
(3, 'Watermelon Flash Offer', 5, 20.00, '2026-06-01', '2026-12-31', 1),
(4, 'Summer Fresh', 1, 10.00, '2026-06-01', '2026-12-31', 1),
(5, 'Weekend Sale', 12, 15.00, '2026-07-15', '2026-12-31', 1),
(6, 'Mega Sale', 18, 25.00, '2026-08-05', '2026-12-31', 1),
(7, 'Combo Offer', 16, 20.00, '2026-09-15', '2026-12-31', 1),
(8, 'Anniversary Sale', 19, 50.00, '2026-10-20', '2026-12-31', 1),
(9, 'Student Offer', 17, 75.00, '2026-12-15', '2027-01-31', 1);

-- Sample Orders (matching Admin Dashboard Recent Orders wireframe + #0032 reference)
INSERT INTO `order` (`id`, `order_code`, `customer_id`, `full_name`, `phone`, `address`, `city`, `payment_method`, `subtotal`, `delivery_fee`, `total`, `status`) VALUES
(1, '#0032', 1, 'Fernando', '0771234567', '42 Main Street', 'Akkaraipattu', 'COD', 350.00, 100.00, 450.00, 'Delivered'),
(2, '#0123', 1, 'Fernando', '0771234567', '42 Main Street', 'Akkaraipattu', 'COD', 400.00, 100.00, 500.00, 'Pending'),
(3, '#0125', 2, 'Ashna', '0772345678', '18 Mosque Road', 'Addalaichenai', 'COD', 150.00, 100.00, 250.00, 'Shipped'),
(4, '#0128', 3, 'Kavya', '0773456789', '07 Beach Road', 'Palamunai', 'COD', 530.00, 100.00, 630.00, 'Delivered'),
(5, '#0129', 4, 'Risvy', '0774567890', '55 Pottuvil Road', 'Akkaraipattu', 'COD', 480.00, 100.00, 580.00, 'Pending');

INSERT INTO `orderitem` (`order_id`, `product_id`, `product_name`, `unit_price`, `quantity`, `line_total`) VALUES
(1, 1, 'Apple', 150.00, 1, 150.00),
(1, 17, 'Chocolate', 200.00, 1, 200.00),
(2, 17, 'Chocolate', 200.00, 2, 400.00),
(3, 1, 'Apple', 150.00, 1, 150.00),
(4, 15, 'Tomatoes 500g', 220.00, 1, 220.00),
(4, 14, 'Ambul Bananas 1Kg', 290.00, 1, 290.00),
(5, 18, 'Orange Juice 1L', 480.00, 1, 480.00);

-- Sample Customer Inquiries
INSERT INTO `inquiry` (`id`, `name`, `address`, `phone`, `message`, `admin_response`, `status`) VALUES
(1, 'Amina Farook', '12 College Road, Akkaraipattu', '0778899001', 'Do you deliver fresh vegetables to Addalaichenai in the evening?', 'Yes! We deliver daily from 7am to 12am across Akkaraipattu, Addalaichenai, and Palamunai.', 'Resolved'),
(2, 'Sajith Kumar', '24 Main Road, Palamunai', '0765544332', 'Can I order 10kg Kiri Samba rice bags for a family event?', NULL, 'Pending');
