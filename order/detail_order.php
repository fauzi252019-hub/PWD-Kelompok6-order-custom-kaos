<?php
include "../config/auth.php";
require_once __DIR__ . "/../auth/koneksi.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header("Location: order.php");
    exit();
}

$stmt = mysqli_prepare(
    $koneksi,
    "SELECT o.id_order, o.kode_order, o.tanggal_order, o.status_order,
            p.nama_pelanggan, p.no_hp, p.alamat_lengkap
     FROM orders o
     JOIN pelanggan p ON o.id_pelanggan = p.id_pelanggan
     WHERE o.id_order = ?"
);
if (!$stmt) {
    die("Query error: " . htmlspecialchars(mysqli_error($koneksi)));
}
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$order = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$order) {
    die("Data order tidak ditemukan. <a href='order.php'>Kembali</a>");
}

$stmt_detail = mysqli_prepare(
    $koneksi,
    "SELECT d.id_detail, d.ukuran, d.jumlah, d.file_desain,
            b.nama_bahan, b.warna, b.harga_bahan,
            s.posisi_sablon, s.ukuran_sablon, s.biaya_sablon
     FROM detail_order d
     JOIN bahan_kaos b ON d.id_bahan = b.id_bahan
     JOIN opsi_sablon s ON d.id_sablon = s.id_sablon
     WHERE d.id_order = ?
     ORDER BY d.id_detail ASC"
);
if (!$stmt_detail) {
    die("Query error: " . htmlspecialchars(mysqli_error($koneksi)));
}
mysqli_stmt_bind_param($stmt_detail, "i", $id);
mysqli_stmt_execute($stmt_detail);
$details = mysqli_stmt_get_result($stmt_detail);
mysqli_stmt_close($stmt_detail);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Order <?= htmlspecialchars($order['kode_order'], ENT_QUOTES, 'UTF-8'); ?> - Kaos Custom</title>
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
    <h1>Detail Order: <?= htmlspecialchars($order['kode_order'], ENT_QUOTES, 'UTF-8'); ?></h1>

    <p><strong>Pelanggan:</strong> <?= htmlspecialchars($order['nama_pelanggan'], ENT_QUOTES, 'UTF-8'); ?></p>
    <p><strong>No HP:</strong> <?= htmlspecialchars($order['no_hp'], ENT_QUOTES, 'UTF-8'); ?></p>
    <p><strong>Alamat:</strong> <?= nl2br(htmlspecialchars($order['alamat_lengkap'], ENT_QUOTES, 'UTF-8')); ?></p>
    <p><strong>Tanggal Order:</strong> <?= htmlspecialchars(date("d-m-Y H:i", strtotime($order['tanggal_order']))); ?></p>
    <p><strong>Status:</strong> <span class="badge"><?= htmlspecialchars($order['status_order'], ENT_QUOTES, 'UTF-8'); ?></span></p>

    <h2>Daftar Item</h2>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Bahan (Warna)</th>
                    <th>Sablon (Ukuran)</th>
                    <th>Ukuran Kaos</th>
                    <th>Jumlah</th>
                    <th>Harga Satuan</th>
                    <th>Subtotal</th>
                    <th>File Desain</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $total = 0;
                if (mysqli_num_rows($details) === 0):
                ?>
                    <tr><td colspan="8">Belum ada item pada order ini.</td></tr>
                <?php
                endif;
                while ($d = mysqli_fetch_assoc($details)):
                    $harga_satuan = (float)$d['harga_bahan'] + (float)$d['biaya_sablon'];
                    $subtotal = $harga_satuan * (int)$d['jumlah'];
                    $total += $subtotal;
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($d['nama_bahan'], ENT_QUOTES, 'UTF-8'); ?> (<?= htmlspecialchars($d['warna'], ENT_QUOTES, 'UTF-8'); ?>)</td>
                    <td><?= htmlspecialchars($d['posisi_sablon'], ENT_QUOTES, 'UTF-8'); ?> (<?= htmlspecialchars($d['ukuran_sablon'], ENT_QUOTES, 'UTF-8'); ?>)</td>
                    <td><?= htmlspecialchars($d['ukuran'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?= (int)$d['jumlah']; ?></td>
                    <td>Rp <?= number_format($harga_satuan, 0, ',', '.'); ?></td>
                    <td>Rp <?= number_format($subtotal, 0, ',', '.'); ?></td>
                    <td>
                        <?php if (!empty($d['file_desain'])): ?>
                            <a href="../uploads/<?= htmlspecialchars($d['file_desain'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener">Lihat File</a>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="6" style="text-align: right;">Total</th>
                    <th colspan="2">Rp <?= number_format($total, 0, ',', '.'); ?></th>
                </tr>
            </tfoot>
        </table>
    </div>

    <div class="form-actions">
        <a class="btn btn-warning" href="edit_order.php?id=<?= (int)$order['id_order']; ?>">Edit Order</a>
        <a class="btn btn-secondary" href="order.php">Kembali ke Daftar Order</a>
    </div>
</div>

</body>
</html>
