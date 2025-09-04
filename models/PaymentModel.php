<?php
class PaymentModel {
    private $conn;
    private $table_name = "payments";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Create payment record
    public function createPayment($booking_id, $amount, $payment_method, $transaction_id) {
        $query = "INSERT INTO " . $this->table_name . " 
                  (booking_id, amount, payment_method, transaction_id, status) 
                  VALUES (:booking_id, :amount, :payment_method, :transaction_id, 'pending')";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":booking_id", $booking_id);
        $stmt->bindParam(":amount", $amount);
        $stmt->bindParam(":payment_method", $payment_method);
        $stmt->bindParam(":transaction_id", $transaction_id);

        if($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    // Update payment status
    public function updatePaymentStatus($payment_id, $status) {
        $query = "UPDATE " . $this->table_name . " SET status = :status WHERE payment_id = :payment_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":status", $status);
        $stmt->bindParam(":payment_id", $payment_id);
        return $stmt->execute();
    }

    // Get payment by booking ID
    public function getPaymentByBookingId($booking_id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE booking_id = :booking_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":booking_id", $booking_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>