<?php
require_once 'controllers/KostController.php';
$kostController = new KostController();
$kost_list = $kostController->search();
?>

<?php ob_start(); ?>
<div class="container mt-4">
    <h1 class="mb-4">Cari Kost di Bali</h1>
    
    <!-- Form Filter -->
    <form method="GET" class="mb-4">
        <input type="hidden" name="page" value="search">
        <div class="row">
            <div class="col-md-3">
                <select name="city" class="form-select">
                    <option value="">Pilih Kota</option>
                    <option value="Denpasar" <?php echo (isset($_GET['city']) && $_GET['city'] == 'Denpasar') ? 'selected' : ''; ?>>Denpasar</option>
                    <option value="Ubud" <?php echo (isset($_GET['city']) && $_GET['city'] == 'Ubud') ? 'selected' : ''; ?>>Ubud</option>
                    <option value="Canggu" <?php echo (isset($_GET['city']) && $_GET['city'] == 'Canggu') ? 'selected' : ''; ?>>Canggu</option>
                    <option value="Sanur" <?php echo (isset($_GET['city']) && $_GET['city'] == 'Sanur') ? 'selected' : ''; ?>>Sanur</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="number" name="min_price" class="form-control" placeholder="Harga Min" value="<?php echo isset($_GET['min_price']) ? $_GET['min_price'] : ''; ?>">
            </div>
            <div class="col-md-2">
                <input type="number" name="max_price" class="form-control" placeholder="Harga Max" value="<?php echo isset($_GET['max_price']) ? $_GET['max_price'] : ''; ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary">Cari</button>
            </div>
        </div>
    </form>

    <!-- Hasil Pencarian -->
    <div class="row">
        <?php while ($kost = $kost_list->fetch(PDO::FETCH_ASSOC)): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div style="height: 200px; overflow: hidden;">
                        <div class="bg-secondary" style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: white;">
                            <i class="bi bi-building fs-1"></i>
                        </div>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($kost['name']); ?></h5>
                        <p class="card-text">📍 <?php echo htmlspecialchars($kost['area']); ?>, <?php echo htmlspecialchars($kost['city']); ?></p>
                        <p class="card-text">💰 Mulai dari Rp <?php echo number_format($kost['min_price'], 0, ',', '.'); ?>/bulan</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                ⭐ <?php echo $kost['avg_rating'] ? number_format($kost['avg_rating'], 1) : '0.0'; ?> (<?php echo $kost['total_reviews']; ?> ulasan)
                            </div>
                            <a href="index.php?page=detail&id=<?php echo $kost['kost_id']; ?>" class="btn btn-primary btn-sm">Lihat Detail</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>
<?php
$content = ob_get_clean();
include 'views/layouts/main.php';
?>