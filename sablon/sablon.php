<?php
//ocid
require_once __DIR__ . '/../auth/koneksi.php';

$query = mysqli_query($koneksi, "SELECT id_sablon, posisi_sablon, ukuran_sablon, biaya_sablon FROM opsi_sablon ORDER BY id_sablon DESC");

if (!$query) {
    die("Query gagal: " . mysqli_error($koneksi));
}

$role = $_SESSION['role'] ?? 'admin'; // Default role to 'admin' if not set
$status = $_GET['status'] ?? '';
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Opsi Sablon</title>
    <link rel="stylesheet" href="../asset/style.css">
</head>
<body>
    <nav class="navbar">
        <a href="../dashboard.php">Dashboard</a>
        <a href="../pelanggan/pelanggan.php">Pelanggan</a>
        <a href="../bahan/bahan.php">Bahan</a>
        <a href="sablon.php" class="<?= $currentPage === 'sablon.php' ? 'active' : ''; ?>">Sablon</a>
        <a href="../order/order.php">Order</a>
        <a href="../auth/logout.php">Logout</a>
    </nav>

    <main class="container">
        <h1>Data Opsi Sablon</h1>

        <?php if ($status === 'created'): ?>
            <div class="alert alert-success">Opsi sablon berhasil ditambahkan.</div>
        <?php endif; ?>
        <?php if ($status === 'updated'): ?>
            <div class="alert alert-success">Opsi sablon berhasil diperbarui.</div>
        <?php endif; ?>
        <?php if ($status === 'deleted'): ?>
            <div class="alert alert-success">Opsi sablon berhasil dihapus.</div>
        <?php endif; ?>

        <?php if ($role === 'admin'): ?>
            <a href="tambah_sablon.php" class="btn btn-tambah">+ Tambah Opsi Sablon</a>
        <?php endif; ?>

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
                <?php $no = 1; while ($row = mysqli_fetch_assoc($query)): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars((string)$row['posisi_sablon'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?= htmlspecialchars((string)$row['ukuran_sablon'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td>Rp <?= number_format((float)$row['biaya_sablon'], 0, ',', '.'); ?></td>
                    <td>
                    <?php if ($role === 'admin'): ?>
                        <a href="edit_sablon.php?id=<?= (int)$row['id_sablon']; ?>" class="btn btn-edit btn-sm">Edit</a>
                        <a href="hapus_sablon.php?id=<?= (int)$row['id_sablon']; ?>" class="btn btn-hapus btn-sm" onclick="return confirm('Yakin hapus opsi sablon ini?')">Hapus</a>
                    <?php else: ?>
                        <span class="badge">Lihat saja</span>
                    <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>