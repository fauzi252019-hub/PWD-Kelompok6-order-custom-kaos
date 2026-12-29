//ocid
<?php 
    require_once __DIR__ . "/../auth/koneksi.php";
    $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    $query = "SELECT * FROM bahan_kaos WHERE id_bahan = ?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "i", $id);

    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Bahan Sablon</title>
    <link rel="stylesheet" href="../asset/style.css">
</head>
<body>
    <main class="container">
        <h2>Edit Bahan Sablon</h2>

        <?php if (!$data): ?>
            <div class="alert alert-danger">Data bahan tidak ditemukan.</div>
            <a href="bahan.php" class="btn btn-secondary">Kembali</a>
        <?php else: ?>
            <?php
                $id_bahan = $data['id_bahan'] ?? $data['id'] ?? '';
                $nama_bahan = (string) ($data['nama_bahan'] ?? '');
                $warna_bahan = (string) ($data['warna'] ?? '');
                $harga_bahan = str_replace(',', '.', (string) ($data['harga_bahan'] ?? ''));
            ?>
            <form action="proses_edit_bahan.php" method="POST">
                <input type="hidden" name="id" value="<?= htmlspecialchars((string) $id_bahan, ENT_QUOTES, 'UTF-8'); ?>">

                <div class="form-group">
                    <label for="nama_bahan">Nama Bahan:</label>
                    <input type="text" id="nama_bahan" name="nama_bahan" value="<?= htmlspecialchars($nama_bahan, ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>

                <div class="form-group">
                    <label for="warna">Warna:</label>
                    <input type="text" id="warna" name="warna" value="<?= htmlspecialchars($warna_bahan, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Contoh: Dusty Blue" required>
                </div>

                <div class="form-group">
                    <label for="harga_bahan">Harga Bahan:</label>
                    <input type="number" id="harga_bahan" name="harga_bahan" step="any" value="<?= htmlspecialchars($harga_bahan, ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>

                <div class="form-actions">
                    <input type="submit" value="Update" class="btn btn-primary">
                    <a href="bahan.php" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        <?php endif; ?>
    </main>
</body>
</html>