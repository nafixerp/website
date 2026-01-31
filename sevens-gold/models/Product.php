<?php
class Product {
    private $db;
    private $table = 'products';

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getById($id) {
        $sql = "SELECT p.*, c.name as category_name, c.slug as category_slug FROM {$this->table} p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = :id";
        return $this->db->fetch($sql, ['id' => $id]);
    }

    public function getBySlug($slug) {
        $sql = "SELECT p.*, c.name as category_name, c.slug as category_slug FROM {$this->table} p LEFT JOIN categories c ON p.category_id = c.id WHERE p.slug = :slug AND p.is_active = 1";
        return $this->db->fetch($sql, ['slug' => $slug]);
    }

    public function getAll($filters = [], $limit = 12, $offset = 0) {
        $where = ['p.is_active = 1'];
        $params = [];
        if (!empty($filters['category_id'])) { $where[] = 'p.category_id = :category_id'; $params['category_id'] = $filters['category_id']; }
        if (!empty($filters['category_slug'])) { $where[] = 'c.slug = :category_slug'; $params['category_slug'] = $filters['category_slug']; }
        if (!empty($filters['metal_type'])) { $where[] = 'p.metal_type = :metal_type'; $params['metal_type'] = $filters['metal_type']; }
        if (!empty($filters['gender'])) { $where[] = 'p.gender = :gender'; $params['gender'] = $filters['gender']; }
        if (!empty($filters['is_featured'])) { $where[] = 'p.is_featured = 1'; }
        if (!empty($filters['is_bridal'])) { $where[] = 'p.is_bridal = 1'; }
        if (!empty($filters['is_new_arrival'])) { $where[] = 'p.is_new_arrival = 1'; }
        if (!empty($filters['search'])) { $where[] = '(p.name LIKE :search OR p.description LIKE :search)'; $params['search'] = '%' . $filters['search'] . '%'; }
        $whereClause = implode(' AND ', $where);
        $orderBy = 'p.created_at DESC';
        if (!empty($filters['sort'])) {
            switch ($filters['sort']) {
                case 'price_low': $orderBy = 'p.price ASC'; break;
                case 'price_high': $orderBy = 'p.price DESC'; break;
                case 'popular': $orderBy = 'p.view_count DESC'; break;
            }
        }
        $sql = "SELECT p.*, c.name as category_name FROM {$this->table} p LEFT JOIN categories c ON p.category_id = c.id WHERE {$whereClause} ORDER BY {$orderBy} LIMIT {$limit} OFFSET {$offset}";
        return $this->db->fetchAll($sql, $params);
    }

    public function getFeatured($limit = 8) { return $this->getAll(['is_featured' => true], $limit); }
    public function getNewArrivals($limit = 8) { return $this->getAll(['is_new_arrival' => true], $limit); }
    public function getBridal($limit = 12) { return $this->getAll(['is_bridal' => true], $limit); }
    public function getRelated($productId, $categoryId, $limit = 4) {
        $sql = "SELECT p.*, c.name as category_name FROM {$this->table} p LEFT JOIN categories c ON p.category_id = c.id WHERE p.category_id = :category_id AND p.id != :product_id AND p.is_active = 1 ORDER BY RAND() LIMIT {$limit}";
        return $this->db->fetchAll($sql, ['category_id' => $categoryId, 'product_id' => $productId]);
    }
    public function count($filters = []) { return $this->db->count($this->table, 'is_active = 1'); }
    public function incrementViewCount($id) { $this->db->query("UPDATE {$this->table} SET view_count = view_count + 1 WHERE id = :id", ['id' => $id]); }
    public function create($data) { return $this->db->insert($this->table, $data); }
    public function update($id, $data) { return $this->db->update($this->table, $data, 'id = :id', ['id' => $id]); }
    public function delete($id) { return $this->db->delete($this->table, 'id = :id', ['id' => $id]); }
}
