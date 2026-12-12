# KaryaKu — E-Commerce Produk Karya Siswa

## Teknologi
PHP 8+, MySQL/MariaDB, HTML, CSS, JavaScript, Bootstrap 5.3.

## Instalasi XAMPP
1. Ekstrak folder `ecommerce-sekolah` ke `C:\xampp\htdocs\`.
2. Jalankan Apache dan MySQL dari XAMPP.
3. Buka `http://localhost/phpmyadmin`.
4. Import file `database.sql`.
5. Buka `http://localhost/ecommerce-sekolah/`.

## Akun admin awal
- Email: `admin@karyaku.local`
- Password: `password`

Segera ubah password admin setelah login. Akun contoh ini hanya untuk instalasi lokal/demo. Untuk penggunaan online, buat password admin baru dengan `password_hash()` dan jangan gunakan kredensial demo.

## Catatan
- Registrasi publik hanya membuat akun role `user`.
- Admin mengelola produk, kategori, pengguna, dan status pesanan.
- Checkout membuat pesanan berstatus Menunggu; belum ada payment gateway.
- Gambar produk dapat memakai URL gambar atau path relatif yang berada di folder project.
- Fungsi upload gambar dan reset password belum termasuk versi awal.
- Untuk deployment publik, gunakan HTTPS, ubah kredensial database, batasi akses phpMyAdmin, dan lakukan pengujian keamanan.

## Membuat admin dengan password sendiri
Jalankan sementara file PHP berisi:
```php
<?php echo password_hash('PASSWORD_KUAT_ANDA', PASSWORD_DEFAULT);
```
Salin hasil hash, lalu update kolom password akun admin melalui phpMyAdmin.
