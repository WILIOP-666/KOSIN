<?php
class BaseController {
    protected $db;

    public function __construct() {
        // Initialize database connection
        $database = new Database();
        $this->db = $database->getConnection();
    }

    // Redirect to a specific page
    public function redirect($page) {
        header("Location: index.php?page=" . $page);
        exit();
    }

    // Check if user is logged in
    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    // Get current user
    public function getCurrentUser() {
        if ($this->isLoggedIn()) {
            $userModel = new UserModel($this->db);
            return $userModel->getUserById($_SESSION['user_id']);
        }
        return null;
    }

    // Check user role
    public function checkRole($requiredRole) {
        $user = $this->getCurrentUser();
        if (!$user || $user['role'] !== $requiredRole) {
            $this->redirect('home');
            return false;
        }
        return true;
    }
}
?>