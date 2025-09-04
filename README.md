# Kosin Aja - Platform Pencarian dan Booking Kost

Aplikasi web berbasis PHP untuk mencari, memesan, dan membayar kost secara online.

## Fitur Utama

### User (Pencari Kost)
- Registrasi & Login dengan validasi email
- Pencarian & Filter (lokasi, harga, fasilitas, rating)
- Detail Kost dengan galeri foto
- Booking Online dengan kalender ketersediaan
- Pembayaran Digital
- Rating & Review setelah masa sewa
- Dashboard User untuk tracking booking dan pembayaran

### Owner (Pemilik Kost)
- Dashboard Owner untuk manajemen properti
- Upload Kost dengan multiple foto dan deskripsi
- Manajemen Kamar (status, harga, fasilitas)
- Kelola Booking dan konfirmasi pembayaran
- Laporan Keuangan bulanan/tahunan
- Notifikasi booking masuk dan pembayaran

### Admin
- Dashboard Admin untuk overview seluruh sistem
- Verifikasi Owner dan properti kost
- Moderasi Review dan konten
- Laporan Sistem dan analitik
- Manajemen Komisi dari setiap transaksi

## Tech Stack

- **Backend**: PHP 8.1+
- **Database**: MySQL 8.0
- **Frontend**: HTML5, CSS3, JavaScript, Bootstrap 5
- **Payment Gateway**: Midtrans API (disimulasikan)
- **Maps**: Google Maps API (placeholder)

## Struktur Folder

```
kosin-aja/
├── application/
│   ├── controllers/
│   ├── models/
│   ├── views/
│   └── config/
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
├── uploads/
│   └── kost_photos/
├── database/
│   └── kosin_aja.sql
└── index.php
```

## Instalasi

1. **Prasyarat Sistem**
   - PHP 8.1+
   - MySQL 8.0+
   - Apache 2.4+

2. **Setup Database**
   - Buat database baru dengan nama `kosin_aja`
   - Import file `database/kosin_aja.sql` ke database tersebut

3. **Konfigurasi**
   - Sesuaikan pengaturan database di `config/database.php`
   - Sesuaikan pengaturan aplikasi di `config/app.php`

4. **Menjalankan Aplikasi**
   - Letakkan folder aplikasi di direktori web server (htdocs)
   - Akses aplikasi melalui browser: `http://localhost/kosin-aja/`

## Penggunaan

1. **User Default**
   - Email: user@kosinaja.com
   - Password: password

2. **Owner Default**
   - Email: owner@kosinaja.com
   - Password: password

3. **Admin Default**
   - Email: admin@kosinaja.com
   - Password: password

## Development

### Struktur Database

- **users**: Data pengguna (user, owner, admin)
- **kost**: Data kost yang diunggah oleh owner
- **rooms**: Data kamar dalam setiap kost
- **bookings**: Data booking yang dilakukan user
- **payments**: Data pembayaran untuk setiap booking
- **reviews**: Data review dan rating dari user

## Integrasi Payment Gateway

Aplikasi ini menggunakan Midtrans sebagai payment gateway. Untuk integrasi penuh:
1. Daftar akun di Midtrans
2. Dapatkan API keys
3. Ganti placeholder keys di `config/app.php`
4. Implementasikan callback handler untuk notifikasi pembayaran

## Lisensi

Aplikasi ini dikembangkan untuk tujuan edukasi dan demonstrasi.