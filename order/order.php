<?php
include "../config/auth.php";
require_once __DIR__ . "/../auth/koneksi.php";

$status = $_GET["status"] ?? "";

$sql = "SELECT o.id_order, o.kode_order, p.nama_pelanggan,
        o.tanggal_order, o.status_order
        FROM orders o
        JOIN pelanggan p ON o.id_pelanggan = p.id_pelanggan
        ORDER BY o.id_order DESC";

$hasil = mysqli_query($koneksi, $sql);
if (!$hasil) {
    die("Query gagal: " . htmlspecialchars(mysqli_error($koneksi)));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Order - Kaos Custom</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<nav>
    <div>Kaos Custom</div>
    <div>
        <a href="../docs/dashboard.php">Dashboard</a>
        <a href="../pelanggan/pelanggan.php">Pelanggan</a>
        <a href="../bahan/bahan.php">Bahan</a>
        <a href="../sablon/sablon.php">Sablon</a>
        <a href="order.php" class="active">Order</a>
    </div>
    <div>
        <?= htmlspecialchars($_SESSION["nama_lengkap"] ?? ""); ?> |
        <a href="../auth/logout.php" onclick="return confirm('Yakin ingin logout?');">Logout</a>
    </div>
</nav>

<div class="container">
    <h1>Data Order</h1>

    <?php if ($status === "created"): ?><div class="alert alert-success">Order berhasil ditambahkan.</div><?php endif; ?>
    <?php if ($status === "updated"): ?><div class="alert alert-success">Order berhasil diperbarui.</div><?php endif; ?>
    <?php if ($status === "deleted"): ?><div class="alert alert-success">Order berhasil dihapus.</div><?php endif; ?>
    <?php if ($status === "gagal"): ?><div class="alert alert-danger">Gagal memproses data order.</div><?php endif; ?>

    <a class="btn btn-primary" href="tambah_order.php">+ Tambah Order</a>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Order</th>
                    <th>Pelanggan</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($hasil) === 0): ?>
                    <tr><td colspan="6">Belum ada data order.</td></tr>
                <?php endif; ?>
                <?php $no = 1; while ($row = mysqli_fetch_assoc($hasil)): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($row["kode_order"], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?= htmlspecialchars($row["nama_pelanggan"], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?= htmlspecialchars(date("d-m-Y H:i", strtotime($row["tanggal_order"]))); ?></td>
                    <td><span class="badge"><?= htmlspecialchars($row["status_order"], ENT_QUOTES, 'UTF-8'); ?></span></td>
                    <td>
                        <a class="btn btn-primary btn-sm" href="detail_order.php?id=<?= (int)$row["id_order"]; ?>">Detail</a>
                        <a class="btn btn-warning btn-sm" href="edit_order.php?id=<?= (int)$row["id_order"]; ?>">Edit</a>
                        <a class="btn btn-danger btn-sm" href="hapus_order.php?id=<?= (int)$row["id_order"]; ?>" onclick="return confirm('Yakin hapus order ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
