<?php
class Banner {
    private $db;
    private $table = 'banners';
    public function __construct() { $this->db = Database::getInstance(); }
    public function getActive($position = 'hero') { $today = date('Y-m-d'); return $this->db->fetchAll("SELECT * FROM {$this->table} WHERE position = :position AND is_active = 1 AND (start_date IS NULL OR start_date <= :today) AND (end_date IS NULL OR end_date >= :today) ORDER BY sort_order ASC", ['position' => $position, 'today' => $today]); }
    public function getAllAdmin() { return $this->db->fetchAll("SELECT * FROM {$this->table} ORDER BY position, sort_order ASC"); }
    public function getById($id) { return $this->db->fetch("SELECT * FROM {$this->table} WHERE id = :id", ['id' => $id]); }
    public function create($data) { return $this->db->insert($this->table, $data); }
    public function update($id, $data) { return $this->db->update($this->table, $data, 'id = :id', ['id' => $id]); }
    public function delete($id) { return $this->db->delete($this->table, 'id = :id', ['id' => $id]); }
}
