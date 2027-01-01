<?php
include "../config/auth.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: sablon.php");
    exit();
}

$id_sablon     = isset($_POST["id_sablon"]) ? (int)$_POST["id_sablon"] : 0;
$posisi_sablon = trim($_POST["posisi_sablon"] ?? "");
$ukuran_sablon = trim($_POST["ukuran_sablon"] ?? "");
$biaya_sablon  = trim($_POST["biaya_sablon"] ?? "");

$errors = [];

if ($id_sablon <= 0) {
    $errors[] = "ID opsi sablon tidak valid.";
}

if ($posisi_sablon === "") {
    $errors[] = "Posisi sablon wajib diisi.";
} elseif (strlen($posisi_sablon) > 80) {
    $errors[] = "Posisi sablon maksimal 80 karakter.";
}

if ($ukuran_sablon === "") {
    $errors[] = "Ukuran sablon wajib diisi.";
} elseif (strlen($ukuran_sablon) > 40) {
    $errors[] = "Ukuran sablon maksimal 40 karakter.";
}

if ($biaya_sablon === "" || !is_numeric($biaya_sablon) || (float)$biaya_sablon < 0) {
    $errors[] = "Biaya sablon harus berupa angka valid (>= 0).";
}

$pesan_db = "";

if (empty($errors)) {
    require_once __DIR__ . "/../auth/koneksi.php";

    $biaya_float = (float)$biaya_sablon;
    $sql = "UPDATE opsi_sablon SET posisi_sablon = ?, ukuran_sablon = ?, biaya_sablon = ? WHERE id_sablon = ?";
    $stmt = mysqli_prepare($koneksi, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ssdi", $posisi_sablon, $ukuran_sablon, $biaya_float, $id_sablon);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header("Location: sablon.php?status=updated");
            exit();
        } else {
            $pesan_db = mysqli_stmt_error($stmt);
            mysqli_stmt_close($stmt);
        }
    } else {
        $pesan_db = mysqli_error($koneksi);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gagal Memperbarui Opsi Sablon - Kaos Custom</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="container">
        <?php if (!empty($errors)): ?>
            <h1>Data Tidak Valid</h1>
            <div class="alert alert-danger">
                <ul>
                    <?php foreach ($errors as $pesan): ?>
                        <li><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8'); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php else: ?>
            <h1>Data Gagal Diperbarui</h1>
            <div class="alert alert-danger">
                Terjadi kesalahan saat memperbarui data: <?= htmlspecialchars($pesan_db, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>
        <a class="btn btn-secondary" href="javascript:history.back()">Kembali</a>
    </div>
</body>
</html>
