-- Database: db_kaos_kustom
CREATE DATABASE IF NOT EXISTS `db_kaos_kustom` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `db_kaos_kustom`;



-- Tabel users untuk login admin
CREATE TABLE `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `nama_lengkap` VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

-- Akun default: admin / admin123
INSERT INTO `users` (`username`, `password`, `nama_lengkap`) VALUES
('admin', '$2y$10$Z7ER8rc3.jjFWIqs71ash./zaq1UMbW7gTdRTCz5o7nYNwr3xsKrm', 'Administrator');

-- 1. Tabel pelanggan
CREATE TABLE `pelanggan` (
    `id_pelanggan` INT AUTO_INCREMENT PRIMARY KEY,
    `nama_pelanggan` VARCHAR(100) NOT NULL,
    `no_hp` VARCHAR(20) NOT NULL,
    `alamat_lengkap` TEXT NOT NULL
) ENGINE=InnoDB;

INSERT INTO `pelanggan` (`nama_pelanggan`, `no_hp`, `alamat_lengkap`) VALUES
('Budi Jawara', '081234567890', 'Jl. Merdeka No. 10, Purwokerto'),
('Siti Nur Aminah', '085678901234', 'Jl. Sudirman No. 25, Cilacap'),
('Andi Wijaya', '082198765432', 'Jl. Ahmad Yani No. 5, Banyumas');

-- 2. Tabel bahan_kaos
CREATE TABLE `bahan_kaos` (
    `id_bahan` INT AUTO_INCREMENT PRIMARY KEY,
    `nama_bahan` VARCHAR(60) NOT NULL,
    `warna` VARCHAR(30) NOT NULL,
    `harga_bahan` DECIMAL(10,2) NOT NULL
) ENGINE=InnoDB;

INSERT INTO `bahan_kaos` (`nama_bahan`, `warna`, `harga_bahan`) VALUES
('Cotton Combed 30s', 'Hitam', 45000.00),
('Cotton Combed 24s', 'Putih', 52000.00),
('Cotton Combed 20s', 'Navy', 58000.00),
('Cotton Bamboo 30s', 'Abu-abu', 65000.00);

-- 3. Tabel opsi_sablon
CREATE TABLE `opsi_sablon` (
    `id_sablon` INT AUTO_INCREMENT PRIMARY KEY,
    `posisi_sablon` VARCHAR(80) NOT NULL,
    `ukuran_sablon` VARCHAR(40) NOT NULL,
    `biaya_sablon` DECIMAL(10,2) NOT NULL
) ENGINE=InnoDB;

INSERT INTO `opsi_sablon` (`posisi_sablon`, `ukuran_sablon`, `biaya_sablon`) VALUES
('Dada Kiri', 'Logo (10x10 cm)', 15000.00),
('Depan Tengah', 'A4 (21x30 cm)', 25000.00),
('Belakang Punggung', 'A3 (30x42 cm)', 35000.00),
('Depan + Belakang', 'A4 + A3', 50000.00);

-- 4. Tabel orders
CREATE TABLE `orders` (
    `id_order` INT AUTO_INCREMENT PRIMARY KEY,
    `kode_order` VARCHAR(30) NOT NULL UNIQUE,
    `id_pelanggan` INT NOT NULL,
    `tanggal_order` DATETIME NOT NULL,
    `status_order` ENUM('Pending', 'Diproses', 'Selesai', 'Batal') NOT NULL DEFAULT 'Pending',
    CONSTRAINT `fk_orders_pelanggan`
        FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan`(`id_pelanggan`)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- 5. Tabel detail_order
CREATE TABLE `detail_order` (
    `id_detail` INT AUTO_INCREMENT PRIMARY KEY,
    `id_order` INT NOT NULL,
    `id_bahan` INT NOT NULL,
    `id_sablon` INT NOT NULL,
    `ukuran` ENUM('S', 'M', 'L', 'XL', 'XXL') NOT NULL,
    `jumlah` INT NOT NULL,
    `file_desain` VARCHAR(255) NULL,
    CONSTRAINT `fk_detail_orders`
        FOREIGN KEY (`id_order`) REFERENCES `orders`(`id_order`)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT `fk_detail_bahan_kaos`
        FOREIGN KEY (`id_bahan`) REFERENCES `bahan_kaos`(`id_bahan`)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT `fk_detail_opsi_sablon`
        FOREIGN KEY (`id_sablon`) REFERENCES `opsi_sablon`(`id_sablon`)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Contoh data order
INSERT INTO `orders` (`kode_order`, `id_pelanggan`, `tanggal_order`, `status_order`) VALUES
('ORD-20261201-001', 1, '2026-12-01 09:30:00', 'Selesai'),
('ORD-20261205-002', 2, '2026-12-05 14:15:00', 'Diproses');

INSERT INTO `detail_order` (`id_order`, `id_bahan`, `id_sablon`, `ukuran`, `jumlah`, `file_desain`) VALUES
(1, 1, 1, 'L', 3, 'logo_komunitas.png'),
(2, 2, 2, 'M', 2, 'desain_event.png');
