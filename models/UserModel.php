<?php
class UserModel {
    private $conn;
    private $table_name = "users";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Create a new user
    public function create($name, $email, $password, $phone, $role = 'user') {
        $query = "INSERT INTO " . $this->table_name . " (name, email, password, phone, role) VALUES (:name, :email, :password, :phone, :role)";
        $stmt = $this->conn->prepare($query);

        // Hash the password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $stmt->bindParam(":name", $name);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":password", $hashed_password);
        $stmt->bindParam(":phone", $phone);
        $stmt->bindParam(":role", $role);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Get user by email
    public function getUserByEmail($email) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":email", $email);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Verify password
    public function verifyPassword($password, $hashedPassword) {
        return password_verify($password, $hashedPassword);
    }

    // Get user by ID
    public function getUserById($id) {
        $query = "SELECT user_id, name, email, phone, role FROM " . $this->table_name . " WHERE user_id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>