//ocid
<?php 
    require_once __DIR__ . "/../auth/koneksi.php";
    $id = $_GET['id'];
    $query = "DELETE FROM opsi_sablon WHERE id = ?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: sablon.php");
        exit();
    } else {
        echo "Gagal menghapus opsi sablon: " . mysqli_error($koneksi);
    }
?>