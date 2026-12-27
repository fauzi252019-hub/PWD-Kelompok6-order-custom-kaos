//ocid
<?php
require_once __DIR__ . '/../auth/koneksi.php';

$query = mysqli_query($koneksi, "SELECT id_sablon, posisi_sablon, biaya_sablon FROM opsi_sablon ORDER BY id_sablon DESC");

if (!$query) {
    die("Query gagal: " . mysqli_error($koneksi));
}

//$sql = "SELECT id_sablon, posisi_sablon, harga_sablon FROM sablon ORDER BY id_sablon DESC";
//$hasil = mysqli_query($koneksi, $sql);
$role = $_SESSION['role'] ?? 'user';
$status = $_GET['status'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Opsi Sablon</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <nav>
        <a href="../dashboard.php">Dashboard</a>
        <a href="../pelanggan/pelanggan.php">Pelanggan</a>
        <a href="../bahan/bahan.php">Bahan</a>
        <a href="../sablon/sablon.php">Sablon</a>
        <a href="../order/order.php">Order</a>
        <a href="../auth/logout.php">Logout</a>
    </nav>

    <h1>Data Opsi Sablon</h1>

    <?php if ($status === 'created'): ?><p>Opsi sablon berhasil ditambahkan.</p><?php endif; ?>
    <?php if ($status === 'updated'): ?><p>Opsi sablon berhasil diperbarui.</p><?php endif; ?>
    <?php if ($status === 'deleted'): ?><p>Opsi sablon berhasil dihapus.</p><?php endif; ?>

    <?php if ($role === 'admin'): ?>
        <a href="tambah_sablon.php">+ Tambah Opsi Sablon</a>
    <?php endif; ?>

    <table>
        <thead>
        <tr>
            <th>No</th>
            <th>Posisi Sablon</th>
            <th>Harga Sablon</th>
            <th>Aksi</th>
        </tr>
        </thead>
        <tbody>
        <?php $no = 1; while ($row = mysqli_fetch_assoc($query)): ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($row['posisi_sablon']); ?></td>
            <td>Rp <?= number_format((float)$row['biaya_sablon'], 0, ',', '.'); ?></td>
            <td>
            <?php if ($role === 'admin'): ?>
                <a href="edit_sablon.php?id=<?= (int)$row['id_sablon']; ?>">Edit</a>
                <a href="hapus_sablon.php?id=<?= (int)$row['id_sablon']; ?>" onclick="return confirm('Yakin hapus opsi sablon ini?')">Hapus</a>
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