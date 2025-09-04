<?php
require_once 'controllers/BookingController.php';

$bookingController = new BookingController();
$result = $bookingController->processBooking();
$errors = $result['errors'];
$success = $result['success'];

// Get room details if room_id is provided
$room = null;
$kost = null;
if (isset($_GET['room_id'])) {
    // In a real implementation, we would fetch the room details from the database
    // For now, we'll simulate this
    $room = [
        'room_id' => $_GET['room_id'],
        'room_number' => '101',
        'price_monthly' => 800000,
        'room_type' => 'single'
    ];
    
    $kost = [
        'name' => 'Kost Putri Bali',
        'address' => 'Jalan Raya Denpasar No. 123'
    ];
}
?>

<?php ob_start(); ?>
<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="index.php?page=search">Cari Kost</a></li>
                    <li class="breadcrumb-item active">Booking</li>
                </ol>
            </nav>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-12">
            <h1>Booking Kamar</h1>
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
            </div>
        </div>
    <?php endif; ?>
    
    <?php if ($success): ?>
        <div class="row">
            <div class="col-md-12">
                <div class="alert alert-success">
                    Booking berhasil! Silakan lanjutkan ke pembayaran.
                </div>
            </div>
        </div>
    <?php endif; ?>
    
    <?php if ($room && $kost): ?>
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5>Detail Kamar</h5>
                    </div>
                    <div class="card-body">
                        <h6><?php echo htmlspecialchars($kost['name']); ?></h6>
                        <p><?php echo htmlspecialchars($kost['address']); ?></p>
                        <hr>
                        <p><strong>Kamar:</strong> <?php echo htmlspecialchars($room['room_number']); ?></p>
                        <p><strong>Tipe:</strong> <?php echo $room['room_type'] == 'single' ? 'Single' : 'Shared'; ?></p>
                        <p><strong>Harga:</strong> Rp <?php echo number_format($room['price_monthly'], 0, ',', '.'); ?>/bulan</p>
                    </div>
                </div>
                
                <div class="card mt-3">
                    <div class="card-header">
                        <h5>Form Booking</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="room_id" value="<?php echo $room['room_id']; ?>">
                            
                            <div class="mb-3">
                                <label for="check_in_date" class="form-label">Tanggal Check-in</label>
                                <input type="date" class="form-control" id="check_in_date" name="check_in_date" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="duration_months" class="form-label">Durasi Sewa (bulan)</label>
                                <input type="number" class="form-control" id="duration_months" name="duration_months" min="1" value="1" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="total_amount" class="form-label">Total Pembayaran</label>
                                <input type="text" class="form-control" id="total_amount_display" readonly>
                                <input type="hidden" id="total_amount" name="total_amount" value="<?php echo $room['price_monthly']; ?>">
                            </div>
                            
                            <button type="submit" class="btn btn-primary">Proses Booking</button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5>Informasi Penting</h5>
                    </div>
                    <div class="card-body">
                        <ul>
                            <li>Pastikan tanggal check-in yang dipilih tersedia</li>
                            <li>Durasi sewa minimal 1 bulan</li>
                            <li>Pembayaran dilakukan setelah booking berhasil</li>
                            <li>Pembatalan mengikuti kebijakan yang berlaku</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="col-md-12">
                <div class="alert alert-warning">Kamar tidak ditemukan.</div>
                <a href="index.php?page=search" class="btn btn-primary">Kembali ke Pencarian</a>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
// Calculate total amount based on duration
document.getElementById('duration_months').addEventListener('input', function() {
    var price = <?php echo $room ? $room['price_monthly'] : 0; ?>;
    var duration = this.value;
    var total = price * duration;
    document.getElementById('total_amount_display').value = 'Rp ' + total.toLocaleString('id-ID');
    document.getElementById('total_amount').value = total;
});

// Set minimum check-in date to today
var today = new Date().toISOString().split('T')[0];
document.getElementById('check_in_date').setAttribute('min', today);
</script>
<?php
$content = ob_get_clean();
include 'views/layouts/main.php';
?>