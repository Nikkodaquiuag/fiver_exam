<?php  
/**
 * Class Proposal
 * Handles all database operations related to Proposals.
 * Extends the Database class for query execution.
 */
class Proposal extends Database {

    /**
     * Create a new proposal.
     */
    public function createProposal($user_id, $description, $image, $min_price, $max_price, $category_id) {
        $sql = "INSERT INTO proposals (user_id, description, image, min_price, max_price, category_id, date_added) 
                VALUES (?, ?, ?, ?, ?, ?, NOW())";
        return $this->executeNonQuery($sql, [
            $user_id, $description, $image, $min_price, $max_price, $category_id
        ]);
    }

    /**
     * Retrieve proposals.
     * If ID is passed → fetch single.
     * Otherwise → fetch all with category names.
     */
    public function getProposals($id = null) {
        if ($id !== null) {
            $sql = "SELECT P.*, U.username, C.category_name, P.date_added AS proposals_date_added
                    FROM proposals P
                    JOIN fiverr_clone_users U ON P.user_id = U.user_id 
                    LEFT JOIN categories C ON P.category_id = C.category_id
                    WHERE P.proposal_id = ?";
            return $this->executeQuerySingle($sql, [$id]);
        }

        $sql = "SELECT P.*, U.username, C.category_name, P.date_added AS proposals_date_added
                FROM proposals P
                JOIN fiverr_clone_users U ON P.user_id = U.user_id
                LEFT JOIN categories C ON P.category_id = C.category_id
                ORDER BY P.date_added DESC";
        return $this->executeQuery($sql);
    }

    /**
     * Retrieve proposals created by a specific user.
     */
    public function getProposalsByUserID($user_id) {
        $sql = "SELECT P.*, U.username, C.category_name, P.date_added AS proposals_date_added
                FROM proposals P
                JOIN fiverr_clone_users U ON P.user_id = U.user_id
                LEFT JOIN categories C ON P.category_id = C.category_id
                WHERE P.user_id = ?
                ORDER BY P.date_added DESC";
        return $this->executeQuery($sql, [$user_id]);
    }

    /**
     * Retrieve proposals by category.
     */
    public function getProposalsByCategoryId($category_id) {
        $sql = "SELECT P.*, U.username, C.category_name, P.date_added AS proposals_date_added
                FROM proposals P
                JOIN fiverr_clone_users U ON P.user_id = U.user_id
                LEFT JOIN categories C ON P.category_id = C.category_id
                WHERE P.category_id = ?
                ORDER BY P.date_added DESC";
        return $this->executeQuery($sql, [$category_id]);
    }

    /**
     * Update a proposal.
     */
    public function updateProposal($description, $min_price, $max_price, $proposal_id, $category_id, $image = "") {
        if (!empty($image)) {
            $sql = "UPDATE proposals 
                    SET description = ?, image = ?, min_price = ?, max_price = ?, category_id = ?
                    WHERE proposal_id = ?";
            return $this->executeNonQuery($sql, [
                $description, $image, $min_price, $max_price, $category_id, $proposal_id
            ]);
        }

        $sql = "UPDATE proposals 
                SET description = ?, min_price = ?, max_price = ?, category_id = ?
                WHERE proposal_id = ?";
        return $this->executeNonQuery($sql, [
            $description, $min_price, $max_price, $category_id, $proposal_id
        ]);
    }

    /**
     * Increment view count.
     */
    public function addViewCount($proposal_id) {
        $sql = "UPDATE proposals 
                SET view_count = view_count + 1 
                WHERE proposal_id = ?";
        return $this->executeNonQuery($sql, [$proposal_id]);
    }

    /**
     * Delete a proposal.
     */
    public function deleteProposal($id) {
        $sql = "DELETE FROM proposals WHERE proposal_id = ?";
        return $this->executeNonQuery($sql, [$id]);
    }
}
?>
