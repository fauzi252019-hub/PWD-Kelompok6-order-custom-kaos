<?php
include "../config/auth.php";
require_once __DIR__ . "/../auth/koneksi.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header("Location: sablon.php");
    exit();
}

$query = "SELECT id_sablon, posisi_sablon, ukuran_sablon, biaya_sablon FROM opsi_sablon WHERE id_sablon = ?";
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
    die("Data opsi sablon tidak ditemukan. <a href='sablon.php'>Kembali</a>");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Opsi Sablon - Kaos Custom</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <nav>
        <div>Kaos Custom</div>
        <div>
            <a href="../docs/dashboard.php">Dashboard</a>
            <a href="../pelanggan/pelanggan.php">Pelanggan</a>
            <a href="../bahan/bahan.php">Bahan</a>
            <a href="sablon.php" class="active">Sablon</a>
            <a href="../order/order.php">Order</a>
        </div>
        <div>
            <?= htmlspecialchars($_SESSION['nama_lengkap'] ?? ''); ?> |
            <a href="../auth/logout.php" onclick="return confirm('Yakin ingin logout?');">Logout</a>
        </div>
    </nav>

    <div class="container">
        <h1>Edit Opsi Sablon</h1>

        <form action="proses_edit_sablon.php" method="POST">
            <input type="hidden" name="id_sablon" value="<?= (int)$data['id_sablon']; ?>">

            <div class="form-group">
                <label for="posisi_sablon">Posisi Sablon</label>
                <input type="text" id="posisi_sablon" name="posisi_sablon" maxlength="80" value="<?= htmlspecialchars($data['posisi_sablon'], ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>

            <div class="form-group">
                <label for="ukuran_sablon">Ukuran Sablon</label>
                <input type="text" id="ukuran_sablon" name="ukuran_sablon" maxlength="40" value="<?= htmlspecialchars($data['ukuran_sablon'], ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>

            <div class="form-group">
                <label for="biaya_sablon">Biaya Sablon (Rp)</label>
                <input type="number" id="biaya_sablon" name="biaya_sablon" min="0" step="any" value="<?= htmlspecialchars($data['biaya_sablon'], ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="sablon.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>
