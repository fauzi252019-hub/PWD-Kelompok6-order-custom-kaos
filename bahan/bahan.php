<?php
include "../config/auth.php";
require_once __DIR__ . '/../auth/koneksi.php';

$sql = "SELECT id_bahan, nama_bahan, warna, harga_bahan FROM bahan_kaos ORDER BY id_bahan DESC";
$hasil = mysqli_query($koneksi, $sql);
if (!$hasil) {
    die("Query gagal: " . htmlspecialchars(mysqli_error($koneksi)));
}

$status = $_GET['status'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Bahan Kaos - Kaos Custom</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <nav>
        <div>Kaos Custom</div>
        <div>
            <a href="../docs/dashboard.php">Dashboard</a>
            <a href="../pelanggan/pelanggan.php">Pelanggan</a>
            <a href="bahan.php" class="active">Bahan</a>
            <a href="../sablon/sablon.php">Sablon</a>
            <a href="../order/order.php">Order</a>
        </div>
        <div>
            <?= htmlspecialchars($_SESSION['nama_lengkap'] ?? ''); ?> |
            <a href="../auth/logout.php" onclick="return confirm('Yakin ingin logout?');">Logout</a>
        </div>
    </nav>

    <div class="container">
        <h1>Data Bahan Kaos</h1>

        <?php if ($status === 'created'): ?><div class="alert alert-success">Bahan berhasil ditambahkan.</div><?php endif; ?>
        <?php if ($status === 'updated'): ?><div class="alert alert-success">Bahan berhasil diperbarui.</div><?php endif; ?>
        <?php if ($status === 'deleted'): ?><div class="alert alert-success">Bahan berhasil dihapus.</div><?php endif; ?>
        <?php if ($status === 'gagal_relasi'): ?><div class="alert alert-danger">Bahan tidak bisa dihapus karena masih digunakan pada data order.</div><?php endif; ?>
        <?php if ($status === 'gagal'): ?><div class="alert alert-danger">Gagal memproses data bahan.</div><?php endif; ?>

        <a class="btn btn-primary" href="tambah_bahan.php">+ Tambah Bahan</a>

        <div class="table-responsive">
            <table>
                <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Bahan</th>
                    <th>Warna</th>
                    <th>Harga Bahan</th>
                    <th>Aksi</th>
                </tr>
                </thead>
                <tbody>
                <?php if (mysqli_num_rows($hasil) === 0): ?>
                    <tr><td colspan="5">Belum ada data bahan kaos.</td></tr>
                <?php endif; ?>
                <?php $no = 1; while ($row = mysqli_fetch_assoc($hasil)): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($row['nama_bahan'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?= htmlspecialchars($row['warna'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td>Rp <?= number_format((float)$row['harga_bahan'], 0, ',', '.'); ?></td>
                    <td>
                        <a class="btn btn-warning btn-sm" href="edit_bahan.php?id=<?= (int)$row['id_bahan']; ?>">Edit</a>
                        <a class="btn btn-danger btn-sm" href="hapus_bahan.php?id=<?= (int)$row['id_bahan']; ?>" onclick="return confirm('Yakin hapus bahan ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
