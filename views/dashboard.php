<?php
require_once 'controllers/BookingController.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?page=login");
    exit();
}

$bookingController = new BookingController();
$userBookings = [];

// In a real implementation, we would fetch user bookings from the database
// For now, we'll simulate this
$userBookings = [
    [
        'booking_id' => 1,
        'kost_name' => 'Kost Putri Bali',
        'room_number' => '101',
        'check_in_date' => '2023-10-01',
        'duration_months' => 6,
        'total_amount' => 4800000,
        'status' => 'paid',
        'payment_status' => 'paid'
    ],
    [
        'booking_id' => 2,
        'kost_name' => 'Kost Pria Ubud',
        'room_number' => '201',
        'check_in_date' => '2023-11-01',
        'duration_months' => 12,
        'total_amount' => 6000000,
        'status' => 'pending',
        'payment_status' => 'unpaid'
    ]
];
?>

<?php ob_start(); ?>
<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <h1>Dashboard</h1>
            <p>Selamat datang, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</p>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-3">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Booking Aktif</h5>
                    <p class="card-text display-4">1</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Pembayaran</h5>
                    <p class="card-text">Rp 4.800.000</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-info mb-3">
                <div class="card-body">
                    <h5 class="card-title">Kost Disukai</h5>
                    <p class="card-text display-4">3</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning mb-3">
                <div class="card-body">
                    <h5 class="card-title">Review Ditulis</h5>
                    <p class="card-text display-4">2</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5>Booking Saya</h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($userBookings)): ?>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>ID Booking</th>
                                        <th>Kost</th>
                                        <th>Kamar</th>
                                        <th>Tanggal Check-in</th>
                                        <th>Durasi</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($userBookings as $booking): ?>
                                        <tr>
                                            <td><?php echo $booking['booking_id']; ?></td>
                                            <td><?php echo htmlspecialchars($booking['kost_name']); ?></td>
                                            <td><?php echo htmlspecialchars($booking['room_number']); ?></td>
                                            <td><?php echo date('d M Y', strtotime($booking['check_in_date'])); ?></td>
                                            <td><?php echo $booking['duration_months']; ?> bulan</td>
                                            <td>Rp <?php echo number_format($booking['total_amount'], 0, ',', '.'); ?></td>
                                            <td>
                                                <?php if ($booking['status'] == 'paid'): ?>
                                                    <span class="badge bg-success">Sudah Bayar</span>
                                                <?php elseif ($booking['status'] == 'pending'): ?>
                                                    <span class="badge bg-warning">Menunggu Pembayaran</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary"><?php echo ucfirst($booking['status']); ?></span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <a href="index.php?page=booking-detail&id=<?php echo $booking['booking_id']; ?>" class="btn btn-sm btn-primary">Detail</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p>Anda belum memiliki booking.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
include 'views/layouts/main.php';
?>