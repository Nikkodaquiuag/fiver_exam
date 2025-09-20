<?php
require_once 'Database.php';

class Subcategory {
    private Database $db;

    public function __construct() {
        $this->db = new Database();
    }

    /**
     * Get all subcategories
     * @return array
     */
    public function getAllSubcategories(): array {
        return $this->db->executeQuery(
            "SELECT * FROM subcategories ORDER BY subcategory_name ASC"
        );
    }

    /**
     * Get a single subcategory by its ID
     * @param int $id
     * @return array|false
     */
    public function getSubcategoryById(int $id) {
        return $this->db->executeQuerySingle(
            "SELECT * FROM subcategories WHERE subcategory_id = ?", 
            [$id]
        );
    }

    /**
     * Get subcategories for a specific category
     * @param int $categoryId
     * @return array
     */
    public function getSubcategoriesByCategoryId(int $categoryId): array {
        return $this->db->executeQuery(
            "SELECT * FROM subcategories WHERE category_id = ? ORDER BY subcategory_name ASC", 
            [$categoryId]
        );
    }

    /**
     * Create a new subcategory
     * @param int $categoryId
     * @param string $name
     * @return bool
     */
    public function createSubcategory(int $categoryId, string $name): bool {
        return $this->db->executeNonQuery(
            "INSERT INTO subcategories (category_id, subcategory_name) VALUES (?, ?)", 
            [$categoryId, $name]
        );
    }
}
