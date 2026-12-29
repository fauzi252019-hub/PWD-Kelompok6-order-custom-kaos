<?php
//ocid
require_once __DIR__ . "/../auth/koneksi.php";

<?php 
    require_once __DIR__ . "/../auth/koneksi.php";
    $id = $_GET['id'];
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
        <form action="proses_edit_sablon.php" method="POST">
            <input type="hidden" name="id" value="<?= htmlspecialchars($data['id_sablon'], ENT_QUOTES, 'UTF-8'); ?>">

        <label for="posisi_sablon">Posisi Sablon:</label>
        <input type="text" id="posisi_sablon" name="posisi_sablon" value="<?= htmlspecialchars($data['posisi_sablon'], ENT_QUOTES, 'UTF-8'); ?>" required><br><br>

        <label for="ukuran_sablon">Ukuran Sablon:</label>
        <input type="text" id="ukuran_sablon" name="ukuran_sablon" value="<?= htmlspecialchars($data['ukuran_sablon'], ENT_QUOTES, 'UTF-8'); ?>" required><br><br>

        <label for="biaya_sablon">Biaya Sablon:</label>
        <input type="number" id="biaya_sablon" name="biaya_sablon" value="<?= htmlspecialchars($data['biaya_sablon'], ENT_QUOTES, 'UTF-8'); ?>" required><br><br>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="sablon.php" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        <?php endif; ?>
    </main>
</body>
</html>