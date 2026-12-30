<?php
//include "../config/auth.php";
require_once __DIR__ . "/../auth/koneksi.php";

$status = $_GET["status"] ?? "";

$sql = "SELECT o.id_order, o.kode_order, p.nama_pelanggan,
        o.tanggal_order, o.status_order
        FROM orders o
        JOIN pelanggan p ON o.id_pelanggan = p.id_pelanggan
        ORDER BY o.id_order DESC";

$hasil = mysqli_query($koneksi, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Order - Kaos Custom</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="navbar">
    <div class="brand">Kaos Custom</div>
    <ul>
        <li><a href="../docs/dashboard.php">Dashboard</a></li>
        <li><a href="../pelanggan/pelanggan.php">Pelanggan</a></li>
        <li><a href="../bahan/bahan.php">Bahan</a></li>
        <li><a href="../sablon/sablon.php">Sablon</a></li>
        <li><a href="../order/order.php" class="aktif">Order</a></li>
    </ul>
    <div class="user">
        <?= htmlspecialchars($_SESSION["nama_lengkap"] ?? ""); ?> |
        <a href="../auth/logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <h1>Data Order</h1>
    <a class="btn btn-primary" href="tambah_order.php">+ Tambah Order</a>

    <table class="tabel">
        <tr>
            <th>No</th><th>Kode Order</th><th>Pelanggan</th>
            <th>Tanggal</th><th>Status</th><th>Aksi</th>
        </tr>
        <?php $no = 1; while ($row = mysqli_fetch_assoc($hasil)) { ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($row["kode_order"]); ?></td>
            <td><?= htmlspecialchars($row["nama_pelanggan"]); ?></td>
            <td><?= htmlspecialchars($row["tanggal_order"]); ?></td>
            <td><?= htmlspecialchars($row["status_order"]); ?></td>
            <td>
                <a class="btn btn-warning btn-kecil" href="detail_order.php?id=<?= $row["id_order"]; ?>">Detail</a>
                <a class="btn btn-warning btn-kecil" href="edit_order.php?id=<?= $row["id_order"]; ?>">Edit</a>
                <a class="btn btn-danger btn-kecil" href="hapus_order.php?id=<?= $row["id_order"]; ?>" onclick="return confirm('Yakin hapus order?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>