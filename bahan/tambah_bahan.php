<?php
include "../config/auth.php";
require_once __DIR__ . "/../auth/koneksi.php";

$nama_bahan  = "";
$warna       = "";
$harga_bahan = "";
$errors      = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama_bahan  = trim($_POST['nama_bahan'] ?? '');
    $warna       = trim($_POST['warna'] ?? '');
    $harga_bahan = trim($_POST['harga_bahan'] ?? '');

    if ($nama_bahan === "") {
        $errors[] = "Nama bahan wajib diisi.";
    } elseif (strlen($nama_bahan) > 60) {
        $errors[] = "Nama bahan maksimal 60 karakter.";
    }

    if ($warna === "") {
        $errors[] = "Warna bahan wajib diisi.";
    } elseif (strlen($warna) > 30) {
        $errors[] = "Warna bahan maksimal 30 karakter.";
    }

    if ($harga_bahan === "" || !is_numeric($harga_bahan) || (float)$harga_bahan < 0) {
        $errors[] = "Harga bahan harus berupa angka valid (>= 0).";
    }

    if (empty($errors)) {
        $harga_float = (float)$harga_bahan;
        $query = "INSERT INTO bahan_kaos (nama_bahan, warna, harga_bahan) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($koneksi, $query);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ssd", $nama_bahan, $warna, $harga_float);

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                header("Location: bahan.php?status=created");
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
    <title>Tambah Bahan Kaos - Kaos Custom</title>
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
        <h1>Tambah Bahan Kaos</h1>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul>
                    <?php foreach ($errors as $err): ?>
                        <li><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="tambah_bahan.php" method="POST">
            <div class="form-group">
                <label for="nama_bahan">Nama Bahan</label>
                <input type="text" id="nama_bahan" name="nama_bahan" maxlength="60" value="<?= htmlspecialchars($nama_bahan, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Contoh: Cotton Combed 30s" required>
            </div>

            <div class="form-group">
                <label for="warna">Warna</label>
                <input type="text" id="warna" name="warna" maxlength="30" value="<?= htmlspecialchars($warna, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Contoh: Hitam, Putih, Navy" required>
            </div>

            <div class="form-group">
                <label for="harga_bahan">Harga Bahan (Rp)</label>
                <input type="number" id="harga_bahan" name="harga_bahan" min="0" step="any" value="<?= htmlspecialchars($harga_bahan, ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="bahan.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>
