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
</head>
<body>
    
</body>
</html>