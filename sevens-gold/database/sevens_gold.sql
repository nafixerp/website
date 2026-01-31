-- ============================================
-- Sevens Gold - Database Schema
-- Premium Jewelry Website
-- Created for XAMPP MySQL / phpMyAdmin
-- ============================================

-- Create database
CREATE DATABASE IF NOT EXISTS `sevens_gold`
DEFAULT CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE `sevens_gold`;

-- ============================================
-- Admin Users Table
-- ============================================
CREATE TABLE `admin_users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `full_name` VARCHAR(100) NOT NULL,
    `role` ENUM('super_admin', 'admin', 'editor') DEFAULT 'admin',
    `avatar` VARCHAR(255) DEFAULT NULL,
    `is_active` TINYINT(1) DEFAULT 1,
    `last_login` DATETIME DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Insert default admin user (password: admin123)
INSERT INTO `admin_users` (`username`, `email`, `password`, `full_name`, `role`) VALUES
('admin', 'admin@sevensgold.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Super Admin', 'super_admin');

-- ============================================
-- Categories Table
-- ============================================
CREATE TABLE `categories` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `slug` VARCHAR(100) NOT NULL UNIQUE,
    `description` TEXT,
    `image` VARCHAR(255) DEFAULT NULL,
    `parent_id` INT DEFAULT NULL,
    `sort_order` INT DEFAULT 0,
    `is_active` TINYINT(1) DEFAULT 1,
    `meta_title` VARCHAR(255) DEFAULT NULL,
    `meta_description` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`parent_id`) REFERENCES `categories`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Insert default categories
INSERT INTO `categories` (`name`, `slug`, `description`, `sort_order`) VALUES
('Gold Jewelry', 'gold-jewelry', 'Exquisite gold jewelry collection featuring traditional and contemporary designs', 1),
('Diamond Jewelry', 'diamond-jewelry', 'Stunning diamond pieces crafted with precision and elegance', 2),
('Bridal Collections', 'bridal-collections', 'Complete bridal jewelry sets for your special day', 3),
('Daily Wear', 'daily-wear', 'Elegant everyday jewelry for the modern woman', 4),
('Mens Jewelry', 'mens-jewelry', 'Distinguished jewelry pieces for gentlemen', 5),
('Necklaces', 'necklaces', 'Beautiful necklaces from traditional to contemporary', 6),
('Earrings', 'earrings', 'Stunning earrings for every occasion', 7),
('Rings', 'rings', 'Elegant rings including engagement and wedding bands', 8),
('Bangles & Bracelets', 'bangles-bracelets', 'Traditional bangles and modern bracelets', 9),
('Pendants', 'pendants', 'Delicate pendants with exquisite craftsmanship', 10);

-- ============================================
-- Products Table
-- ============================================
CREATE TABLE `products` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `category_id` INT NOT NULL,
    `name` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) NOT NULL UNIQUE,
    `sku` VARCHAR(50) UNIQUE,
    `description` TEXT,
    `short_description` VARCHAR(500),
    `metal_type` ENUM('gold_22k', 'gold_24k', 'gold_18k', 'diamond', 'platinum', 'silver') DEFAULT 'gold_22k',
    `weight` DECIMAL(10,3) DEFAULT NULL COMMENT 'Weight in grams',
    `price` DECIMAL(12,2) DEFAULT NULL,
    `making_charges` DECIMAL(10,2) DEFAULT NULL,
    `stone_charges` DECIMAL(10,2) DEFAULT NULL,
    `main_image` VARCHAR(255) DEFAULT NULL,
    `images_360` TEXT COMMENT 'JSON array of 360 view images',
    `gallery_images` TEXT COMMENT 'JSON array of gallery images',
    `is_featured` TINYINT(1) DEFAULT 0,
    `is_new_arrival` TINYINT(1) DEFAULT 0,
    `is_bestseller` TINYINT(1) DEFAULT 0,
    `is_bridal` TINYINT(1) DEFAULT 0,
    `occasion` VARCHAR(100) DEFAULT NULL COMMENT 'Wedding, Party, Daily, Festival',
    `gender` ENUM('women', 'men', 'unisex') DEFAULT 'women',
    `stock_status` ENUM('in_stock', 'out_of_stock', 'made_to_order') DEFAULT 'in_stock',
    `view_count` INT DEFAULT 0,
    `is_active` TINYINT(1) DEFAULT 1,
    `meta_title` VARCHAR(255) DEFAULT NULL,
    `meta_description` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE CASCADE,
    INDEX `idx_metal_type` (`metal_type`),
    INDEX `idx_featured` (`is_featured`),
    INDEX `idx_active` (`is_active`)
) ENGINE=InnoDB;

-- ============================================
-- Gold Rates Table
-- ============================================
CREATE TABLE `gold_rates` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `gold_22k` DECIMAL(10,2) NOT NULL COMMENT 'Price per gram',
    `gold_24k` DECIMAL(10,2) NOT NULL COMMENT 'Price per gram',
    `gold_18k` DECIMAL(10,2) DEFAULT NULL COMMENT 'Price per gram',
    `silver` DECIMAL(10,2) DEFAULT NULL COMMENT 'Price per gram',
    `rate_date` DATE NOT NULL,
    `is_current` TINYINT(1) DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `unique_date` (`rate_date`)
) ENGINE=InnoDB;

-- Insert sample gold rate
INSERT INTO `gold_rates` (`gold_22k`, `gold_24k`, `gold_18k`, `silver`, `rate_date`, `is_current`) VALUES
(5850.00, 6380.00, 4925.00, 78.50, CURDATE(), 1);

-- ============================================
-- Banners Table
-- ============================================
CREATE TABLE `banners` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `subtitle` VARCHAR(255) DEFAULT NULL,
    `description` TEXT,
    `image` VARCHAR(255) NOT NULL,
    `image_mobile` VARCHAR(255) DEFAULT NULL,
    `link_url` VARCHAR(255) DEFAULT NULL,
    `button_text` VARCHAR(50) DEFAULT NULL,
    `position` ENUM('hero', 'promotional', 'category', 'popup') DEFAULT 'hero',
    `sort_order` INT DEFAULT 0,
    `is_active` TINYINT(1) DEFAULT 1,
    `start_date` DATE DEFAULT NULL,
    `end_date` DATE DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- Offers & Promotions Table
-- ============================================
CREATE TABLE `offers` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `description` TEXT,
    `discount_type` ENUM('percentage', 'fixed', 'making_charges') DEFAULT 'percentage',
    `discount_value` DECIMAL(10,2) NOT NULL,
    `image` VARCHAR(255) DEFAULT NULL,
    `coupon_code` VARCHAR(50) DEFAULT NULL,
    `min_purchase` DECIMAL(12,2) DEFAULT NULL,
    `start_date` DATE NOT NULL,
    `end_date` DATE NOT NULL,
    `is_active` TINYINT(1) DEFAULT 1,
    `terms_conditions` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- Blog Posts Table
-- ============================================
CREATE TABLE `blog_posts` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) NOT NULL UNIQUE,
    `excerpt` TEXT,
    `content` LONGTEXT NOT NULL,
    `featured_image` VARCHAR(255) DEFAULT NULL,
    `author_id` INT DEFAULT NULL,
    `category` VARCHAR(100) DEFAULT NULL,
    `tags` VARCHAR(255) DEFAULT NULL,
    `view_count` INT DEFAULT 0,
    `is_published` TINYINT(1) DEFAULT 0,
    `published_at` DATETIME DEFAULT NULL,
    `meta_title` VARCHAR(255) DEFAULT NULL,
    `meta_description` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`author_id`) REFERENCES `admin_users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================
