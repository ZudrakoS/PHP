<?php

require_once __DIR__ . '/../Core/Database.php';

class Category {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function getAll() {
        $sql = "SELECT * FROM categories ORDER BY name ASC";
        return $this->db->fetchAll($sql);
    }
    
    public function getById($id) {
        $sql = "SELECT * FROM categories WHERE id = ?";
        return $this->db->fetch($sql, [$id]);
    }
    
    public function create($name) {
        $sql = "INSERT INTO categories (name) VALUES (?)";
        $this->db->query($sql, [$name]);
        return $this->db->lastInsertId();
    }
    
    public function update($id, $name) {
        $sql = "UPDATE categories SET name = ? WHERE id = ?";
        return $this->db->query($sql, [$name, $id]);
    }
    
    public function delete($id) {
        $sql = "DELETE FROM categories WHERE id = ?";
        return $this->db->query($sql, [$id]);
    }
    
    public function getProductCount($id) {
        $sql = "SELECT COUNT(*) as count FROM products WHERE category_id = ?";
        $result = $this->db->fetch($sql, [$id]);
        return $result['count'];
    }
}
