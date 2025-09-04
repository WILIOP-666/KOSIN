<?php ob_start(); ?>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8 text-center">
            <div class="display-1">404</div>
            <h1>Halaman Tidak Ditemukan</h1>
            <p class="lead">Maaf, halaman yang Anda cari tidak tersedia.</p>
            <a href="index.php" class="btn btn-primary">Kembali ke Beranda</a>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
include 'views/layouts/main.php';
?>