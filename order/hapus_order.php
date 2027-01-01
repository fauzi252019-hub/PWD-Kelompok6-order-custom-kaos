<?php
include "../config/auth.php";
require_once __DIR__ . "/../auth/koneksi.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header("Location: order.php");
    exit();
}

$query = "DELETE FROM orders WHERE id_order = ?";
$stmt = mysqli_prepare($koneksi, $query);

if (!$stmt) {
    header("Location: order.php?status=gagal");
    exit();
}

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) > 0) {
    mysqli_stmt_close($stmt);
    header("Location: order.php?status=deleted");
    exit();
} else {
    mysqli_stmt_close($stmt);
    header("Location: order.php?status=gagal");
    exit();
}
