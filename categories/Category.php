<?php
require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../config/dbConfig.php'; // include DB credentials

class Category {
    private $db;

    public function __construct() {
        global $dbConfig; // make $dbConfig accessible here
        $this->db = new Database(
            $dbConfig['host'],
            $dbConfig['dbname'],
            $dbConfig['user'],
            $dbConfig['pass']
        );
    }

    public function addCategory($name) {
        $sql = "INSERT INTO categories (name) VALUES (?)";
        return $this->db->query($sql, [$name]);
    }

    public function getCategories() {
        $sql = "SELECT * FROM categories ORDER BY name";
        return $this->db->query($sql)->fetchAll();
    }

    public function getCategoryById($id) {
        $sql = "SELECT * FROM categories WHERE id = ?";
        return $this->db->query($sql, [$id])->fetch();
    }

    public function deleteCategory($id) {
        $sql = "DELETE FROM categories WHERE id = ?";
        return $this->db->query($sql, [$id]);
    }
}
