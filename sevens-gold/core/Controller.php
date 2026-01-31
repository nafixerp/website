<?php
/**
 * Base Controller Class
 */

class Controller {
    protected $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    protected function render($view, $data = []) {
        extract($data);
        $settings = $this->getSettings();
        $goldRate = $this->getCurrentGoldRate();
        ob_start();
        include __DIR__ . '/../views/' . $view . '.php';
        $content = ob_get_clean();
        include __DIR__ . '/../views/layouts/main.php';
    }

    protected function renderAdmin($view, $data = []) {
        extract($data);
        ob_start();
        include __DIR__ . '/../views/' . $view . '.php';
        $content = ob_get_clean();
        include __DIR__ . '/../views/layouts/admin.php';
    }

    protected function json($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function redirect($url) {
        header('Location: ' . SITE_URL . $url);
        exit;
    }

    protected function get($key, $default = null) {
        return isset($_GET[$key]) ? $this->sanitize($_GET[$key]) : $default;
    }

    protected function post($key, $default = null) {
        return isset($_POST[$key]) ? $this->sanitize($_POST[$key]) : $default;
    }

    protected function sanitize($input) {
        if (is_array($input)) {
            return array_map([$this, 'sanitize'], $input);
        }
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }

    protected function requireAuth() {
        if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
            $this->redirect('/admin/login');
            exit;
        }
    }

    protected function generateCSRF() {
        if (!isset($_SESSION[CSRF_TOKEN_NAME])) {
            $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
        }
        return $_SESSION[CSRF_TOKEN_NAME];
    }

    protected function validateCSRF() {
        $token = $this->post(CSRF_TOKEN_NAME);
        if (!$token || !isset($_SESSION[CSRF_TOKEN_NAME]) || $token !== $_SESSION[CSRF_TOKEN_NAME]) {
            throw new Exception('Invalid CSRF token');
        }
    }

    protected function uploadFile($file, $destination, $allowedTypes = null) {
        $allowedTypes = $allowedTypes ?? ALLOWED_IMAGE_TYPES;
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['success' => false, 'error' => 'Upload error'];
        }
        if ($file['size'] > MAX_UPLOAD_SIZE) {
            return ['success' => false, 'error' => 'File too large'];
        }
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedTypes)) {
            return ['success' => false, 'error' => 'Invalid file type'];
        }
        $filename = uniqid() . '_' . time() . '.' . $ext;
        $filepath = $destination . '/' . $filename;
        if (!is_dir($destination)) {
            mkdir($destination, 0755, true);
        }
        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            return ['success' => true, 'filename' => $filename, 'path' => $filepath];
        }
        return ['success' => false, 'error' => 'Failed to move file'];
    }

    protected function getSettings() {
        static $settings = null;
        if ($settings === null) {
            $rows = $this->db->fetchAll("SELECT setting_key, setting_value FROM settings");
            $settings = [];
            foreach ($rows as $row) {
                $settings[$row['setting_key']] = $row['setting_value'];
            }
        }
        return $settings;
    }

    protected function getCurrentGoldRate() {
        return $this->db->fetch("SELECT * FROM gold_rates WHERE is_current = 1 ORDER BY rate_date DESC LIMIT 1");
    }

    protected function getSeoMeta($pageIdentifier) {
        return $this->db->fetch("SELECT * FROM seo_meta WHERE page_identifier = :page", ['page' => $pageIdentifier]);
    }
}
