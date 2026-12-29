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
('admin', '$2y$10$MoO.XrRFSBZXRhHjnTk.xOU9/kmk92kGJmGEz2AS3YTy8U4q90sg2', 'Administrator');

-- 1. Tabel pelanggan
CREATE TABLE `pelanggan` (
    `id_pelanggan` INT AUTO_INCREMENT PRIMARY KEY,
    `nama_pelanggan` VARCHAR(100) NOT NULL,
    `no_hp` VARCHAR(20) NOT NULL,
    `alamat_lengkap` TEXT NOT NULL
) ENGINE=InnoDB;


-- 2. Tabel bahan_kaos
CREATE TABLE `bahan_kaos` (
    `id_bahan` INT AUTO_INCREMENT PRIMARY KEY,
    `nama_bahan` VARCHAR(60) NOT NULL,
    `warna` VARCHAR(30) NOT NULL,
    `harga_bahan` DECIMAL(10,2) NOT NULL
) ENGINE=InnoDB;


-- 3. Tabel opsi_sablon
CREATE TABLE `opsi_sablon` (
    `id_sablon` INT AUTO_INCREMENT PRIMARY KEY,
    `posisi_sablon` VARCHAR(80) NOT NULL,
    `ukuran_sablon` VARCHAR(40) NOT NULL,
    `biaya_sablon` DECIMAL(10,2) NOT NULL
) ENGINE=InnoDB;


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
