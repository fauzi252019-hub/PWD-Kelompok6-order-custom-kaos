<?php
include "../config/auth.php";
require_once "../admin dan koneksi/koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: pelanggan.php");
    exit;
}

$id = (int) ($_POST["id"] ?? 0);

$query = "DELETE FROM pelanggan WHERE id_pelanggan = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) > 0) {
    mysqli_stmt_close($stmt);
    header("Location: pelanggan.php?status=dihapus");
    exit;
} elseif (mysqli_stmt_errno($stmt) == 1451) {
    mysqli_stmt_close($stmt);
    header("Location: pelanggan.php?status=gagal_relasi");
    exit;
} else {
    mysqli_stmt_close($stmt);
    header("Location: pelanggan.php?status=gagal");
    exit;
}
