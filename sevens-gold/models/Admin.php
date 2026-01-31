<?php
/**
 * Admin User Model
 */

class Admin {
    private $db;
    private $table = 'admin_users';

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function authenticate($username, $password) {
        $sql = "SELECT * FROM {$this->table} WHERE (username = :username OR email = :username) AND is_active = 1";
        $user = $this->db->fetch($sql, ['username' => $username]);

        if ($user && password_verify($password, $user['password'])) {
            // Update last login
            $this->db->update($this->table,
                ['last_login' => date('Y-m-d H:i:s')],
                'id = :id',
                ['id' => $user['id']]
            );
            return $user;
        }

        return false;
    }

    public function getById($id) {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id";
        return $this->db->fetch($sql, ['id' => $id]);
    }

    public function getByUsername($username) {
        $sql = "SELECT * FROM {$this->table} WHERE username = :username";
        return $this->db->fetch($sql, ['username' => $username]);
    }

    public function getAll() {
        $sql = "SELECT id, username, email, full_name, role, is_active, last_login, created_at
                FROM {$this->table} ORDER BY created_at DESC";
        return $this->db->fetchAll($sql);
    }

    public function create($data) {
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        return $this->db->insert($this->table, $data);
    }

    public function update($id, $data) {
        if (isset($data['password']) && !empty($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        } else {
            unset($data['password']);
        }
        $this->db->update($this->table, $data, 'id = :id', ['id' => $id]);
    }

    public function delete($id) {
        $this->db->delete($this->table, 'id = :id', ['id' => $id]);
    }

    public function changePassword($id, $newPassword) {
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        $this->db->update($this->table, ['password' => $hash], 'id = :id', ['id' => $id]);
    }

    public function logActivity($adminId, $action, $description = null) {
        $this->db->insert('activity_log', [
            'admin_id' => $adminId,
            'action' => $action,
            'description' => $description,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null
        ]);
    }
}
