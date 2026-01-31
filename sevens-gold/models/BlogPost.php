<?php
/**
 * Blog Post Model
 */

class BlogPost {
    private $db;
    private $table = 'blog_posts';

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll($publishedOnly = true, $limit = null, $offset = 0) {
        $where = $publishedOnly ? 'WHERE is_published = 1' : '';

        $sql = "SELECT b.*, a.full_name as author_name
                FROM {$this->table} b
                LEFT JOIN admin_users a ON b.author_id = a.id
                {$where}
                ORDER BY b.published_at DESC, b.created_at DESC";

        if ($limit) {
            $sql .= " LIMIT {$limit} OFFSET {$offset}";
        }

        return $this->db->fetchAll($sql);
    }

    public function getById($id) {
        $sql = "SELECT b.*, a.full_name as author_name
                FROM {$this->table} b
                LEFT JOIN admin_users a ON b.author_id = a.id
                WHERE b.id = :id";
        return $this->db->fetch($sql, ['id' => $id]);
    }

    public function getBySlug($slug) {
        $sql = "SELECT b.*, a.full_name as author_name
                FROM {$this->table} b
                LEFT JOIN admin_users a ON b.author_id = a.id
                WHERE b.slug = :slug AND b.is_published = 1";
        return $this->db->fetch($sql, ['slug' => $slug]);
    }

    public function getRecent($limit = 5) {
        return $this->getAll(true, $limit);
    }

    public function getByCategory($category, $limit = null) {
        $sql = "SELECT b.*, a.full_name as author_name
                FROM {$this->table} b
                LEFT JOIN admin_users a ON b.author_id = a.id
                WHERE b.is_published = 1 AND b.category = :category
                ORDER BY b.published_at DESC";

        if ($limit) {
            $sql .= " LIMIT {$limit}";
        }

        return $this->db->fetchAll($sql, ['category' => $category]);
    }

    public function incrementViewCount($id) {
        $sql = "UPDATE {$this->table} SET view_count = view_count + 1 WHERE id = :id";
        $this->db->query($sql, ['id' => $id]);
    }

    public function create($data) {
        if (!empty($data['is_published']) && empty($data['published_at'])) {
            $data['published_at'] = date('Y-m-d H:i:s');
        }
        return $this->db->insert($this->table, $data);
    }

    public function update($id, $data) {
        if (!empty($data['is_published'])) {
            $existing = $this->getById($id);
            if (!$existing['is_published'] && empty($data['published_at'])) {
                $data['published_at'] = date('Y-m-d H:i:s');
            }
        }
        $this->db->update($this->table, $data, 'id = :id', ['id' => $id]);
    }

    public function delete($id) {
        $this->db->delete($this->table, 'id = :id', ['id' => $id]);
    }

    public function count($publishedOnly = true) {
        $where = $publishedOnly ? 'is_published = 1' : '1=1';
        return $this->db->count($this->table, $where);
    }
}
