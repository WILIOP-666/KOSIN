<?php
class ReviewModel {
    private $conn;
    private $table_name = "reviews";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Create a new review
    public function createReview($user_id, $kost_id, $rating, $comment) {
        $query = "INSERT INTO " . $this->table_name . " (user_id, kost_id, rating, comment) VALUES (:user_id, :kost_id, :rating, :comment)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":user_id", $user_id);
        $stmt->bindParam(":kost_id", $kost_id);
        $stmt->bindParam(":rating", $rating);
        $stmt->bindParam(":comment", $comment);

        if($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    // Get reviews for a kost
    public function getReviewsByKostId($kost_id) {
        $query = "SELECT r.*, u.name as user_name 
                  FROM " . $this->table_name . " r
                  JOIN users u ON r.user_id = u.user_id
                  WHERE r.kost_id = :kost_id
                  ORDER BY r.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":kost_id", $kost_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get average rating for a kost
    public function getAverageRating($kost_id) {
        $query = "SELECT AVG(rating) as avg_rating, COUNT(*) as total_reviews 
                  FROM " . $this->table_name . " 
                  WHERE kost_id = :kost_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":kost_id", $kost_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>