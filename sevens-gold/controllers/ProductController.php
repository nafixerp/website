<?php
/**
 * Product Controller
 */

class ProductController extends Controller {
    
    public function collections() {
        $productModel = new Product();
        $categoryModel = new Category();
        
        $page = max(1, (int)$this->get('page', 1));
        $limit = ITEMS_PER_PAGE;
        $offset = ($page - 1) * $limit;
        
        $filters = [
            'metal_type' => $this->get('metal'),
            'gender' => $this->get('gender'),
            'sort' => $this->get('sort', 'newest')
        ];
        
        $data = [
            'pageTitle' => 'Jewelry Collections - Sevens Gold',
            'seo' => $this->getSeoMeta('collections'),
            'products' => $productModel->getAll($filters, $limit, $offset),
            'totalProducts' => $productModel->count($filters),
            'categories' => $categoryModel->getWithProductCount(),
            'currentPage' => $page,
            'filters' => $filters
        ];
        
        $this->render('pages/collections', $data);
    }
    
    public function category($slug) {
        $productModel = new Product();
        $categoryModel = new Category();
        
        $category = $categoryModel->getBySlug($slug);
        if (!$category) {
            header('Location: ' . SITE_URL . '/collections');
            exit;
        }
        
        $page = max(1, (int)$this->get('page', 1));
        $limit = ITEMS_PER_PAGE;
        $offset = ($page - 1) * $limit;
        
        $filters = [
            'category_slug' => $slug,
            'metal_type' => $this->get('metal'),
            'sort' => $this->get('sort', 'newest')
        ];
        
        $data = [
            'pageTitle' => $category['name'] . ' - Sevens Gold',
            'category' => $category,
            'products' => $productModel->getAll($filters, $limit, $offset),
            'totalProducts' => $productModel->count(['category_id' => $category['id']]),
            'categories' => $categoryModel->getWithProductCount(),
            'currentPage' => $page,
            'filters' => $filters
        ];
        
        $this->render('pages/category', $data);
    }
    
    public function detail($slug) {
        $productModel = new Product();
        
        $product = $productModel->getBySlug($slug);
        if (!$product) {
            header('Location: ' . SITE_URL . '/collections');
            exit;
        }
        
        $productModel->incrementViewCount($product['id']);
        
        $data = [
            'pageTitle' => $product['name'] . ' - Sevens Gold',
            'product' => $product,
            'relatedProducts' => $productModel->getRelated($product['id'], $product['category_id'], 4),
            'images360' => json_decode($product['images_360'] ?? '[]', true),
            'galleryImages' => json_decode($product['gallery_images'] ?? '[]', true)
        ];
        
        $this->render('pages/product-detail', $data);
    }
    
    public function bridal() {
        $productModel = new Product();
        
        $data = [
            'pageTitle' => 'Bridal Jewelry Collections - Sevens Gold',
            'seo' => $this->getSeoMeta('bridal'),
            'products' => $productModel->getBridal(24),
            'testimonials' => $this->db->fetchAll("SELECT * FROM testimonials WHERE occasion = 'Wedding' AND is_approved = 1 ORDER BY created_at DESC LIMIT 6")
        ];
        
        $this->render('pages/bridal', $data);
    }
    
    public function search() {
        $productModel = new Product();
        $query = $this->get('q', '');
        
        $data = [
            'pageTitle' => 'Search Results - Sevens Gold',
            'query' => $query,
            'products' => $query ? $productModel->search($query) : []
        ];
        
        $this->render('pages/search', $data);
    }
}
