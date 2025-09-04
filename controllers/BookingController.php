<?php
require_once 'BaseController.php';

class BookingController extends BaseController {
    private $bookingModel;
    private $kostModel;

    public function __construct() {
        parent::__construct();
        $this->bookingModel = new BookingModel($this->db);
        $this->kostModel = new KostModel($this->db);
    }

    // Process booking
    public function processBooking() {
        $errors = [];
        $success = false;
        
        if ($_POST && $this->isLoggedIn()) {
            $user_id = $_SESSION['user_id'];
            $room_id = $_POST['room_id'];
            $check_in_date = $_POST['check_in_date'];
            $duration_months = $_POST['duration_months'];
            $total_amount = $_POST['total_amount'];

            // Validate input
            if (empty($check_in_date)) {
                $errors[] = "Tanggal check-in harus diisi";
            }
            
            if (empty($duration_months) || $duration_months < 1) {
                $errors[] = "Durasi sewa minimal 1 bulan";
            }
            
            if (empty($total_amount) || $total_amount <= 0) {
                $errors[] = "Jumlah pembayaran tidak valid";
            }

            // Validate room availability
            if (empty($errors)) {
                if ($this->bookingModel->isRoomAvailable($room_id, $check_in_date, $duration_months)) {
                    // Create booking
                    $booking_id = $this->bookingModel->createBooking($user_id, $room_id, $check_in_date, $duration_months, $total_amount);
                    
                    if ($booking_id) {
                        // Redirect to payment page
                        header("Location: index.php?page=payment&booking_id=" . $booking_id);
                        exit();
                    } else {
                        $errors[] = "Gagal membuat booking. Silakan coba lagi.";
                    }
                } else {
                    $errors[] = "Kamar tidak tersedia pada tanggal tersebut.";
                }
            }
        } elseif (!$this->isLoggedIn()) {
            $errors[] = "Anda harus login untuk melakukan booking.";
        }
        
        return [
            'errors' => $errors,
            'success' => $success
        ];
    }

    // Get booking details
    public function getBookingDetails($booking_id) {
        return $this->bookingModel->getBookingById($booking_id);
    }
}
?>