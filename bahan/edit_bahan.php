<?php 
    require_once __DIR__ . "/../auth/koneksi.php";
    $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    $query = "SELECT * FROM bahan_kaos WHERE id_bahan = ?";
    $stmt = mysqli_prepare($koneksi, $query);

    if (!$stmt) {
        die("Query gagal diprepare: " . mysqli_error($koneksi));
    }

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
    <nav class="navbar">
        <a href="../dashboard.php">Dashboard</a>
        <a href="../pelanggan/pelanggan.php">Pelanggan</a>
        <a href="bahan.php" class="active">Bahan</a>
        <a href="../sablon/sablon.php">Sablon</a>
        <a href="../order/order.php">Order</a>
        <a href="../auth/logout.php">Logout</a>
    </nav>

    <main class="container">
        <h2>Edit Bahan Sablon</h2>

        <form action="proses_edit_bahan.php" method="POST">
            <input type="hidden" name="id" value="<?= htmlspecialchars((string) ($data['id_bahan'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">

            <div class="form-group">
                <label for="nama_bahan">Nama Bahan:</label>
                <input type="text", id="nama_bahan", name="nama_bahan"
                    value="<?= htmlspecialchars((string) ($data['nama_bahan'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>

            <div class="form-group">
                <label for="warna">Warna Bahan:</label>
                <input type="text", id="warna", name="warna"
                    value="<?= htmlspecialchars((string) ($data['warna'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" required >
            </div>

            <div class="form-group">
                <label for="harga_bahan">Harga Bahan:</label>
                <input type="number", id="harga_bahan", name="harga_bahan"
                    value="<?= htmlspecialchars(str_replace(',', '.', (string) ($data['harga_bahan'] ?? '')), ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="bahan.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </main>
</body>
</html>