<?php
/**
 * Database Configuration
 * Sevens Gold - Premium Jewelry Website
 */

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'sevens_gold');

// Site Configuration
define('SITE_NAME', 'Sevens Gold');
define('SITE_URL', 'http://localhost/sevens-gold');
define('ADMIN_EMAIL', 'admin@sevensgold.com');

// Upload paths
define('UPLOAD_PATH', __DIR__ . '/../public/uploads/');
define('PRODUCTS_PATH', __DIR__ . '/../public/images/products/');
define('BANNERS_PATH', __DIR__ . '/../public/images/banners/');

// Session timeout (in seconds)
define('SESSION_TIMEOUT', 3600);

// Pagination
define('ITEMS_PER_PAGE', 12);

// Gold Rate API (optional - can be managed manually via admin)
define('GOLD_API_ENABLED', false);
define('GOLD_API_KEY', '');
