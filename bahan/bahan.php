<?php
require_once __DIR__ . '/../auth/koneksi.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$query = mysqli_query(
    $koneksi,
    "SELECT id_bahan, nama_bahan, warna, harga_bahan FROM bahan_kaos ORDER BY id_bahan DESC"
);

if (!$query) {
    die("Query gagal: " . mysqli_error($koneksi));
}

$role = $_SESSION['role'] ?? 'admin';
$status = $_GET['status'] ?? '';
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Bahan Kaos</title>
    <link rel="stylesheet" href="../asset/style.css">
</head>
<body>
    <nav class="navbar">
        <a href="../dashboard.php">Dashboard</a>
        <a href="../pelanggan/pelanggan.php">Pelanggan</a>
        <a href="bahan.php" class="<?= $currentPage === 'bahan.php' ? 'active' : ''; ?>">Bahan</a>
        <a href="../sablon/sablon.php">Sablon</a>
        <a href="../order/order.php">Order</a>
        <a href="../auth/logout.php">Logout</a>
    </nav>

    <main class="container">
        <h1>Data Bahan Kaos</h1>

        <?php if ($status === 'created'): ?>
            <div class="alert alert-success">Bahan berhasil ditambahkan.</div>
        <?php endif; ?>
        <?php if ($status === 'updated'): ?>
            <div class="alert alert-success">Bahan berhasil diperbarui.</div>
        <?php endif; ?>
        <?php if ($status === 'deleted'): ?>
            <div class="alert alert-success">Bahan berhasil dihapus.</div>
        <?php endif; ?>

        <?php if ($role === 'admin'): ?>
            <a href="tambah_bahan.php" class="btn btn-tambah">+ Tambah Bahan</a>
        <?php endif; ?>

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
                <?php $no = 1; while ($row = mysqli_fetch_assoc($query)): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars((string) ($row['nama_bahan'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?= htmlspecialchars((string) ($row['warna'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                    <td>Rp <?= number_format((float) ($row['harga_bahan'] ?? 0), 0, ',', '.'); ?></td>
                    <td>
                    <?php if ($role === 'admin'): ?>
                        <a href="edit_bahan.php?id=<?= (int) $row['id_bahan']; ?>" class="btn btn-edit btn-sm">Edit</a>
                        <a href="hapus_bahan.php?id=<?= (int) $row['id_bahan']; ?>" class="btn btn-hapus btn-sm" onclick="return confirm('Yakin hapus bahan ini?')">Hapus</a>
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