<?php
//ocid
require_once __DIR__ . "/../auth/koneksi.php";

$error = '';
$posisi_sablon = '';
$harga_sablon = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $posisi_sablon = trim($_POST['posisi_sablon'] ?? '');
    $harga_raw = str_replace(',', '.', trim($_POST['harga_sablon'] ?? ''));

    if ($posisi_sablon === '' || $harga_raw === '' || !is_numeric($harga_raw)) {
        $error = "Posisi sablon dan harga sablon wajib diisi dengan benar.";
    } else {
        $harga_sablon = (float) $harga_raw;
        if ($harga_sablon <= 0) {
            $error = "Harga sablon harus lebih dari 0.";
        } else {
            $query = "INSERT INTO opsi_sablon (posisi_sablon, biaya_sablon) VALUES (?, ?)";
            $stmt = mysqli_prepare($koneksi, $query);

            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "sd", $posisi_sablon, $harga_sablon);

                if (mysqli_stmt_execute($stmt)) {
                    mysqli_stmt_close($stmt);
                    header("Location: sablon.php?status=created");
                    exit();
                }

                $error = "Gagal menyimpan data: " . mysqli_stmt_error($stmt);
                mysqli_stmt_close($stmt);
            } else {
                $error = "Gagal menyiapkan query: " . mysqli_error($koneksi);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Opsi Sablon</title>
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
        <h2>Tambah Opsi Sablon</h2>

        <?php if ($error !== ''): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>

        <form action="tambah_sablon.php" method="POST">
            <div class="form-group">
                <label for="posisi_sablon">Posisi Sablon:</label>
                <input
                    type="text"
                    id="posisi_sablon"
                    name="posisi_sablon"
                    value="<?= htmlspecialchars($posisi_sablon, ENT_QUOTES, 'UTF-8'); ?>"
                    placeholder="Contoh: Depan Dada / Belakang A3"
                    required
                >
            </div>

            <div class="form-group">
                <label for="harga_sablon">Harga Sablon (Rp):</label>
                <input
                    type="number"
                    id="harga_sablon"
                    name="harga_sablon"
                    min="0"
                    step="500"
                    value="<?= $harga_sablon !== '' ? htmlspecialchars((string) $harga_sablon, ENT_QUOTES, 'UTF-8') : ''; ?>"
                    placeholder="Contoh: 25000"
                    required
                >
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-tambah">Simpan Sablon</button>
                <a href="sablon.php" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </main>
</body>
</html>