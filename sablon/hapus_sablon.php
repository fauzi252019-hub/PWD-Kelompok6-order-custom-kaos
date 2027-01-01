<?php
include "../config/auth.php";
require_once __DIR__ . "/../auth/koneksi.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header("Location: sablon.php");
    exit();
}

$query = "DELETE FROM opsi_sablon WHERE id_sablon = ?";
$stmt = mysqli_prepare($koneksi, $query);

if (!$stmt) {
    header("Location: sablon.php?status=gagal");
    exit();
}

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) > 0) {
    mysqli_stmt_close($stmt);
    header("Location: sablon.php?status=deleted");
    exit();
} elseif (mysqli_stmt_errno($stmt) == 1451) {
    mysqli_stmt_close($stmt);
    header("Location: sablon.php?status=gagal_relasi");
    exit();
} else {
    mysqli_stmt_close($stmt);
    header("Location: sablon.php?status=gagal");
    exit();
}
