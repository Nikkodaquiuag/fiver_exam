<?php
require_once 'Database.php';

/**
 * Class for handling User-related operations.
 */
class User extends Database {

    public function startSession() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    // Check if username exists
    public function usernameExists($username) {
        $sql = "SELECT COUNT(*) as username_count FROM fiverr_clone_users WHERE username = ?";
        $count = $this->executeQuerySingle($sql, [$username]);
        return ($count['username_count'] > 0);
    }

    // Register a new user
    public function registerUser($username, $email, $password, $contact_number, $role = 'customer') {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO fiverr_clone_users (username, email, password, contact_number, role) VALUES (?, ?, ?, ?, ?)";
        try {
            $this->executeNonQuery($sql, [$username, $email, $hashed_password, $contact_number, $role]);
            return true;
        } catch (\PDOException $e) {
            return false;
        }
    }

    // Login user (returns true/false)
    public function loginUser($email, $password) {
        $sql = "SELECT user_id, username, password, role FROM fiverr_clone_users WHERE email = ?";
        $user = $this->executeQuerySingle($sql, [$email]);

        if ($user && password_verify($password, $user['password'])) {
            $this->startSession();
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            return true;
        }
        return false;
    }

   // Login and return user record
    public function loginUserReturn($email, $password) {
        $sql = "SELECT user_id, username, password, role FROM fiverr_clone_users WHERE email = ?";
        $user = $this->executeQuerySingle($sql, [$email]);

        if ($user && password_verify($password, $user['password'])) {
            $this->startSession();
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            return $user; // Return full user record
        }

        return false;
    }


    // Check login status
    public function isLoggedIn() {
        $this->startSession();
        return isset($_SESSION['user_id']);
    }

    // Check if current user is admin
    public function isAdmin() {
        $this->startSession();
        return isset($_SESSION['role']) && $_SESSION['role'] === 'fiverr_administrator';
    }

    // Logout
    public function logout() {
        $this->startSession();
        session_unset();
        session_destroy();
    }

    // Get user by ID or all users
    public function getUsers($id = null) {
        if ($id) {
            $sql = "SELECT * FROM fiverr_clone_users WHERE user_id = ?";
            return $this->executeQuerySingle($sql, [$id]);
        }
        $sql = "SELECT * FROM fiverr_clone_users";
        return $this->executeQuery($sql);
    }

    // Get user by email
    public function getUserByEmail($email) {
        $sql = "SELECT * FROM fiverr_clone_users WHERE email = ? LIMIT 1";
        return $this->executeQuerySingle($sql, [$email]);
    }

    // Update user profile
    public function updateUser($contact_number, $bio_description, $user_id, $display_picture = "") {
        if (empty($display_picture)) {
            $sql = "UPDATE fiverr_clone_users SET contact_number = ?, bio_description = ? WHERE user_id = ?";
            return $this->executeNonQuery($sql, [$contact_number, $bio_description, $user_id]);
        } else {
            $sql = "UPDATE fiverr_clone_users SET contact_number = ?, bio_description = ?, display_picture = ? WHERE user_id = ?";
            return $this->executeNonQuery($sql, [$contact_number, $bio_description, $display_picture, $user_id]);
        }
    }

    // Delete user
    public function deleteUser($id) {
        $sql = "DELETE FROM fiverr_clone_users WHERE user_id = ?";
        return $this->executeNonQuery($sql, [$id]);
    }
}
?>
