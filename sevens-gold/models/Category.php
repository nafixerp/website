<?php
class Category {
    private $db;
    private $table = 'categories';
    public function __construct() { $this->db = Database::getInstance(); }
    public function getById($id) { return $this->db->fetch("SELECT * FROM {$this->table} WHERE id = :id", ['id' => $id]); }
    public function getBySlug($slug) { return $this->db->fetch("SELECT * FROM {$this->table} WHERE slug = :slug AND is_active = 1", ['slug' => $slug]); }
    public function getAll($activeOnly = true) { $where = $activeOnly ? 'WHERE is_active = 1' : ''; return $this->db->fetchAll("SELECT * FROM {$this->table} {$where} ORDER BY sort_order ASC, name ASC"); }
    public function getWithProductCount() { return $this->db->fetchAll("SELECT c.*, COUNT(p.id) as product_count FROM {$this->table} c LEFT JOIN products p ON c.id = p.category_id AND p.is_active = 1 WHERE c.is_active = 1 GROUP BY c.id ORDER BY c.sort_order ASC"); }
    public function create($data) { return $this->db->insert($this->table, $data); }
    public function update($id, $data) { return $this->db->update($this->table, $data, 'id = :id', ['id' => $id]); }
    public function delete($id) { return $this->db->delete($this->table, 'id = :id', ['id' => $id]); }
}
