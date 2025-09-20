<?php
class Category {
    private $db;

    public function __construct() {
        $this->db = new Database(); // Assuming Database.php has PDO connection
    }

    // Fetch all categories
    public function getCategories() {
        return $this->db->executeQuery("SELECT * FROM categories ORDER BY category_name ASC");
    }

    // Fetch single category by ID
    public function getCategory($id) {
        return $this->db->executeQuerySingle("SELECT * FROM categories WHERE category_id = ?", [$id]);
    }

    // **Add this method**
    public function createCategory($name) {
        return $this->db->executeNonQuery("INSERT INTO categories (category_name) VALUES (?)", [$name]);
    }
}
