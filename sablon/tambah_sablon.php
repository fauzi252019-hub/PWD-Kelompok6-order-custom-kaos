//ocid

<?php 
    require_once __DIR__ . "/../auth/koneksi.php";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $posisi_sablon = $_POST['posisi_sablon'];
        $harga_sablon = $_POST['harga_sablon'];

        $query = "INSERT INTO sablon (posisi_sablon, harga_sablon) VALUES (?, ?)";
        $stmt = mysqli_prepare($koneksi, $query);
        mysqli_stmt_bind_param($stmt, "sd", $posisi_sablon, $harga_sablon);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: sablon.php");
            exit();
        } else {
            echo "Error inserting record: " . mysqli_error($koneksi);
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Opsi Sablon</title>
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
        <form action="tambah_sablon.php" method="POST">
            <div class="form-group">
                <label for="posisi_sablon">Posisi Sablon:</label>
                <input type="text" id="posisi_sablon" name="posisi_sablon" required><br><br>
            </div>
            <div class="form-group">
                <label for="ukuran_sablon">Ukuran Sablon:</label>
                <input type="text" id="ukuran_sablon" name="ukuran_sablon" required><br><br>
            <div class="form-group">
                <label for="harga_sablon">Harga Sablon:</label>
                <input type="number" id="harga_sablon" name="harga_sablon" step="0.01" required><br><br>
            </div>
            <input type="submit" value="Tambah">
        </form>
    </main>
</body>
</html>