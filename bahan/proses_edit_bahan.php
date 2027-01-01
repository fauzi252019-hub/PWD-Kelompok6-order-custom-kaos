<?php
include "../config/auth.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: bahan.php");
    exit();
}

$id_bahan    = isset($_POST["id_bahan"]) ? (int)$_POST["id_bahan"] : 0;
$nama_bahan  = trim($_POST["nama_bahan"] ?? "");
$warna       = trim($_POST["warna"] ?? "");
$harga_bahan = trim($_POST["harga_bahan"] ?? "");

$errors = [];

if ($id_bahan <= 0) {
    $errors[] = "ID bahan tidak valid.";
}

if ($nama_bahan === "") {
    $errors[] = "Nama bahan wajib diisi.";
} elseif (strlen($nama_bahan) > 60) {
    $errors[] = "Nama bahan maksimal 60 karakter.";
}

if ($warna === "") {
    $errors[] = "Warna bahan wajib diisi.";
} elseif (strlen($warna) > 30) {
    $errors[] = "Warna bahan maksimal 30 karakter.";
}

if ($harga_bahan === "" || !is_numeric($harga_bahan) || (float)$harga_bahan < 0) {
    $errors[] = "Harga bahan harus berupa angka valid (>= 0).";
}

$pesan_db = "";

if (empty($errors)) {
    require_once __DIR__ . "/../auth/koneksi.php";

    $harga_float = (float)$harga_bahan;
    $sql = "UPDATE bahan_kaos SET nama_bahan = ?, warna = ?, harga_bahan = ? WHERE id_bahan = ?";
    $stmt = mysqli_prepare($koneksi, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ssdi", $nama_bahan, $warna, $harga_float, $id_bahan);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header("Location: bahan.php?status=updated");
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
    <title>Gagal Memperbarui Bahan - Kaos Custom</title>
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
