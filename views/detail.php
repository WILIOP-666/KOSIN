<?php
require_once 'controllers/KostController.php';

$kostDetails = null;
if (isset($_GET['id'])) {
    $kostController = new KostController();
    $kostDetails = $kostController->getDetails($_GET['id']);
}
?>

<?php ob_start(); ?>
<div class="container mt-4">
    <?php if ($kostDetails): ?>
        <div class="row">
            <div class="col-md-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
                        <li class="breadcrumb-item"><a href="index.php?page=search">Cari Kost</a></li>
                        <li class="breadcrumb-item active"><?php echo htmlspecialchars($kostDetails['kost']['name']); ?></li>
                    </ol>
                </nav>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-12">
                <h1><?php echo htmlspecialchars($kostDetails['kost']['name']); ?></h1>
                <p><?php echo htmlspecialchars($kostDetails['kost']['address']); ?></p>
            </div>
        </div>
        
        <!-- Image Gallery -->
        <div class="row mb-4">
            <div class="col-md-12">
                <div style="height: 400px; background-color: #f8f9fa; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-building fs-1 text-secondary"></i>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-8">
                <h3>Deskripsi</h3>
                <p><?php echo htmlspecialchars($kostDetails['kost']['description'] ?: 'Tidak ada deskripsi'); ?></p>
                
                <h3 class="mt-4">Fasilitas</h3>
                <div class="row">
                    <div class="col-md-6">
                        <ul>
                            <li>WiFi</li>
                            <li>AC</li>
                            <li>Kamar Mandi Dalam</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <ul>
                            <li>Dapur Umum</li>
                            <li>Laundry</li>
                            <li>Parkir</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5>Pemilik</h5>
                    </div>
                    <div class="card-body">
                        <p><strong><?php echo htmlspecialchars($kostDetails['kost']['owner_name']); ?></strong></p>
                        <p><i class="bi bi-telephone"></i> <?php echo htmlspecialchars($kostDetails['kost']['owner_phone']); ?></p>
                    </div>
                </div>
                
                <div class="card mt-3">
                    <div class="card-header">
                        <h5>Kamar Tersedia</h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($kostDetails['rooms'])): ?>
                            <?php foreach ($kostDetails['rooms'] as $room): ?>
                                <div class="border-bottom pb-2 mb-2">
                                    <h6>Kamar <?php echo htmlspecialchars($room['room_number']); ?></h6>
                                    <p>Rp <?php echo number_format($room['price_monthly'], 0, ',', '.'); ?>/bulan</p>
                                    <p>Tipe: <?php echo $room['room_type'] == 'single' ? 'Single' : 'Shared'; ?></p>
                                    <a href="index.php?page=booking&room_id=<?php echo $room['room_id']; ?>" class="btn btn-primary btn-sm">Booking Sekarang</a>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p>Tidak ada kamar tersedia saat ini.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="col-md-12">
                <div class="alert alert-warning">Kost tidak ditemukan.</div>
                <a href="index.php?page=search" class="btn btn-primary">Kembali ke Pencarian</a>
            </div>
        </div>
    <?php endif; ?>
</div>
<?php
$content = ob_get_clean();
include 'views/layouts/main.php';
?>