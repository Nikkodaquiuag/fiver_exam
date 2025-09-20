<?php

/**
 * Class for handling Offer-related operations.
 * Inherits CRUD methods from the Database class.
 */
class Offer extends Database
{
    /**
     * Create a new offer
     * @param int $user_id
     * @param string $description
     * @param int $proposal_id
     * @return bool
     */
    public function createOffer($user_id, $description, $proposal_id)
    {
        $sql = "INSERT INTO offers (user_id, description, proposal_id, date_added) VALUES (?, ?, ?, NOW())";
        return $this->executeNonQuery($sql, [$user_id, $description, $proposal_id]);
    }

    /**
     * Get all offers or a single offer by ID
     * @param int|null $offer_id
     * @return array|false
     */
    public function getOffers($offer_id = null)
    {
        if ($offer_id) {
            $sql = "SELECT * FROM offers WHERE offer_id = ?";
            return $this->executeQuerySingle($sql, [$offer_id]);
        }

        $sql = "SELECT 
                    offers.*, u.username, u.display_picture, u.contact_number,
                    offers.date_added AS offer_date_added
                FROM offers
                JOIN fiverr_clone_users AS u ON offers.user_id = u.user_id
                ORDER BY offers.date_added DESC";

        return $this->executeQuery($sql);
    }

    /**
     * Get all offers for a specific proposal
     * @param int $proposal_id
     * @return array
     */
    public function getOffersByProposalID($proposal_id)
    {
        $sql = "SELECT 
                    offers.*, u.username, u.display_picture, u.contact_number,
                    offers.date_added AS offer_date_added
                FROM offers
                JOIN fiverr_clone_users AS u ON offers.user_id = u.user_id
                WHERE offers.proposal_id = ?
                ORDER BY offers.date_added DESC";

        return $this->executeQuery($sql, [$proposal_id]);
    }

    /**
     * Update an offer's description
     * @param string $description
     * @param int $offer_id
     * @return bool
     */
    public function updateOffer($description, $offer_id)
    {
        $sql = "UPDATE offers SET description = ? WHERE offer_id = ?";
        return $this->executeNonQuery($sql, [$description, $offer_id]);
    }

    /**
     * Delete an offer
     * @param int $offer_id
     * @return bool
     */
    public function deleteOffer($offer_id)
    {
        $sql = "DELETE FROM offers WHERE offer_id = ?";
        return $this->executeNonQuery($sql, [$offer_id]);
    }

    /**
     * Check if a user has already submitted an offer for a proposal
     * @param int $user_id
     * @param int $proposal_id
     * @return bool
     */
    public function hasUserOfferedForProposal($user_id, $proposal_id)
    {
        $sql = "SELECT COUNT(*) AS count FROM offers WHERE user_id = ? AND proposal_id = ?";
        $result = $this->executeQuerySingle($sql, [$user_id, $proposal_id]);
        return $result['count'] > 0;
    }
}
