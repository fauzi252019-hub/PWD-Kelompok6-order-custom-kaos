<?php
require_once __DIR__ . '/../auth/koneksi.php';

$sql = "SELECT id_bahan, nama_bahan, warna, harga_bahan FROM bahan_kaos ORDER BY id_bahan DESC";
$hasil = mysqli_query($koneksi, $sql);
$role = $_SESSION['role'] ?? 'user';
$status = $_GET['status'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Bahan Kaos</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <nav>
        <a href="../dashboard.php">Dashboard</a>
        <a href="../pelanggan/pelanggan.php">Pelanggan</a>
        <a href="bahan.php">Bahan</a>
        <a href="../sablon/sablon.php">Sablon</a>
        <a href="../order/order.php">Order</a>
        <a href="../auth/logout.php">Logout</a>
    </nav>

    <h1>Data Bahan Kaos</h1>

    <?php if ($status === 'created'): ?><p>Bahan berhasil ditambahkan.</p><?php endif; ?>
    <?php if ($status === 'updated'): ?><p>Bahan berhasil diperbarui.</p><?php endif; ?>
    <?php if ($status === 'deleted'): ?><p>Bahan berhasil dihapus.</p><?php endif; ?>

    <?php if ($role === 'admin'): ?>
        <a href="tambah_bahan.php">+ Tambah Bahan</a>
    <?php endif; ?>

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
        <?php $no = 1; while ($row = mysqli_fetch_assoc($hasil)): ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($row['nama_bahan'], ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?= htmlspecialchars($row['warna'], ENT_QUOTES, 'UTF-8'); ?></td>
            <td>Rp <?= number_format((float)$row['harga_bahan'], 0, ',', '.'); ?></td>
            <td>
            <?php if ($role === 'admin'): ?>
                <a href="edit_bahan.php?id=<?= (int)$row['id_bahan']; ?>">Edit</a>
                <a href="hapus_bahan.php?id=<?= (int)$row['id_bahan']; ?>" onclick="return confirm('Yakin hapus bahan ini?')">Hapus</a>
            <?php else: ?>
                <span>Lihat saja</span>
            <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>