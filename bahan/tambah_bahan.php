//ocid
<?php 
    require_once __DIR__ . "/../auth/koneksi.php";

    $error = '';
    $nama_bahan = '';
    $warna = '';
    $harga_bahan = '';

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $nama_bahan = trim($_POST['nama_bahan'] ?? '');
        $warna = trim($_POST['warna'] ?? '');
        $harga_bahan = (float) ($_POST['harga_bahan'] ?? 0);

        if ($nama_bahan === '' || $warna === '' || $harga_bahan <= 0) {
            $error = "Nama bahan, warna, dan harga bahan wajib diisi dengan benar.";
        } else {
            $query = "INSERT INTO bahan_kaos (nama_bahan, warna, harga_bahan) VALUES (?, ?, ?)";
            $stmt = mysqli_prepare($koneksi, $query);

            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "ssd", $nama_bahan, $warna, $harga_bahan);

                if (mysqli_stmt_execute($stmt)) {
                    mysqli_stmt_close($stmt);
                    header("Location: bahan.php?status=created");
                    exit();
                }

                $error = "Gagal menyimpan data: " . mysqli_stmt_error($stmt);
                mysqli_stmt_close($stmt);
            } else {
                $error = "Gagal menyiapkan query: " . mysqli_error($koneksi);
            }
        }
    }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Bahan Sablon</title>
    <link rel="stylesheet" href="../asset/style.css">
</head>
<body>
    <nav class="navbar">
        <a href="../dashboard.php">Dashboard</a>
        <a href="../pelanggan/pelanggan.php">Pelanggan</a>
        <a href="bahan.php" class="active">Bahan</a>
        <a href="../sablon/sablon.php">Sablon</a>
        <a href="../order/order.php">Order</a>
        <a href="../auth/logout.php">Logout</a>
    </nav>

    <main class="container">
        <h2>Tambah Bahan Sablon</h2>

        <?php if ($error !== ''): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>

        <form action="tambah_bahan.php" method="POST">
            <div class="form-group">
                <label for="nama_bahan">Nama Bahan:</label>
                <input
                    type="text"
                    id="nama_bahan"
                    name="nama_bahan"
                    value="<?= htmlspecialchars($nama_bahan, ENT_QUOTES, 'UTF-8'); ?>"
                    placeholder="Contoh: Cotton Combed 30s"
                    required
                >
            </div>

            <div class="form-group">
                <label for="warna">Warna:</label>
                <input
                    type="text"
                    id="warna"
                    name="warna"
                    value="<?= htmlspecialchars($warna, ENT_QUOTES, 'UTF-8'); ?>"
                    placeholder="Contoh: Dusty Blue"
                    required
                >
            </div>

            <div class="form-group">
                <label for="harga_bahan">Harga Bahan (Rp):</label>
                <input
                    type="number"
                    id="harga_bahan"
                    name="harga_bahan"
                    min="0"
                    step="500"
                    value="<?= $harga_bahan !== '' ? htmlspecialchars((string) $harga_bahan, ENT_QUOTES, 'UTF-8') : ''; ?>"
                    placeholder="Contoh: 45000"
                    required
                >
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-tambah">Simpan Bahan</button>
                <a href="bahan.php" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </main>
</body>
</html>