<?php
class BookingModel {
    private $conn;
    private $table_name = "bookings";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Check if room is available
    public function isRoomAvailable($room_id, $check_in_date, $duration_months = 1) {
        // Calculate check out date
        $check_out_date = date('Y-m-d', strtotime("+$duration_months months", strtotime($check_in_date)));
        
        $query = "SELECT COUNT(*) as count FROM " . $this->table_name . " 
                  WHERE room_id = :room_id 
                  AND (
                    (check_in_date <= :check_in_date AND DATE_ADD(check_in_date, INTERVAL duration_months MONTH) > :check_in_date) OR
                    (check_in_date < :check_out_date AND DATE_ADD(check_in_date, INTERVAL duration_months MONTH) >= :check_out_date) OR
                    (check_in_date >= :check_in_date AND DATE_ADD(check_in_date, INTERVAL duration_months MONTH) <= :check_out_date)
                  )
                  AND status != 'cancelled'";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":room_id", $room_id);
        $stmt->bindParam(":check_in_date", $check_in_date);
        $stmt->bindParam(":check_out_date", $check_out_date);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'] == 0;
    }

    // Create booking
    public function createBooking($user_id, $room_id, $check_in_date, $duration_months, $total_amount) {
        $query = "INSERT INTO " . $this->table_name . " 
                  (user_id, room_id, check_in_date, duration_months, total_amount) 
                  VALUES (:user_id, :room_id, :check_in_date, :duration_months, :total_amount)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->bindParam(":room_id", $room_id);
        $stmt->bindParam(":check_in_date", $check_in_date);
        $stmt->bindParam(":duration_months", $duration_months);
        $stmt->bindParam(":total_amount", $total_amount);

        if($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    // Get booking by ID
    public function getBookingById($booking_id) {
        $query = "SELECT b.*, u.name as user_name, k.name as kost_name, r.room_number 
                  FROM " . $this->table_name . " b
                  JOIN users u ON b.user_id = u.user_id
                  JOIN rooms r ON b.room_id = r.room_id
                  JOIN kost k ON r.kost_id = k.kost_id
                  WHERE b.booking_id = :booking_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":booking_id", $booking_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Update booking status
    public function updateBookingStatus($booking_id, $status) {
        $query = "UPDATE " . $this->table_name . " SET status = :status WHERE booking_id = :booking_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":status", $status);
        $stmt->bindParam(":booking_id", $booking_id);
        return $stmt->execute();
    }

    // Get user bookings
    public function getUserBookings($user_id) {
        $query = "SELECT b.*, k.name as kost_name, r.room_number, r.price_monthly
                  FROM " . $this->table_name . " b
                  JOIN rooms r ON b.room_id = r.room_id
                  JOIN kost k ON r.kost_id = k.kost_id
                  WHERE b.user_id = :user_id
                  ORDER BY b.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>