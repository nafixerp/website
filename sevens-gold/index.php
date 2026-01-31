<?php
/**
 * Sevens Gold - Premium Jewelry Website
 * Main Entry Point
 */

// Start session
session_start();

// Load configuration
require_once __DIR__ . '/config/config.php';

// Autoload classes
spl_autoload_register(function ($class) {
    $paths = [
        __DIR__ . '/core/',
        __DIR__ . '/models/',
        __DIR__ . '/controllers/'
    ];
    
    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Initialize Router
$router = new Router();

// ================== PUBLIC ROUTES ==================

// Home Page
$router->get('/', 'Home@index');

// About Us
$router->get('/about', 'Page@about');
$router->get('/about-us', 'Page@about');

// Collections
$router->get('/collections', 'Product@collections');
$router->get('/collections/{category}', 'Product@category');
$router->get('/product/{slug}', 'Product@detail');

// Bridal Jewelry
$router->get('/bridal', 'Product@bridal');
$router->get('/bridal-jewelry', 'Product@bridal');

// Custom Design
$router->get('/custom-design', 'Page@customDesign');
$router->post('/custom-design', 'Page@submitCustomDesign');

// Offers & Promotions
$router->get('/offers', 'Page@offers');

// Contact Us / Store Locator
$router->get('/contact', 'Page@contact');
$router->get('/contact-us', 'Page@contact');
$router->post('/contact', 'Page@submitContact');

// Blog
$router->get('/blog', 'Blog@index');
$router->get('/blog/{slug}', 'Blog@post');

// Search
$router->get('/search', 'Product@search');

// API Endpoints
$router->get('/api/gold-rate', 'Api@goldRate');
$router->get('/api/products', 'Api@products');
$router->post('/api/enquiry', 'Api@submitEnquiry');
$router->post('/api/newsletter', 'Api@newsletter');

// ================== ADMIN ROUTES ==================

$router->get('/admin', function() {
    header('Location: ' . SITE_URL . '/admin/login');
    exit;
});

$router->any('/admin/login', 'Admin@login');
$router->get('/admin/logout', 'Admin@logout');
$router->get('/admin/dashboard', 'Admin@dashboard');

// Product Management
$router->get('/admin/products', 'Admin@products');
$router->any('/admin/products/add', 'Admin@productForm');
$router->any('/admin/products/edit/{id}', 'Admin@productForm');
$router->post('/admin/products/delete/{id}', 'Admin@deleteProduct');

// Banner Management
$router->get('/admin/banners', 'Admin@banners');
$router->any('/admin/banners/add', 'Admin@bannerForm');
$router->any('/admin/banners/edit/{id}', 'Admin@bannerForm');

// Gold Rates
$router->any('/admin/gold-rates', 'Admin@goldRates');

// Enquiries
$router->get('/admin/enquiries', 'Admin@enquiries');
$router->post('/admin/enquiries/update/{id}', 'Admin@updateEnquiryStatus');
$router->get('/admin/enquiries/export', 'Admin@exportEnquiries');

// Settings
$router->any('/admin/settings', 'Admin@settings');
$router->any('/admin/seo', 'Admin@seoMeta');

// 404 Handler
$router->notFound(function() {
    http_response_code(404);
    include __DIR__ . '/views/pages/404.php';
});

// Dispatch the router
$router->dispatch();
