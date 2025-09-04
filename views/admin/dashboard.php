<?php
// Check if user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: index.php?page=login");
    exit();
}
?>

<?php ob_start(); ?>
<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <h1>Admin Dashboard</h1>
            <p>Selamat datang, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</p>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-3">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Users</h5>
                    <p class="card-text display-4">150</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Kost</h5>
                    <p class="card-text display-4">25</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-info mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Booking</h5>
                    <p class="card-text display-4">80</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning mb-3">
                <div class="card-body">
                    <h5 class="card-title">Pendapatan</h5>
                    <p class="card-text">Rp 12.500.000</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5>Verifikasi Owner</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Telepon</th>
                                    <th>Tanggal Daftar</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Susi Purnama</td>
                                    <td>susi@email.com</td>
                                    <td>081234567893</td>
                                    <td>15 Sep 2023</td>
                                    <td><span class="badge bg-warning">Pending</span></td>
                                    <td>
                                        <button class="btn btn-sm btn-success">Verifikasi</button>
                                        <button class="btn btn-sm btn-danger">Tolak</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Dewa Putra</td>
                                    <td>dewa@email.com</td>
                                    <td>081234567894</td>
                                    <td>18 Sep 2023</td>
                                    <td><span class="badge bg-warning">Pending</span></td>
                                    <td>
                                        <button class="btn btn-sm btn-success">Verifikasi</button>
                                        <button class="btn btn-sm btn-danger">Tolak</button>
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
                    <h5>Verifikasi Kost</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Nama Kost</th>
                                    <th>Pemilik</th>
                                    <th>Alamat</th>
                                    <th>Tanggal Upload</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Kost Mahasiswa Udayana</td>
                                    <td>Susi Purnama</td>
                                    <td>Jalan Udayana No. 10</td>
                                    <td>16 Sep 2023</td>
                                    <td><span class="badge bg-warning">Pending</span></td>
                                    <td>
                                        <button class="btn btn-sm btn-success">Verifikasi</button>
                                        <button class="btn btn-sm btn-danger">Tolak</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Kost Putra Jimbaran</td>
                                    <td>Dewa Putra</td>
                                    <td>Jalan Jimbaran No. 5</td>
                                    <td>19 Sep 2023</td>
                                    <td><span class="badge bg-warning">Pending</span></td>
                                    <td>
                                        <button class="btn btn-sm btn-success">Verifikasi</button>
                                        <button class="btn btn-sm btn-danger">Tolak</button>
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