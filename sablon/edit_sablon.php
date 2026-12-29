//ocid

<?php 
    require_once __DIR__ . "/../auth/koneksi.php";
    $id = $_GET['id'];
    $query = "SELECT * FROM opsi_sablon WHERE id = ?";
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
    <title>Edit Opsi Sablon</title>
</head>
<body>
    <h2>Edit Opsi Sablon</h2>
    <form action="proses_edit_sablon.php" method="POST">
        <input type="hidden" name="id" value="<?= htmlspecialchars($data['id'], ENT_QUOTES, 'UTF-8'); ?>">
        <label for="posisi_sablon">Posisi Sablon:</label>
        <input type="text" id="posisi_sablon" name="posisi_sablon" value="<?= htmlspecialchars($data['posisi_sablon'], ENT_QUOTES, 'UTF-8'); ?>" required><br><br>

        <label for="harga_sablon">Harga Sablon:</label>
        <input type="number" id="harga_sablon" name="harga_sablon" value="<?= htmlspecialchars($data['harga_sablon'], ENT_QUOTES, 'UTF-8'); ?>" required><br><br>

        <input type="submit" value="Update">
    </form>
</body>
</html>