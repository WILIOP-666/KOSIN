<?php
require_once 'controllers/PaymentController.php';

$paymentController = new PaymentController();
$result = $paymentController->processPayment();
$errors = $result['errors'];
$booking = $result['booking'];

$confirmResult = $paymentController->confirmPayment();
$confirmErrors = $confirmResult['errors'];
$confirmSuccess = $confirmResult['success'];
?>

<?php ob_start(); ?>
<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="index.php?page=booking">Booking</a></li>
                    <li class="breadcrumb-item active">Pembayaran</li>
                </ol>
            </nav>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-12">
            <h1>Pembayaran</h1>
        </div>
    </div>
    
    <?php if (!empty($errors)): ?>
        <div class="row">
            <div class="col-md-12">
                <div class="alert alert-danger">
                    <?php foreach ($errors as $error): ?>
                        <div><?php echo $error; ?></div>
                    <?php endforeach; ?>
                </div>
                <a href="index.php?page=search" class="btn btn-primary">Kembali ke Pencarian</a>
            </div>
        </div>
    <?php endif; ?>
    
    <?php if ($confirmSuccess): ?>
        <div class="row">
            <div class="col-md-12">
                <div class="alert alert-success">
                    <h4>Pembayaran Berhasil!</h4>
                    <p>Pembayaran Anda telah berhasil diproses. Terima kasih telah menggunakan layanan kami.</p>
                    <a href="index.php?page=bookings" class="btn btn-primary">Lihat Booking Saya</a>
                </div>
            </div>
        </div>
    <?php endif; ?>
    
    <?php if (!empty($confirmErrors)): ?>
        <div class="row">
            <div class="col-md-12">
                <div class="alert alert-danger">
                    <?php foreach ($confirmErrors as $error): ?>
                        <div><?php echo $error; ?></div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
    
    <?php if ($booking): ?>
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5>Detail Pembayaran</h5>
                    </div>
                    <div class="card-body">
                        <table class="table">
                            <tr>
                                <th>ID Booking</th>
                                <td><?php echo $booking['booking_id']; ?></td>
                            </tr>
                            <tr>
                                <th>Kost</th>
                                <td><?php echo htmlspecialchars($booking['kost_name']); ?></td>
                            </tr>
                            <tr>
                                <th>Kamar</th>
                                <td><?php echo htmlspecialchars($booking['room_number']); ?></td>
                            </tr>
                            <tr>
                                <th>Durasi</th>
                                <td><?php echo $booking['duration_months']; ?> bulan</td>
                            </tr>
                            <tr>
                                <th>Total Pembayaran</th>
                                <td>Rp <?php echo number_format($booking['total_amount'], 0, ',', '.'); ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <div class="card mt-3">
                    <div class="card-header">
                        <h5>Metode Pembayaran</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="booking_id" value="<?php echo $booking['booking_id']; ?>">
                            
                            <div class="mb-3">
                                <label class="form-label">Pilih Metode Pembayaran</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" id="bank_transfer" value="bank_transfer" required>
                                    <label class="form-check-label" for="bank_transfer">
                                        Transfer Bank
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" id="e_wallet" value="e_wallet">
                                    <label class="form-check-label" for="e_wallet">
                                        E-Wallet
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" id="credit_card" value="credit_card">
                                    <label class="form-check-label" for="credit_card">
                                        Kartu Kredit
                                    </label>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">Bayar Sekarang</button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5>Informasi Pembayaran</h5>
                    </div>
                    <div class="card-body">
                        <ul>
                            <li>Pembayaran akan diproses melalui Midtrans</li>
                            <li>Pastikan saldo mencukupi</li>
                            <li>Simpan bukti pembayaran</li>
                            <li>Konfirmasi pembayaran akan dikirim via email</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
<?php
$content = ob_get_clean();
include 'views/layouts/main.php';
?>