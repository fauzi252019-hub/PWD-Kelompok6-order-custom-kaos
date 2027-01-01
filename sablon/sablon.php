<?php
include "../config/auth.php";
require_once __DIR__ . '/../auth/koneksi.php';

$query = mysqli_query($koneksi, "SELECT id_sablon, posisi_sablon, ukuran_sablon, biaya_sablon FROM opsi_sablon ORDER BY id_sablon DESC");

if (!$query) {
    die("Query gagal: " . htmlspecialchars(mysqli_error($koneksi)));
}

$status = $_GET['status'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Opsi Sablon - Kaos Custom</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <nav>
        <div>Kaos Custom</div>
        <div>
            <a href="../docs/dashboard.php">Dashboard</a>
            <a href="../pelanggan/pelanggan.php">Pelanggan</a>
            <a href="../bahan/bahan.php">Bahan</a>
            <a href="../sablon/sablon.php" class="active">Sablon</a>
            <a href="../order/order.php">Order</a>
        </div>
        <div>
            <?= htmlspecialchars($_SESSION['nama_lengkap'] ?? ''); ?> |
            <a href="../auth/logout.php" onclick="return confirm('Yakin ingin logout?');">Logout</a>
        </div>
    </nav>

    <div class="container">
        <h1>Data Opsi Sablon</h1>

        <?php if ($status === 'created'): ?><div class="alert alert-success">Opsi sablon berhasil ditambahkan.</div><?php endif; ?>
        <?php if ($status === 'updated'): ?><div class="alert alert-success">Opsi sablon berhasil diperbarui.</div><?php endif; ?>
        <?php if ($status === 'deleted'): ?><div class="alert alert-success">Opsi sablon berhasil dihapus.</div><?php endif; ?>
        <?php if ($status === 'gagal_relasi'): ?><div class="alert alert-danger">Opsi sablon tidak bisa dihapus karena masih digunakan pada data order.</div><?php endif; ?>
        <?php if ($status === 'gagal'): ?><div class="alert alert-danger">Gagal memproses data opsi sablon.</div><?php endif; ?>

        <a class="btn btn-primary" href="tambah_sablon.php">+ Tambah Opsi Sablon</a>

        <div class="table-responsive">
            <table>
                <thead>
                <tr>
                    <th>No</th>
                    <th>Posisi Sablon</th>
                    <th>Ukuran Sablon</th>
                    <th>Biaya Sablon</th>
                    <th>Aksi</th>
                </tr>
                </thead>
                <tbody>
                <?php if (mysqli_num_rows($query) === 0): ?>
                    <tr><td colspan="5">Belum ada data opsi sablon.</td></tr>
                <?php endif; ?>
                <?php $no = 1; while ($row = mysqli_fetch_assoc($query)): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($row['posisi_sablon'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?= htmlspecialchars($row['ukuran_sablon'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td>Rp <?= number_format((float)$row['biaya_sablon'], 0, ',', '.'); ?></td>
                    <td>
                        <a class="btn btn-warning btn-sm" href="edit_sablon.php?id=<?= (int)$row['id_sablon']; ?>">Edit</a>
                        <a class="btn btn-danger btn-sm" href="hapus_sablon.php?id=<?= (int)$row['id_sablon']; ?>" onclick="return confirm('Yakin hapus opsi sablon ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