-- Enquiries Table
-- ============================================
CREATE TABLE `enquiries` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `type` ENUM('general', 'product', 'custom_design', 'bridal', 'appointment') DEFAULT 'general',
    `product_id` INT DEFAULT NULL,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    `phone` VARCHAR(20) NOT NULL,
    `message` TEXT,
    `preferred_date` DATE DEFAULT NULL,
    `preferred_time` VARCHAR(50) DEFAULT NULL,
    `budget_range` VARCHAR(100) DEFAULT NULL,
    `status` ENUM('new', 'contacted', 'in_progress', 'completed', 'closed') DEFAULT 'new',
    `admin_notes` TEXT,
    `ip_address` VARCHAR(45) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE SET NULL,
    INDEX `idx_status` (`status`),
    INDEX `idx_type` (`type`)
) ENGINE=InnoDB;

-- ============================================
-- Contact Messages Table
-- ============================================
CREATE TABLE `contact_messages` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    `phone` VARCHAR(20) DEFAULT NULL,
    `subject` VARCHAR(255) DEFAULT NULL,
    `message` TEXT NOT NULL,
    `is_read` TINYINT(1) DEFAULT 0,
    `replied_at` DATETIME DEFAULT NULL,
    `ip_address` VARCHAR(45) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- Custom Design Requests Table
