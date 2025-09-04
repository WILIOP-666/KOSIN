<?php
class KostModel {
    private $conn;
    private $table_name = "kost";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Get all kost with filter
    public function getAllKost($city = null, $min_price = null, $max_price = null) {
        $query = "SELECT k.*, u.name as owner_name, 
                         MIN(r.price_monthly) as min_price,
                         AVG(rev.rating) as avg_rating,
                         COUNT(rev.review_id) as total_reviews
                  FROM " . $this->table_name . " k 
                  LEFT JOIN users u ON k.owner_id = u.user_id
                  LEFT JOIN rooms r ON k.kost_id = r.kost_id
                  LEFT JOIN reviews rev ON k.kost_id = rev.kost_id
                  WHERE k.status = 'active'";
        
        if ($city) {
            $query .= " AND k.city = :city";
        }
        if ($min_price) {
            $query .= " AND r.price_monthly >= :min_price";
        }
        if ($max_price) {
            $query .= " AND r.price_monthly <= :max_price";
        }
        
        $query .= " GROUP BY k.kost_id ORDER BY k.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        
        if ($city) $stmt->bindParam(":city", $city);
        if ($min_price) $stmt->bindParam(":min_price", $min_price);
        if ($max_price) $stmt->bindParam(":max_price", $max_price);
        
        $stmt->execute();
        return $stmt;
    }

    // Get detail kost
    public function getKostById($id) {
        $query = "SELECT k.*, u.name as owner_name, u.phone as owner_phone
                  FROM " . $this->table_name . " k 
                  LEFT JOIN users u ON k.owner_id = u.user_id 
                  WHERE k.kost_id = ? AND k.status = 'active'";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Get rooms for a kost
    public function getRoomsByKostId($kost_id) {
        $query = "SELECT * FROM rooms WHERE kost_id = :kost_id AND status = 'available'";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":kost_id", $kost_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Create a new kost (for owners)
    public function createKost($owner_id, $name, $description, $address, $city, $area) {
        $query = "INSERT INTO " . $this->table_name . " (owner_id, name, description, address, city, area) 
                  VALUES (:owner_id, :name, :description, :address, :city, :area)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":owner_id", $owner_id);
        $stmt->bindParam(":name", $name);
        $stmt->bindParam(":description", $description);
        $stmt->bindParam(":address", $address);
        $stmt->bindParam(":city", $city);
        $stmt->bindParam(":area", $area);

        if($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }
}
?>