<?php
// proses_edit_bahan.php - Memvalidasi data form bahan dan menyimpannya dengan UPDATE
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: bahan.php");
    exit;
}

// 1. Ambil data dari form edit_bahan.php
$id_bahan = isset($_POST["id"]) ? (int) $_POST["id"] : (isset($_POST["id_bahan"]) ? (int) $_POST["id_bahan"] : 0);
$nama_bahan = isset($_POST["nama_bahan"]) ? trim($_POST["nama_bahan"]) : "";
$warna_bahan = isset($_POST["warna"]) ? trim($_POST["warna"]) : "";
$harga_raw = isset($_POST["harga_bahan"]) ? str_replace(",", ".", trim($_POST["harga_bahan"])) : "";

// 2. Validasi sisi server
$errors = [];

if ($id_bahan <= 0) {
    $errors[] = "ID bahan tidak valid.";
}

if ($nama_bahan === "") {
    $errors[] = "Nama bahan tidak boleh kosong.";
} elseif (mb_strlen($nama_bahan) > 100) {
    $errors[] = "Nama bahan maksimal 100 karakter.";
}

if ($harga_raw === "" || !is_numeric($harga_raw)) {
    $errors[] = "Harga bahan harus berupa angka yang valid.";
} else {
    $harga_bahan = (float) $harga_raw;
    if ($harga_bahan <= 0) {
        $errors[] = "Harga bahan harus lebih dari 0.";
    }
}

// 3. Update ke database jika valid
$berhasil = false;
$pesan_db = "";

if (empty($errors)) {
    require_once __DIR__ . "/../auth/koneksi.php";

    $sql = "UPDATE bahan_kaos SET nama_bahan = ?, warna = ?, harga_bahan = ? WHERE id_bahan = ?";
    $stmt = mysqli_prepare($koneksi, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ssdi", $nama_bahan, $warna_bahan, $harga_bahan, $id_bahan);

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
        header("Location: bahan.php?status=updated");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Update Bahan Kaos</title>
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
            <a href="edit_bahan.php?id=<?= $id_bahan; ?>" class="btn btn-primary">Kembali ke Form Edit</a>
            <a href="bahan.php" class="btn btn-secondary">Daftar Bahan</a>
        </div>
    </main>
</body>
</html>