# Sistem Pemesanan Kaos Custom

Aplikasi web berbasis PHP dan MySQL untuk mengelola data pemesanan kaos custom, meliputi data master (pelanggan, bahan, sablon) serta transaksi order multi-item.

## Anggota Kelompok
- Fauzy Oktavian Etsa Fernanda(250102012)
- Abdul Rasyid Al-Khaeruum (NIM)
- Aurelia Cahaya Ningrat (NIM)

## Fitur Utama
- Login & Logout menggunakan PHP Session (`auth.php`, `login.php`, `proses_login.php`, `logout.php`)
- Dashboard ringkasan data dan 5 order terbaru (`dashboard.php`)
- CRUD Data Master Pelanggan (`pelanggan.php`, `tambah_pelanggan.php`, `edit_pelanggan.php`, `hapus_pelanggan.php`)
- CRUD Data Master Bahan (`bahan.php`, `tambah_bahan.php`, `edit_bahan.php`, `hapus_bahan.php`)
- CRUD Data Master Sablon (`sablon.php`, `tambah_sablon.php`, `edit_sablon.php`, `hapus_sablon.php`)
- CRUD Transaksi Order multi-item (`order.php`, `tambah_order.php`, `edit_order.php`, `hapus_order.php`)
  - Hitung subtotal dan total otomatis menggunakan JavaScript serta hitung ulang di PHP
- Detail Order menggunakan `JOIN` ke tabel `pelanggan`, `bahan`, dan `sablon` (`detail_order.php`)
- Validasi JavaScript pada form tambah/edit dan konfirmasi saat hapus

## Cara Install
1. Letakkan folder project ini di dalam `htdocs` (XAMPP) atau `www` (Laragon).
2. Nyalakan Apache dan MySQL.
3. Buka phpMyAdmin / HeidiSQL, lalu import file `database/kaos_custom.sql` (database `db_kaos_kustom` akan otomatis dibuat beserta tabel dan data awal).
4. Sesuaikan pengaturan koneksi di `koneksi.php` bila perlu (`$host`, `$username`, `$password`, `$database`).
5. Buka browser dan akses `http://localhost/PRAKTIKUM10/ProjectPWD/`.

## Akun Login Default
- **Username:** `makan`
- **Password:** `makan123`
