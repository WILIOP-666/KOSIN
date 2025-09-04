<?php
// Check if user is logged in and is an owner
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'owner') {
    header("Location: index.php?page=login");
    exit();
}
?>

<?php ob_start(); ?>
<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <h1>Owner Dashboard</h1>
            <p>Selamat datang, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</p>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-3">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Kost Saya</h5>
                    <p class="card-text display-4">2</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">Kamar Terisi</h5>
                    <p class="card-text display-4">3</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-info mb-3">
                <div class="card-body">
                    <h5 class="card-title">Pendapatan Bulan Ini</h5>
                    <p class="card-text">Rp 2.400.000</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning mb-3">
                <div class="card-body">
                    <h5 class="card-title">Booking Baru</h5>
                    <p class="card-text display-4">2</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5>Properti Saya</h5>
                    <a href="index.php?page=owner/add-kost" class="btn btn-primary">Tambah Kost</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Nama Kost</th>
                                    <th>Alamat</th>
                                    <th>Kota</th>
                                    <th>Kamar Tersedia</th>
                                    <th>Rata-rata Harga</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Kost Putri Bali</td>
                                    <td>Jalan Raya Denpasar No. 123</td>
                                    <td>Denpasar</td>
                                    <td>2</td>
                                    <td>Rp 800.000/bulan</td>
                                    <td><span class="badge bg-success">Aktif</span></td>
                                    <td>
                                        <a href="index.php?page=owner/edit-kost&id=1" class="btn btn-sm btn-primary">Edit</a>
                                        <a href="index.php?page=owner/manage-rooms&id=1" class="btn btn-sm btn-info">Kelola Kamar</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Kost Pria Ubud</td>
                                    <td>Jalan Ubud No. 45</td>
                                    <td>Ubud</td>
                                    <td>1</td>
                                    <td>Rp 500.000/bulan</td>
                                    <td><span class="badge bg-success">Aktif</span></td>
                                    <td>
                                        <a href="index.php?page=owner/edit-kost&id=2" class="btn btn-sm btn-primary">Edit</a>
                                        <a href="index.php?page=owner/manage-rooms&id=2" class="btn btn-sm btn-info">Kelola Kamar</a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5>Booking Terbaru</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>ID Booking</th>
                                    <th>Kost</th>
                                    <th>Kamar</th>
                                    <th>User</th>
                                    <th>Tanggal Check-in</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>Kost Putri Bali</td>
                                    <td>101</td>
                                    <td>Ani Wijaya</td>
                                    <td>01 Okt 2023</td>
                                    <td>Rp 4.800.000</td>
                                    <td><span class="badge bg-success">Sudah Bayar</span></td>
                                    <td>
                                        <a href="index.php?page=owner/booking-detail&id=1" class="btn btn-sm btn-primary">Detail</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>Kost Pria Ubud</td>
                                    <td>201</td>
                                    <td>Budi Santoso</td>
                                    <td>01 Nov 2023</td>
                                    <td>Rp 6.000.000</td>
                                    <td><span class="badge bg-warning">Menunggu Konfirmasi</span></td>
                                    <td>
                                        <a href="index.php?page=owner/booking-detail&id=2" class="btn btn-sm btn-primary">Detail</a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
include 'views/layouts/main.php';
?>