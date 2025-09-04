<?php ob_start(); ?>
<div class="container mt-4">
    <div class="row">
        <div class="col-md-12 text-center">
            <h1 class="display-4">Temukan Kost Impianmu di Bali</h1>
            <p class="lead">Cari, booking, dan bayar kost secara online dengan mudah dan aman</p>
            <a href="index.php?page=search" class="btn btn-primary btn-lg">
                <i class="bi bi-search"></i> Cari Kost Sekarang
            </a>
        </div>
    </div>
    
    <div class="row mt-5">
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <i class="bi bi-search fs-1 text-primary"></i>
                    <h5 class="card-title mt-3">Cari Kost</h5>
                    <p class="card-text">Temukan kost terbaik di lokasi yang kamu inginkan dengan filter yang lengkap.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <i class="bi bi-calendar-check fs-1 text-primary"></i>
                    <h5 class="card-title mt-3">Booking Online</h5>
                    <p class="card-text">Booking kamar kost langsung secara online tanpa ribet.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <i class="bi bi-credit-card fs-1 text-primary"></i>
                    <h5 class="card-title mt-3">Bayar Digital</h5>
                    <p class="card-text">Lakukan pembayaran dengan aman melalui berbagai metode pembayaran digital.</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row mt-5">
        <div class="col-md-12">
            <h3 class="text-center mb-4">Kenapa Memilih Kosin Aja?</h3>
            <div class="row">
                <div class="col-md-3">
                    <div class="text-center">
                        <i class="bi bi-shield-check fs-2 text-success"></i>
                        <h5>Aman</h5>
                        <p>Sistem pembayaran terjamin dan verifikasi pemilik kost</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center">
                        <i class="bi bi-geo-alt fs-2 text-success"></i>
                        <h5>Lokasi Strategis</h5>
                        <p>Kost tersedia di lokasi-lokasi strategis di Bali</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center">
                        <i class="bi bi-stars fs-2 text-success"></i>
                        <h5>Berkualitas</h5>
                        <p>Kost terverifikasi dengan fasilitas yang terjamin</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center">
                        <i class="bi bi-headset fs-2 text-success"></i>
                        <h5>24/7 Support</h5>
                        <p>Layanan customer support siap membantu kapan saja</p>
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