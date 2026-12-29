<?php
//ocid
require_once __DIR__ . "/../auth/koneksi.php";

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$data = null;
$error_db = '';

if ($id > 0) {
    $query = "SELECT * FROM opsi_sablon WHERE id_sablon = ?";
    $stmt = mysqli_prepare($koneksi, $query);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $data = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
    } else {
        $error_db = mysqli_error($koneksi);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Opsi Sablon</title>
    <link rel="stylesheet" href="../asset/style.css">
</head>
<body>
    <nav class="navbar">
        <a href="../dashboard.php">Dashboard</a>
        <a href="../pelanggan/pelanggan.php">Pelanggan</a>
        <a href="../bahan/bahan.php">Bahan</a>
        <a href="sablon.php" class="active">Sablon</a>
        <a href="../order/order.php">Order</a>
        <a href="../auth/logout.php">Logout</a>
    </nav>

    <main class="container">
        <h2>Edit Opsi Sablon</h2>

        <?php if ($error_db !== ''): ?>
            <div class="alert alert-danger">Gagal memuat data: <?= htmlspecialchars($error_db, ENT_QUOTES, 'UTF-8'); ?></div>
            <a href="sablon.php" class="btn btn-secondary">Kembali</a>
        <?php elseif (!$data): ?>
            <div class="alert alert-danger">Data opsi sablon tidak ditemukan.</div>
            <a href="sablon.php" class="btn btn-secondary">Kembali</a>
        <?php else: ?>
            <?php
                $id_sablon = (int) ($data['id_sablon'] ?? $id);
                $posisi_sablon = (string) ($data['posisi_sablon'] ?? '');
                $ukuran_sablon = (string) ($data['ukuran_sablon'] ?? '');
                $harga_sablon = str_replace(',', '.', (string) ($data['biaya_sablon'] ?? ''));
            ?>
            <form action="proses_edit_sablon.php" method="POST">
                <input type="hidden" name="id" value="<?= htmlspecialchars((string) $id_sablon, ENT_QUOTES, 'UTF-8'); ?>">

                <div class="form-group">
                    <label for="posisi_sablon">Posisi Sablon:</label>
                    <input
                        type="text"
                        id="posisi_sablon"
                        name="posisi_sablon"
                        value="<?= htmlspecialchars($posisi_sablon, ENT_QUOTES, 'UTF-8'); ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="ukuran_sablon">Ukuran Sablon:</label>
                    <input type="text", id="ukuran_sablon", name="posisi_sablon"
                        value="<?= htmlspecialchars($ukuran_sablon, ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>

                <div class="form-group">
                    <label for="harga_sablon">Harga Sablon:</label>
                    <input
                        type="number"
                        id="harga_sablon"
                        name="harga_sablon"
                        step="any"
                        value="<?= htmlspecialchars($harga_sablon, ENT_QUOTES, 'UTF-8'); ?>"
                        required
                    >
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="sablon.php" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        <?php endif; ?>
    </main>
</body>
</html>