-- ============================================
CREATE TABLE `custom_designs` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    `phone` VARCHAR(20) NOT NULL,
    `jewelry_type` VARCHAR(100) NOT NULL,
    `metal_preference` VARCHAR(100) DEFAULT NULL,
    `budget_range` VARCHAR(100) DEFAULT NULL,
    `description` TEXT NOT NULL,
    `reference_images` TEXT COMMENT 'JSON array of uploaded reference images',
    `occasion` VARCHAR(100) DEFAULT NULL,
    `deadline` DATE DEFAULT NULL,
    `status` ENUM('new', 'reviewing', 'designing', 'approved', 'completed', 'cancelled') DEFAULT 'new',
    `admin_notes` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- Testimonials Table
-- ============================================
CREATE TABLE `testimonials` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `location` VARCHAR(100) DEFAULT NULL,
    `photo` VARCHAR(255) DEFAULT NULL,
    `content` TEXT NOT NULL,
    `rating` TINYINT DEFAULT 5,
    `occasion` VARCHAR(100) DEFAULT NULL COMMENT 'Wedding, Anniversary, etc.',
    `is_featured` TINYINT(1) DEFAULT 0,
    `is_approved` TINYINT(1) DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- Pages (CMS) Table
-- ============================================
CREATE TABLE `pages` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) NOT NULL UNIQUE,
    `content` LONGTEXT,
    `featured_image` VARCHAR(255) DEFAULT NULL,
    `is_published` TINYINT(1) DEFAULT 1,
    `meta_title` VARCHAR(255) DEFAULT NULL,
    `meta_description` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Insert default pages
INSERT INTO `pages` (`title`, `slug`, `content`, `is_published`) VALUES
('About Us', 'about-us', '<h2>Welcome to Sevens Gold</h2><p>Established in the heart of Ernakulam, Sevens Gold has been a trusted name in fine jewelry for generations.</p>', 1),
('Privacy Policy', 'privacy-policy', '<h2>Privacy Policy</h2><p>Your privacy is important to us...</p>', 1),
('Terms & Conditions', 'terms-conditions', '<h2>Terms & Conditions</h2><p>Please read these terms carefully...</p>', 1);

-- ============================================
-- Settings Table
-- ============================================
CREATE TABLE `settings` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `setting_key` VARCHAR(100) NOT NULL UNIQUE,
    `setting_value` TEXT,
    `setting_group` VARCHAR(50) DEFAULT 'general',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Insert default settings
INSERT INTO `settings` (`setting_key`, `setting_value`, `setting_group`) VALUES
('site_name', 'Sevens Gold', 'general'),
('site_tagline', 'Crafting Elegance Since Generations', 'general'),
('site_email', 'info@sevensgold.com', 'contact'),
('site_phone', '+91 484 123 4567', 'contact'),
('site_whatsapp', '+91 98765 43210', 'contact'),
('site_address', 'MG Road, Ernakulam, Kerala 682011', 'contact'),
('working_hours', 'Mon-Sat: 10:00 AM - 8:00 PM, Sun: 11:00 AM - 6:00 PM', 'contact'),
('facebook_url', 'https://facebook.com/sevensgold', 'social'),
('instagram_url', 'https://instagram.com/sevensgold', 'social'),
('youtube_url', 'https://youtube.com/sevensgold', 'social'),
('google_maps_embed', '', 'contact'),
('google_maps_link', 'https://maps.google.com/?q=Ernakulam+Kerala', 'contact'),
('festive_theme', 'default', 'appearance'),
('maintenance_mode', '0', 'general');

