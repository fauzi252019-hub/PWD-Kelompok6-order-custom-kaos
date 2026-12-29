<?php
include "../config/auth.php";
require_once "../admin dan koneksi/koneksi.php";

function hitung($koneksi, $sql)
{
    $hasil = mysqli_query($koneksi, $sql);
    if (!$hasil) {
        die("Query error: " . htmlspecialchars(mysqli_error($koneksi)));
    }
    $r = mysqli_fetch_row($hasil);
    return (float) ($r[0] ?? 0);
}

$jml_pelanggan = (int) hitung($koneksi, "SELECT COUNT(*) FROM pelanggan");
$jml_bahan     = (int) hitung($koneksi, "SELECT COUNT(*) FROM bahan_kaos");
$jml_sablon    = (int) hitung($koneksi, "SELECT COUNT(*) FROM opsi_sablon");
$jml_order     = (int) hitung($koneksi, "SELECT COUNT(*) FROM orders");
$pendapatan    = hitung($koneksi, "
    SELECT COALESCE(SUM((b.harga_bahan + s.biaya_sablon) * d.jumlah), 0)
    FROM orders o
    JOIN detail_order d ON d.id_order = o.id_order
    JOIN bahan_kaos b ON b.id_bahan = d.id_bahan
    JOIN opsi_sablon s ON s.id_sablon = d.id_sablon
    WHERE o.status_order = 'Selesai'
");

// 5 order terbaru (JOIN ke pelanggan dan hitung total dari detail_order)
$terbaru = mysqli_query($koneksi, "
    SELECT o.id_order, o.kode_order, o.tanggal_order, o.status_order, p.nama_pelanggan,
           COALESCE(SUM((b.harga_bahan + s.biaya_sablon) * d.jumlah), 0) AS total
    FROM orders o
    JOIN pelanggan p ON p.id_pelanggan = o.id_pelanggan
    LEFT JOIN detail_order d ON d.id_order = o.id_order
    LEFT JOIN bahan_kaos b ON b.id_bahan = d.id_bahan
    LEFT JOIN opsi_sablon s ON s.id_sablon = d.id_sablon
    GROUP BY o.id_order, o.kode_order, o.tanggal_order, o.status_order, p.nama_pelanggan
    ORDER BY o.tanggal_order DESC, o.id_order DESC
    LIMIT 5
");
if (!$terbaru) {
    die("Query error: " . htmlspecialchars(mysqli_error($koneksi)));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Kaos Custom</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="navbar">
        <div class="brand">Kaos Custom</div>
        <ul>
            <li><a href="dashboard.php" class="aktif">Dashboard</a></li>
            <li><a href="../pelanggan/pelanggan.php">Pelanggan</a></li>
            <li><a href="../bahan/bahan.php">Bahan</a></li>
            <li><a href="../sablon/sablon.php">Sablon</a></li>
            <li><a href="../order/order.php">Order</a></li>
        </ul>
        <div class="user">
            <?php echo htmlspecialchars($_SESSION["nama_lengkap"] ?? ""); ?> |
            <a href="../auth/logout.php" onclick="return confirm('Yakin ingin logout?');">Logout</a>
        </div>
    </div>

    <div class="container">
        <h1>Dashboard</h1>
        <p>Selamat datang, <b><?php echo htmlspecialchars($_SESSION["nama_lengkap"] ?? ""); ?></b>.</p>

        <div class="kartu-grid">
            <a class="kartu" href="../pelanggan/pelanggan.php"><span><?php echo $jml_pelanggan; ?></span>Pelanggan</a>
            <a class="kartu" href="../bahan/bahan.php"><span><?php echo $jml_bahan; ?></span>Bahan Kaos</a>
            <a class="kartu" href="../sablon/sablon.php"><span><?php echo $jml_sablon; ?></span>Opsi Sablon</a>
            <a class="kartu" href="../order/order.php"><span><?php echo $jml_order; ?></span>Order</a>
            <div class="kartu kartu-lebar"><span>Rp <?php echo number_format($pendapatan, 0, ",", "."); ?></span>Pendapatan (Selesai)</div>
        </div>

        <h2>Order Terbaru</h2>
        <table class="tabel">
            <thead>
                <tr>
                    <th>Kode Order</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Status</th>
                    <th>Total</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (mysqli_num_rows($terbaru) === 0) { ?>
                <tr><td colspan="6" class="kosong">Belum ada data order.</td></tr>
            <?php } ?>
            <?php while ($o = mysqli_fetch_assoc($terbaru)) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($o["kode_order"]); ?></td>
                    <td><?php echo htmlspecialchars(date("d-m-Y H:i", strtotime($o["tanggal_order"]))); ?></td>
                    <td><?php echo htmlspecialchars($o["nama_pelanggan"]); ?></td>
                    <td><span class="status status-<?php echo strtolower(htmlspecialchars($o["status_order"])); ?>"><?php echo htmlspecialchars($o["status_order"]); ?></span></td>
                    <td>Rp <?php echo number_format($o["total"], 0, ",", "."); ?></td>
                    <td><a class="btn btn-kecil" href="../order/detail_order.php?id=<?php echo (int) $o["id_order"]; ?>">Detail</a></td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>
