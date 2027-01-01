<?php
include "../config/auth.php";
require_once __DIR__ . "/../auth/koneksi.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header("Location: bahan.php");
    exit();
}

$query = "SELECT id_bahan, nama_bahan, warna, harga_bahan FROM bahan_kaos WHERE id_bahan = ?";
$stmt = mysqli_prepare($koneksi, $query);
if (!$stmt) {
    die("Query error: " . htmlspecialchars(mysqli_error($koneksi)));
}
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$data) {
    die("Data bahan tidak ditemukan. <a href='bahan.php'>Kembali</a>");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Bahan Kaos - Kaos Custom</title>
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
        <h1>Edit Bahan Kaos</h1>

        <form action="proses_edit_bahan.php" method="POST">
            <input type="hidden" name="id_bahan" value="<?= (int)$data['id_bahan']; ?>">

            <div class="form-group">
                <label for="nama_bahan">Nama Bahan</label>
                <input type="text" id="nama_bahan" name="nama_bahan" maxlength="60" value="<?= htmlspecialchars($data['nama_bahan'], ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>

            <div class="form-group">
                <label for="warna">Warna</label>
                <input type="text" id="warna" name="warna" maxlength="30" value="<?= htmlspecialchars($data['warna'], ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>

            <div class="form-group">
                <label for="harga_bahan">Harga Bahan (Rp)</label>
                <input type="number" id="harga_bahan" name="harga_bahan" min="0" step="any" value="<?= htmlspecialchars($data['harga_bahan'], ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="bahan.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>