-- ============================================
-- Newsletter Subscribers Table
-- ============================================
CREATE TABLE `newsletter_subscribers` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `name` VARCHAR(100) DEFAULT NULL,
    `is_active` TINYINT(1) DEFAULT 1,
    `subscribed_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `unsubscribed_at` DATETIME DEFAULT NULL
) ENGINE=InnoDB;

-- ============================================
-- Loyalty Program Table
-- ============================================
CREATE TABLE `loyalty_members` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `phone` VARCHAR(20) NOT NULL,
    `membership_id` VARCHAR(20) NOT NULL UNIQUE,
    `points` INT DEFAULT 0,
    `tier` ENUM('bronze', 'silver', 'gold', 'platinum') DEFAULT 'bronze',
    `total_purchases` DECIMAL(15,2) DEFAULT 0,
    `referral_code` VARCHAR(20) UNIQUE,
    `referred_by` INT DEFAULT NULL,
    `is_active` TINYINT(1) DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`referred_by`) REFERENCES `loyalty_members`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================
-- Activity Log Table
-- ============================================
CREATE TABLE `activity_log` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `admin_id` INT DEFAULT NULL,
    `action` VARCHAR(100) NOT NULL,
    `description` TEXT,
    `ip_address` VARCHAR(45) DEFAULT NULL,
    `user_agent` VARCHAR(255) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`admin_id`) REFERENCES `admin_users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================
-- Gallery Table (for showroom & custom designs showcase)
-- ============================================
CREATE TABLE `gallery` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `description` TEXT,
    `image` VARCHAR(255) NOT NULL,
    `category` ENUM('showroom', 'custom_designs', 'bridal', 'events', 'artisans') DEFAULT 'showroom',
    `sort_order` INT DEFAULT 0,
    `is_active` TINYINT(1) DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- SEO Meta Tags Table
-- ============================================
CREATE TABLE `seo_meta` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `page_identifier` VARCHAR(100) NOT NULL UNIQUE,
    `meta_title` VARCHAR(255) DEFAULT NULL,
    `meta_description` TEXT,
    `meta_keywords` TEXT,
    `og_title` VARCHAR(255) DEFAULT NULL,
    `og_description` TEXT,
    `og_image` VARCHAR(255) DEFAULT NULL,
    `canonical_url` VARCHAR(255) DEFAULT NULL,
    `robots` VARCHAR(100) DEFAULT 'index, follow',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Insert default SEO meta
INSERT INTO `seo_meta` (`page_identifier`, `meta_title`, `meta_description`) VALUES
('home', 'Sevens Gold - Premium Jewelry Store in Ernakulam | Gold & Diamond Jewelry', 'Discover exquisite gold and diamond jewelry at Sevens Gold, Ernakulam. Shop bridal collections, daily wear, and custom designs. Trusted jeweler since generations.'),
('collections', 'Jewelry Collections | Gold, Diamond & Bridal Jewelry | Sevens Gold', 'Explore our stunning jewelry collections featuring gold, diamond, and bridal pieces. Filter by category, metal type, and occasion.'),
('bridal', 'Bridal Jewelry Collections | Wedding Jewelry Sets | Sevens Gold', 'Find the perfect bridal jewelry for your special day. Explore our curated bridal sets, wedding lookbooks, and custom bridal designs.'),
('contact', 'Contact Sevens Gold | Visit Our Ernakulam Showroom', 'Get in touch with Sevens Gold. Visit our showroom in Ernakulam or book an appointment. WhatsApp support available.');
