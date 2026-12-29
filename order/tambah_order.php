<?php
require_once __DIR__ . "/../auth/koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_pelanggan = $_POST["id_pelanggan"];
    $tanggal_order = $_POST["tanggal_order"];
    $status_order = $_POST["status_order"];

    $kode_order = "ORD-" . date("YmdHis");

    $sql = "INSERT INTO orders (kode_order, id_pelanggan, tanggal_order, status_order)
            VALUES ('$kode_order', '$id_pelanggan', '$tanggal_order', '$status_order')";

    if (mysqli_query($koneksi, $sql)) {
        $id_order = mysqli_insert_id($koneksi);

$id_bahan = $_POST["id_bahan"];
$id_sablon = $_POST["id_sablon"];
$ukuran = $_POST["ukuran"];
$jumlah = $_POST["jumlah"];

for ($i = 0; $i < count($id_bahan); $i++) {
    $file = "";

    if (!empty($_FILES["file_desain"]["name"][$i])) {
        $nama_file = basename($_FILES["file_desain"]["name"][$i]);
        $file = uniqid() . "_" . $nama_file;

        move_uploaded_file(
            $_FILES["file_desain"]["tmp_name"][$i],
            "../uploads/" . $file
        );
    }

    $sql_detail = "INSERT INTO detail_order
    (id_order, id_bahan, id_sablon, ukuran, jumlah, file_desain)
    VALUES ('$id_order', '$id_bahan[$i]', '$id_sablon[$i]', '$ukuran[$i]', '$jumlah[$i]', '$file')";

    mysqli_query($koneksi, $sql_detail);
}

echo "Order berhasil disimpan.";
    } else {
        echo "Gagal menyimpan order: " . mysqli_error($koneksi);
    }
}

$pelanggan = mysqli_query($koneksi, "SELECT * FROM pelanggan ORDER BY nama_pelanggan");
$bahan = mysqli_query($koneksi, "SELECT * FROM bahan_kaos ORDER BY nama_bahan");
$sablon = mysqli_query($koneksi, "SELECT * FROM opsi_sablon");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Order</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="container">
    <h1>Tambah Order Kaos</h1>

    <form method="POST" enctype="multipart/form-data">
        <label>Pelanggan</label>
        <select name="id_pelanggan" required>
            <option value="">Pilih Pelanggan</option>
            <?php while ( $p = mysqli_fetch_assoc($pelanggan)) { ?>
            <option value="<?= $p['id_pelanggan']; ?>"><?= htmlspecialchars($p['nama_pelanggan']); ?></option>
            <?php } ?>
        </select>

        <label>Tanggal Order</label>
        <input type="date" name="tanggal_order" required>

        <label>Status Order</label>
        <select name="status_order">
            <option>Pending</option><option>Diproses</option>
            <option>Selesai</option><option>Batal</option>
        </select>

        <h3>Detail Item Kaos</h3>

<label>Bahan Kaos</label>
<select name="id_bahan[]" required>
    <?php while ($b = mysqli_fetch_assoc($bahan)) { ?>
    <option value="<?= $b['id_bahan']; ?>"><?= htmlspecialchars($b['nama_bahan']); ?> - <?= htmlspecialchars($b['warna']); ?></option>
    <?php } ?>
</select>

<label>Jenis Sablon</label>
<select name="id_sablon[]" required>
    <?php while ($s = mysqli_fetch_assoc($sablon)) { ?>
    <option value="<?= $s['id_sablon']; ?>"><?= htmlspecialchars($s['posisi_sablon']); ?> - <?= htmlspecialchars($s['ukuran_sablon']); ?></option>
    <?php } ?>
</select>

<label>Ukuran</label>
<select name="ukuran[]" required>
    <option>S</option><option>M</option><option>L</option>
    <option>XL</option><option>XXL</option>
</select>

<label>Jumlah</label>
<input type="number" name="jumlah[]" min="1" required>

<label>File Desain</label>
<input type="file" name="file_desain[]">

<button type="submit" class="btn btn-primary">Simpan Order</button>
<a href="order.php" class="btn">Kembali</a>
    </form>
</div>

</body>
</html>