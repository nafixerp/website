<?php
class Setting {
    private $db;
    private $table = 'settings';
    public function __construct() { $this->db = Database::getInstance(); }
    public function get($key, $default = null) { $result = $this->db->fetch("SELECT setting_value FROM {$this->table} WHERE setting_key = :key", ['key' => $key]); return $result ? $result['setting_value'] : $default; }
    public function set($key, $value) { $existing = $this->get($key); if ($existing !== null) { return $this->db->update($this->table, ['setting_value' => $value], 'setting_key = :key', ['key' => $key]); } return $this->db->insert($this->table, ['setting_key' => $key, 'setting_value' => $value]); }
    public function getAll() { $rows = $this->db->fetchAll("SELECT setting_key, setting_value FROM {$this->table}"); $settings = []; foreach ($rows as $row) { $settings[$row['setting_key']] = $row['setting_value']; } return $settings; }
    public function updateMultiple($data) { foreach ($data as $key => $value) { $this->set($key, $value); } }
}
