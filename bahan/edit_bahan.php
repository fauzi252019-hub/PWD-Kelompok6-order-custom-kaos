//ocid
<?php 
    require_once __DIR__ . "/../auth/koneksi.php";
    $id = $_GET['id'];
    $query = "SELECT * FROM bahan_kaos WHERE id = ?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "i", $id);

    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Bahan Sablon</title>
</head>
<body>
    <h2>Edit Bahan Sablon</h2>
    <form action="proses_edit_bahan.php" method="POST">
        <input type="hidden" name="id" value="<?= htmlspecialchars($data['id'], ENT_QUOTES, 'UTF-8'); ?>">
        <label for="nama_bahan">Nama Bahan:</label>
        <input type="text" id="nama_bahan" name="nama_bahan" value="<?= htmlspecialchars($data['nama_bahan'], ENT_QUOTES, 'UTF-8'); ?>" required><br><br>

        <label for="harga_bahan">Harga Bahan:</label>
        <input type="number" id="harga_bahan" name="harga_bahan" value="<?= htmlspecialchars($data['harga_bahan'], ENT_QUOTES, 'UTF-8'); ?>" required><br><br>

        <input type="submit" value="Update">
    </form>
</body>
</html>