<?php 
    require_once __DIR__ . "/../auth/koneksi.php";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nama_bahan = $_POST['nama_bahan'];
        $warna_bahan = $_POST['warna'];
        $harga_bahan = $_POST['harga_bahan'];

        $query = "INSERT INTO bahan_kaos (nama_bahan, warna_bahan, harga_bahan) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($koneksi, $query);
        mysqli_stmt_bind_param($stmt, "ssd", $nama_bahan, $warna_bahan, $harga_bahan);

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

        <form action="proses_tambah_bahan.php" method="POST">
            <input type="hidden" name="id" value="<?= htmlspecialchars((string) ($data['id_bahan'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">

            <div class="form-group">
                <label for="nama_bahan">Nama Bahan:</label>
                <input type="text" id="nama_bahan" name="nama_bahan" required><br><br>
            </div>

            <div class="form-group">
                <label for="warna">Warna Bahan:</label>
                <input type="text" id="warna" name="warna" required><br><br>

            <div class="form-group">
                <label for="harga_bahan">Harga Bahan:</label>
                <input type="number" id="harga_bahan" name="harga_bahan" required><br><br>
            </div>

            <input type="submit" value="Tambah">
        </form>
    </main>
</body>
</html>