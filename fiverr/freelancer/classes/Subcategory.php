<?php
/**
 * Class Subcategory
 * Handles all operations related to subcategories.
 */
class Subcategory {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    /**
     * Fetch all subcategories for a given category.
     *
     * @param int $categoryId
     * @return array
     */
    public function getSubcategoriesByCategory($categoryId) {
        $sql = "SELECT * FROM subcategories WHERE category_id = ? ORDER BY subcategory_name ASC";
        return $this->db->executeQuery($sql, [$categoryId]);
    }

    /**
     * Fetch a single subcategory by ID.
     *
     * @param int $id
     * @return array|null
     */
    public function getSubcategory($id) {
        $sql = "SELECT * FROM subcategories WHERE subcategory_id = ?";
        return $this->db->executeQuerySingle($sql, [$id]);
    }

    /**
     * Create a new subcategory.
     *
     * @param int $categoryId
     * @param string $name
     * @return int
     */
    public function createSubcategory($categoryId, $name) {
        $sql = "INSERT INTO subcategories (category_id, subcategory_name) VALUES (?, ?)";
        return $this->db->executeNonQuery($sql, [$categoryId, $name]);
    }
}
