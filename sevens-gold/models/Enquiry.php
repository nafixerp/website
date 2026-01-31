<?php
class Enquiry {
    private $db;
    private $table = 'enquiries';
    public function __construct() { $this->db = Database::getInstance(); }
    public function getById($id) { return $this->db->fetch("SELECT e.*, p.name as product_name FROM {$this->table} e LEFT JOIN products p ON e.product_id = p.id WHERE e.id = :id", ['id' => $id]); }
    public function getAll($filters = []) {
        $where = ['1=1']; $params = [];
        if (!empty($filters['type'])) { $where[] = 'e.type = :type'; $params['type'] = $filters['type']; }
        if (!empty($filters['status'])) { $where[] = 'e.status = :status'; $params['status'] = $filters['status']; }
        return $this->db->fetchAll("SELECT e.*, p.name as product_name FROM {$this->table} e LEFT JOIN products p ON e.product_id = p.id WHERE " . implode(' AND ', $where) . " ORDER BY e.created_at DESC", $params);
    }
    public function getRecent($limit = 10) { return $this->db->fetchAll("SELECT e.*, p.name as product_name FROM {$this->table} e LEFT JOIN products p ON e.product_id = p.id ORDER BY e.created_at DESC LIMIT {$limit}"); }
    public function getNewCount() { return $this->db->count($this->table, "status = 'new'"); }
    public function count($filters = []) { return $this->db->count($this->table); }
    public function create($data) { $data['ip_address'] = $_SERVER['REMOTE_ADDR'] ?? null; return $this->db->insert($this->table, $data); }
    public function updateStatus($id, $status, $adminNotes = null) { $data = ['status' => $status]; if ($adminNotes) $data['admin_notes'] = $adminNotes; return $this->db->update($this->table, $data, 'id = :id', ['id' => $id]); }
    public function delete($id) { return $this->db->delete($this->table, 'id = :id', ['id' => $id]); }
}
