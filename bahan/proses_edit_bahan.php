<?php

// proses_bahan.php - Memvalidasi data form bahan dan menyimpannya dengan UPDATE
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: bahan.php");
    exit;
}

// 1. mengambil data dan membersihkan spasi di awal/akhir
$id = isset($_POST["id_bahan"]) ? trim($_POST["id_bahan"]) : "";
$nama_bahan = isset($_POST["nama_bahan"]) ? trim($_POST["nama_bahan"]) : "";
$harga_bahan = isset($_POST["harga_bahan"]) ? trim($_POST["harga_bahan"]) : "";
$no_hp = isset($_POST["no_hp"]) ? trim($_POST["no_hp"]) : "";
$jenis_anggota = isset($_POST["jenis_anggota"]) ? trim($_POST["jenis_anggota"]) : "";
$alamat = isset($_POST["alamat"]) ? trim($_POST["alamat"]) : "";

// 2. proses validasi data sisi server
$daftar_jenis = array("Mahasiswa", "Dosen", "Tenaga Kependidikan");
$errors = array();

if (empty($no_anggota)) {
    $errors[] = "Nomor anggota tidak boleh kosong.";
} elseif (!ctype_digit($no_anggota)) {
    $errors[] = "Nomor anggota hanya boleh berisi angka.";
} elseif (strlen($no_anggota) > 15) {
    $errors[] = "Nomor anggota maksimal 15 digit.";
}

if (empty($nama_lengkap)) {
    $errors[] = "Nama lengkap tidak boleh kosong.";
} elseif (strlen($nama_lengkap) > 100) {
    $errors[] = "Nama lengkap maksimal 100 karakter.";
}

if (empty($email)) {
    $errors[] = "Email tidak boleh kosong.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Format email tidak valid.";
}

if (empty($no_hp)) {
    $errors[] = "Nomor HP tidak boleh kosong.";
} elseif (!ctype_digit($no_hp)) {
    $errors[] = "Nomor HP hanya boleh berisi angka.";
} elseif (strlen($no_hp) < 10 || strlen($no_hp) > 13) {
    $errors[] = "Nomor HP harus berukuran antara 10 sampai 13 digit.";
}

if (empty($jenis_anggota)) {
    $errors[] = "Jenis anggota wajib dipilih.";
} elseif (!in_array($jenis_anggota, $daftar_jenis, true)) {
    $errors[] = "Jenis anggota tidak valid.";
}

if (empty($alamat)) {
    $errors[] = "Alamat tidak boleh kosong.";
}

// 3. cek kondisi data jika semua data valid, simpan ke database
$berhasil = false;
$pesan_db = "";

if (empty($errors)) {
    require_once __DIR__ . "/../auth/koneksi.php";

    $sql = "UPDATE bahan_kaos SET nama_bahan = ?, harga_bahan = ? WHERE id = ?";
    $stmt = mysqli_prepare($koneksi, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param(
            $stmt, "ssssss", $no_anggota, $nama_lengkap, $email, $no_hp, $jenis_anggota, $alamat
        );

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

    // 4. setelah pengecekan kondisi dan berhasil, 
    //    maka akan kembali ke form dengan munculnya pesan notifikasi berhasil.
    if ($berhasil) {
        header("Location: form_anggota.php?status=sukses");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Penyimpanan Pendaftaran</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        h1 { color: #1f3864; }
        .gagal { background: #fdecea; border-left: 5px solid #c0392b; padding: 10px; }
    </style>
</head>
<body>
    <?php if (!empty($errors)) { ?>

    <h1>Data Tidak Valid</h1>
    <p class="gagal">Data belum dapat disimpan. Perbaiki kesalahan:</p>
    <ul>
        <?php foreach ($errors as $pesan) { ?>
            <li><?php echo htmlspecialchars($pesan); ?></li>
        <?php } ?>
    </ul>

    <?php } else { ?>

    <h1>Data Gagal Disimpan</h1>
    <p class="gagal">Terjadi kesalahan saat menyimpan data ke database.</p>
    <p>Pesan dari MySQL: <?php echo htmlspecialchars($pesan_db); ?></p>

    <?php } ?>

    <p><a href="javascript:history.back()">Kembali ke form dan perbaiki data</a></p>
</body>
</html>