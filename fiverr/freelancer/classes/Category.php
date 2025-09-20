<?php
/**
 * Class Category
 * Handles all operations related to categories.
 */
class Category {
    /**
     * @var Database Database connection instance
     */
    private $db;

    /**
     * Constructor
     * Initializes the Database object.
     */
    public function __construct() {
        $this->db = new Database(); // Database.php must be loaded in classloader
    }

    /**
     * Fetch all categories.
     *
     * @return array List of categories.
     */
    public function getCategories() {
        $sql = "SELECT * FROM categories ORDER BY category_name ASC";
        return $this->db->executeQuery($sql);
    }

    /**
     * Fetch a single category by ID.
     *
     * @param int $id Category ID.
     * @return array|null Category data or null if not found.
     */
    public function getCategory($id) {
        $sql = "SELECT * FROM categories WHERE category_id = ?";
        return $this->db->executeQuerySingle($sql, [$id]);
    }

    /**
     * Create a new category.
     *
     * @param string $name Category name.
     * @return int Rows affected or new ID depending on Database implementation.
     */
    public function createCategory($name) {
        $sql = "INSERT INTO categories (category_name) VALUES (?)";
        return $this->db->executeNonQuery($sql, [$name]);
    }
}
?>
