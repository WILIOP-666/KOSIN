<?php
require_once 'BaseController.php';
require_once 'lib/midtrans.php';

class PaymentController extends BaseController {
    private $paymentModel;
    private $bookingModel;
    private $midtrans;

    public function __construct() {
        parent::__construct();
        $this->paymentModel = new PaymentModel($this->db);
        $this->bookingModel = new BookingModel($this->db);
        $this->midtrans = new MidtransPayment(MIDTRANS_SERVER_KEY, false);
    }

    // Process payment
    public function processPayment() {
        $errors = [];
        $booking = null;
        
        if (isset($_GET['booking_id']) && $this->isLoggedIn()) {
            $booking_id = $_GET['booking_id'];
            $booking = $this->bookingModel->getBookingById($booking_id);
            
            // Verify booking belongs to current user
            if ($booking && $booking['user_id'] != $_SESSION['user_id']) {
                $errors[] = "Anda tidak memiliki akses ke booking ini.";
                $booking = null;
            }
        } else {
            $errors[] = "Booking tidak ditemukan.";
        }
        
        return [
            'errors' => $errors,
            'booking' => $booking
        ];
    }

    // Confirm payment with Midtrans
    public function confirmPayment() {
        $errors = [];
        $success = false;
        
        if ($_POST && $this->isLoggedIn()) {
            $booking_id = $_POST['booking_id'];
            $payment_method = $_POST['payment_method'];
            
            // Get booking details
            $booking = $this->bookingModel->getBookingById($booking_id);
            
            if ($booking && $booking['user_id'] == $_SESSION['user_id']) {
                // Prepare payment data for Midtrans
                $params = [
                    'transaction_details' => [
                        'order_id' => 'KOSIN-' . $booking_id . '-' . time(),
                        'gross_amount' => (int)$booking['total_amount'],
                    ],
                    'customer_details' => [
                        'first_name' => $_SESSION['user_name'],
                        'email' => 'customer@example.com', // In real implementation, get from user data
                        'phone' => '081234567890', // In real implementation, get from user data
                    ],
                ];
                
                // Create transaction with Midtrans
                $response = $this->midtrans->createTransaction($params);
                
                if ($response['status'] === 'success') {
                    // Create payment record
                    $transaction_id = $response['token'];
                    $payment_id = $this->paymentModel->createPayment($booking_id, $booking['total_amount'], $payment_method, $transaction_id);
                    
                    if ($payment_id) {
                        // Update payment status to success
                        $this->paymentModel->updatePaymentStatus($payment_id, 'success');
                        
                        // Update booking status to paid
                        $this->bookingModel->updateBookingStatus($booking_id, 'paid');
                        
                        $success = true;
                    } else {
                        $errors[] = "Gagal memproses pembayaran. Silakan coba lagi.";
                    }
                } else {
                    $errors[] = "Gagal memproses pembayaran dengan Midtrans: " . (isset($response['message']) ? $response['message'] : 'Unknown error');
                }
            } else {
                $errors[] = "Booking tidak valid.";
            }
        }
        
        return [
            'errors' => $errors,
            'success' => $success
        ];
    }
}
?>