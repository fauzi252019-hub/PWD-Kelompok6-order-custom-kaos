//ocid
<?php 
    require_once __DIR__ . "/../auth/koneksi.php";
    $id = $_GET['id'];
    $query = "DELETE FROM bahan_kaos WHERE id = ?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: bahan.php");
        exit();
    } else {
        echo "Error deleting record: " . mysqli_error($koneksi);
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hapus Bahan Sablon</title>
</head>
<body>
    
</body>
</html>