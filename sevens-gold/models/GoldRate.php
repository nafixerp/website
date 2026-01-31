<?php
class GoldRate {
    private $db;
    private $table = 'gold_rates';
    public function __construct() { $this->db = Database::getInstance(); }
    public function getCurrent() { return $this->db->fetch("SELECT * FROM {$this->table} WHERE is_current = 1 ORDER BY rate_date DESC LIMIT 1"); }
    public function getByDate($date) { return $this->db->fetch("SELECT * FROM {$this->table} WHERE rate_date = :rate_date", ['rate_date' => $date]); }
    public function getHistory($days = 30) { return $this->db->fetchAll("SELECT * FROM {$this->table} ORDER BY rate_date DESC LIMIT {$days}"); }
    public function updateRate($data) {
        $today = date('Y-m-d');
        $existing = $this->getByDate($today);
        if ($existing) {
            $this->db->update($this->table, ['gold_22k' => $data['gold_22k'], 'gold_24k' => $data['gold_24k'], 'gold_18k' => $data['gold_18k'] ?? null, 'silver' => $data['silver'] ?? null, 'is_current' => 1], 'id = :id', ['id' => $existing['id']]);
        } else {
            $this->db->query("UPDATE {$this->table} SET is_current = 0");
            $this->db->insert($this->table, ['gold_22k' => $data['gold_22k'], 'gold_24k' => $data['gold_24k'], 'gold_18k' => $data['gold_18k'] ?? null, 'silver' => $data['silver'] ?? null, 'rate_date' => $today, 'is_current' => 1]);
        }
        return true;
    }
}
