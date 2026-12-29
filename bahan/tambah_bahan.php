//ocid

<?php 
    require_once __DIR__ . "/../auth/koneksi.php";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nama_bahan = $_POST['nama_bahan'];
        $harga_bahan = $_POST['harga_bahan'];

        $query = "INSERT INTO bahan_kaos (nama_bahan, harga_bahan) VALUES (?, ?)";
        $stmt = mysqli_prepare($koneksi, $query);
        mysqli_stmt_bind_param($stmt, "sd", $nama_bahan, $harga_bahan);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: bahan.php");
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
    <title>Tambah Bahan Sablon</title>
</head>
<body>
    
</body>
</html>