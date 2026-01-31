<?php
/**
 * Admin Controller
 */

class AdminController extends Controller {

    public function login() {
        if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
            $this->redirect('/admin/dashboard');
            return;
        }

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $this->post('username');
            $password = $this->post('password');

            $adminModel = new Admin();
            $admin = $adminModel->authenticate($username, $password);

            if ($admin) {
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];
                $_SESSION['admin_name'] = $admin['full_name'];
                $_SESSION['admin_role'] = $admin['role'];

                $adminModel->logActivity($admin['id'], 'login', 'Admin logged in');

                $this->redirect('/admin/dashboard');
                return;
            } else {
                $error = 'Invalid username or password';
            }
        }

        $data = [
            'pageTitle' => 'Admin Login - Sevens Gold',
            'error' => $error,
            'csrf_token' => $this->generateCSRF()
        ];

        include __DIR__ . '/../views/admin/login.php';
    }

    public function logout() {
        if (isset($_SESSION['admin_id'])) {
            $adminModel = new Admin();
            $adminModel->logActivity($_SESSION['admin_id'], 'logout', 'Admin logged out');
        }

        session_destroy();
        $this->redirect('/admin/login');
    }

    public function dashboard() {
        $this->requireAuth();

        $productModel = new Product();
        $enquiryModel = new Enquiry();
        $goldRateModel = new GoldRate();

        // Dashboard statistics
        $stats = [
            'total_products' => $productModel->count([]),
            'new_enquiries' => $enquiryModel->getNewCount(),
            'total_enquiries' => $enquiryModel->count([]),
            'pending_appointments' => $enquiryModel->count(['type' => 'appointment', 'status' => 'new'])
        ];

        $data = [
            'pageTitle' => 'Dashboard - Admin Panel',
            'stats' => $stats,
            'recentEnquiries' => $enquiryModel->getRecent(10),
            'goldRate' => $goldRateModel->getCurrent(),
            'csrf_token' => $this->generateCSRF()
        ];

        $this->renderAdmin('admin/dashboard', $data);
    }

    // Product Management
    public function products() {
        $this->requireAuth();

        $productModel = new Product();
        $categoryModel = new Category();

        $page = max(1, (int)$this->get('page', 1));
        $limit = 20;
        $offset = ($page - 1) * $limit;

        $data = [
            'pageTitle' => 'Manage Products - Admin Panel',
            'products' => $productModel->getAll([], $limit, $offset),
            'categories' => $categoryModel->getAll(false),
            'totalProducts' => $productModel->count([]),
            'currentPage' => $page,
            'csrf_token' => $this->generateCSRF()
        ];

        $this->renderAdmin('admin/products', $data);
    }

    public function productForm($id = null) {
        $this->requireAuth();

        $productModel = new Product();
        $categoryModel = new Category();

        $product = $id ? $productModel->getById($id) : null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCSRF();

            $productData = [
                'category_id' => $this->post('category_id'),
                'name' => $this->post('name'),
                'slug' => $this->createSlug($this->post('name')),
                'sku' => $this->post('sku'),
                'description' => $this->post('description'),
                'short_description' => $this->post('short_description'),
                'metal_type' => $this->post('metal_type'),
                'weight' => $this->post('weight'),
                'price' => $this->post('price'),
                'making_charges' => $this->post('making_charges'),
                'stone_charges' => $this->post('stone_charges'),
                'is_featured' => $this->post('is_featured') ? 1 : 0,
                'is_new_arrival' => $this->post('is_new_arrival') ? 1 : 0,
                'is_bestseller' => $this->post('is_bestseller') ? 1 : 0,
                'is_bridal' => $this->post('is_bridal') ? 1 : 0,
                'occasion' => $this->post('occasion'),
                'gender' => $this->post('gender'),
                'stock_status' => $this->post('stock_status'),
                'meta_title' => $this->post('meta_title'),
                'meta_description' => $this->post('meta_description'),
                'is_active' => $this->post('is_active') ? 1 : 0
            ];

            // Handle main image upload
            if (!empty($_FILES['main_image']['name'])) {
                $result = $this->uploadFile($_FILES['main_image'], PRODUCTS_PATH);
                if ($result['success']) {
                    $productData['main_image'] = $result['filename'];
                }
            }

            try {
                if ($id) {
                    $productModel->update($id, $productData);
                    $_SESSION['flash_message'] = 'Product updated successfully';
                } else {
                    $productModel->create($productData);
                    $_SESSION['flash_message'] = 'Product created successfully';
                }
                $this->redirect('/admin/products');
            } catch (Exception $e) {
                $error = 'Error saving product: ' . $e->getMessage();
            }
        }

        $data = [
            'pageTitle' => ($id ? 'Edit' : 'Add') . ' Product - Admin Panel',
            'product' => $product,
            'categories' => $categoryModel->getAll(false),
            'error' => $error ?? null,
            'csrf_token' => $this->generateCSRF()
        ];

        $this->renderAdmin('admin/product-form', $data);
    }

    public function deleteProduct($id) {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productModel = new Product();
            $productModel->delete($id);
            $_SESSION['flash_message'] = 'Product deleted successfully';
        }

        $this->redirect('/admin/products');
    }

    // Banner Management
    public function banners() {
        $this->requireAuth();

        $bannerModel = new Banner();

        $data = [
            'pageTitle' => 'Manage Banners - Admin Panel',
            'banners' => $bannerModel->getAllAdmin(),
            'csrf_token' => $this->generateCSRF()
        ];

        $this->renderAdmin('admin/banners', $data);
    }

    // Gold Rate Management
    public function goldRates() {
        $this->requireAuth();

        $goldRateModel = new GoldRate();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCSRF();

            $rateData = [
                'gold_22k' => $this->post('gold_22k'),
                'gold_24k' => $this->post('gold_24k'),
                'gold_18k' => $this->post('gold_18k'),
                'silver' => $this->post('silver')
            ];

            $goldRateModel->updateRate($rateData);
            $_SESSION['flash_message'] = 'Gold rates updated successfully';
            $this->redirect('/admin/gold-rates');
        }

        $data = [
            'pageTitle' => 'Gold Rates - Admin Panel',
            'currentRate' => $goldRateModel->getCurrent(),
            'rateHistory' => $goldRateModel->getHistory(30),
            'csrf_token' => $this->generateCSRF()
        ];

        $this->renderAdmin('admin/gold-rates', $data);
    }

    // Enquiry Management
    public function enquiries() {
        $this->requireAuth();

        $enquiryModel = new Enquiry();

        $filters = [
            'type' => $this->get('type'),
            'status' => $this->get('status')
        ];

        $data = [
            'pageTitle' => 'Enquiries - Admin Panel',
            'enquiries' => $enquiryModel->getAll($filters),
            'filters' => $filters,
            'csrf_token' => $this->generateCSRF()
        ];

        $this->renderAdmin('admin/enquiries', $data);
    }

    public function updateEnquiryStatus($id) {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCSRF();

            $enquiryModel = new Enquiry();
            $enquiryModel->updateStatus($id, $this->post('status'), $this->post('admin_notes'));
            $_SESSION['flash_message'] = 'Enquiry updated successfully';
        }

        $this->redirect('/admin/enquiries');
    }

    // Settings
    public function settings() {
        $this->requireAuth();

        $settingModel = new Setting();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCSRF();

            $settingsData = [
                'site_name' => $this->post('site_name'),
                'site_tagline' => $this->post('site_tagline'),
                'site_email' => $this->post('site_email'),
                'site_phone' => $this->post('site_phone'),
                'site_whatsapp' => $this->post('site_whatsapp'),
                'site_address' => $this->post('site_address'),
                'working_hours' => $this->post('working_hours'),
                'facebook_url' => $this->post('facebook_url'),
                'instagram_url' => $this->post('instagram_url'),
                'youtube_url' => $this->post('youtube_url'),
                'google_maps_embed' => $this->post('google_maps_embed'),
                'festive_theme' => $this->post('festive_theme')
            ];

            $settingModel->updateMultiple($settingsData);
            $_SESSION['flash_message'] = 'Settings updated successfully';
            $this->redirect('/admin/settings');
        }

        $data = [
            'pageTitle' => 'Settings - Admin Panel',
            'settings' => $settingModel->getAll(),
            'csrf_token' => $this->generateCSRF()
        ];

        $this->renderAdmin('admin/settings', $data);
    }

    // SEO Meta Tags
    public function seoMeta() {
        $this->requireAuth();

        $seoData = $this->db->fetchAll("SELECT * FROM seo_meta ORDER BY page_identifier");

        $data = [
            'pageTitle' => 'SEO Meta Tags - Admin Panel',
            'seoData' => $seoData,
            'csrf_token' => $this->generateCSRF()
        ];

        $this->renderAdmin('admin/seo-meta', $data);
    }

    // Export Data
    public function exportEnquiries() {
        $this->requireAuth();

        $enquiryModel = new Enquiry();
        $enquiries = $enquiryModel->getAll();

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="enquiries_' . date('Y-m-d') . '.csv"');

        $output = fopen('php://output', 'w');
        fputcsv($output, ['ID', 'Type', 'Name', 'Email', 'Phone', 'Message', 'Status', 'Created At']);

        foreach ($enquiries as $enquiry) {
            fputcsv($output, [
                $enquiry['id'],
                $enquiry['type'],
                $enquiry['name'],
                $enquiry['email'],
                $enquiry['phone'],
                $enquiry['message'],
                $enquiry['status'],
                $enquiry['created_at']
            ]);
        }

        fclose($output);
        exit;
    }

    // Helper: Create URL slug
    private function createSlug($text) {
        $text = preg_replace('~[^\pL\d]+~u', '-', $text);
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
        $text = preg_replace('~[^-\w]+~', '', $text);
        $text = trim($text, '-');
        $text = preg_replace('~-+~', '-', $text);
        $text = strtolower($text);
        return $text ?: 'n-a';
    }
}
