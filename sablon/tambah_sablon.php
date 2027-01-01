<?php
include "../config/auth.php";
require_once __DIR__ . "/../auth/koneksi.php";

$posisi_sablon = "";
$ukuran_sablon = "";
$biaya_sablon  = "";
$errors        = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $posisi_sablon = trim($_POST['posisi_sablon'] ?? '');
    $ukuran_sablon = trim($_POST['ukuran_sablon'] ?? '');
    $biaya_sablon  = trim($_POST['biaya_sablon'] ?? '');

    if ($posisi_sablon === "") {
        $errors[] = "Posisi sablon wajib diisi.";
    } elseif (strlen($posisi_sablon) > 80) {
        $errors[] = "Posisi sablon maksimal 80 karakter.";
    }

    if ($ukuran_sablon === "") {
        $errors[] = "Ukuran sablon wajib diisi.";
    } elseif (strlen($ukuran_sablon) > 40) {
        $errors[] = "Ukuran sablon maksimal 40 karakter.";
    }

    if ($biaya_sablon === "" || !is_numeric($biaya_sablon) || (float)$biaya_sablon < 0) {
        $errors[] = "Biaya sablon harus berupa angka valid (>= 0).";
    }

    if (empty($errors)) {
        $biaya_float = (float)$biaya_sablon;
        $query = "INSERT INTO opsi_sablon (posisi_sablon, ukuran_sablon, biaya_sablon) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($koneksi, $query);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ssd", $posisi_sablon, $ukuran_sablon, $biaya_float);

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                header("Location: sablon.php?status=created");
                exit();
            } else {
                $errors[] = "Gagal menyimpan data: " . mysqli_stmt_error($stmt);
                mysqli_stmt_close($stmt);
            }
        } else {
            $errors[] = "Gagal menyiapkan query: " . mysqli_error($koneksi);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Opsi Sablon - Kaos Custom</title>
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
        <h1>Tambah Opsi Sablon</h1>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul>
                    <?php foreach ($errors as $err): ?>
                        <li><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="tambah_sablon.php" method="POST">
            <div class="form-group">
                <label for="posisi_sablon">Posisi Sablon</label>
                <input type="text" id="posisi_sablon" name="posisi_sablon" maxlength="80" value="<?= htmlspecialchars($posisi_sablon, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Contoh: Depan, Belakang, Lengan" required>
            </div>

            <div class="form-group">
                <label for="ukuran_sablon">Ukuran Sablon</label>
                <input type="text" id="ukuran_sablon" name="ukuran_sablon" maxlength="40" value="<?= htmlspecialchars($ukuran_sablon, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Contoh: A4, A3, Logo" required>
            </div>

            <div class="form-group">
                <label for="biaya_sablon">Biaya Sablon (Rp)</label>
                <input type="number" id="biaya_sablon" name="biaya_sablon" min="0" step="any" value="<?= htmlspecialchars($biaya_sablon, ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="sablon.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>
