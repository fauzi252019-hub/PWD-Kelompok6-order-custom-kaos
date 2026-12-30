<?php
// proses_edit_sablon.php - Validasi dan UPDATE data opsi_sablon
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: sablon.php");
    exit;
}

// 1. Ambil data dari edit_sablon.php
$id_sablon = isset($_POST["id"]) ? (int) $_POST["id"] : (isset($_POST["id_sablon"]) ? (int) $_POST["id_sablon"] : 0);
$posisi_sablon = isset($_POST["posisi_sablon"]) ? trim($_POST["posisi_sablon"]) : "";
$ukuran_sablon = isset($_POST["ukuran_sablon"]) ? trim($_POST["ukuran_sablon"]) : "";
$biaya_raw = isset($_POST["biaya_sablon"])
    ? str_replace(",", ".", trim($_POST["biaya_sablon"]))
    : (isset($_POST["harga_sablon"]) ? str_replace(",", ".", trim($_POST["harga_sablon"])) : "");

// 2. Validasi sisi server
$errors = [];

if ($id_sablon <= 0) {
    $errors[] = "ID opsi sablon tidak valid.";
}

if ($posisi_sablon === "") {
    $errors[] = "Posisi sablon tidak boleh kosong.";
} elseif (mb_strlen($posisi_sablon) > 100) {
    $errors[] = "Posisi sablon maksimal 100 karakter.";
}

if ($ukuran_sablon === "") {
    $errors[] = "Ukuran sablon tidak boleh kosong.";
} elseif (mb_strlen($ukuran_sablon) > 50) {
    $errors[] = "Ukuran sablon maksimal 50 karakter.";
}

if ($biaya_raw === "" || !is_numeric($biaya_raw)) {
    $errors[] = "Biaya sablon harus berupa angka yang valid.";
} else {
    $biaya_sablon = (float) $biaya_raw;
    if ($biaya_sablon <= 0) {
        $errors[] = "Biaya sablon harus lebih dari 0.";
    }
}

// 3. Update ke database jika valid
$berhasil = false;
$pesan_db = "";

if (empty($errors)) {
    require_once __DIR__ . "/../auth/koneksi.php";

    $sql = "UPDATE opsi_sablon SET posisi_sablon = ?, ukuran_sablon = ?, biaya_sablon = ? WHERE id_sablon = ?";
    $stmt = mysqli_prepare($koneksi, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ssdi", $posisi_sablon, $ukuran_sablon, $biaya_sablon, $id_sablon);

        if (mysqli_stmt_execute($stmt)) {
            $berhasil = true;
        } else {
            $pesan_db = mysqli_stmt_error($stmt);
        }
        mysqli_stmt_close($stmt);
    } else {
        $pesan_db = mysqli_error($koneksi);
    }

    mysqli_close($koneksi);

    if ($berhasil) {
        header("Location: sablon.php?status=updated");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Update Opsi Sablon</title>
    <link rel="stylesheet" href="../asset/style.css">
</head>
<body>
    <main class="container">
        <?php if (!empty($errors)): ?>
            <h1>Data Tidak Valid</h1>
            <div class="alert alert-danger">Data belum dapat diperbarui. Perbaiki kesalahan berikut:</div>
            <ul>
                <?php foreach ($errors as $pesan): ?>
                    <li><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8"); ?></li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <h1>Data Gagal Diperbarui</h1>
            <div class="alert alert-danger">Terjadi kesalahan saat memperbarui data ke database.</div>
            <p>Pesan dari MySQL: <?= htmlspecialchars($pesan_db, ENT_QUOTES, "UTF-8"); ?></p>
        <?php endif; ?>

        <div class="form-actions">
            <a href="edit_sablon.php?id=<?= $id_sablon; ?>" class="btn btn-primary">Kembali ke Form Edit</a>
            <a href="sablon.php" class="btn btn-secondary">Daftar Sablon</a>
        </div>
    </main>
</body>
</html>