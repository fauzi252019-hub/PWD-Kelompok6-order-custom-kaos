<?php
include "../config/auth.php";
require_once "../admin dan koneksi/koneksi.php";

$status = isset($_GET["status"]) ? $_GET["status"] : "";
$cari   = isset($_GET["cari"]) ? trim($_GET["cari"]) : "";

if ($cari !== "") {
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM pelanggan WHERE nama_pelanggan LIKE ? OR no_hp LIKE ? ORDER BY nama_pelanggan");
    $like = "%" . $cari . "%";
    mysqli_stmt_bind_param($stmt, "ss", $like, $like);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
} else {
    $hasil = mysqli_query($koneksi, "SELECT * FROM pelanggan ORDER BY nama_pelanggan");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pelanggan - Kaos Custom</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="navbar">
        <div class="brand">Kaos Custom</div>
        <ul>
            <li><a href="../docs/dashboard.php">Dashboard</a></li>
            <li><a href="pelanggan.php" class="aktif">Pelanggan</a></li>
            <li><a href="../bahan/bahan.php">Bahan</a></li>
            <li><a href="../sablon/sablon.php">Sablon</a></li>
            <li><a href="../order/order.php">Order</a></li>
        </ul>
        <div class="user">
            <?php echo htmlspecialchars($_SESSION["nama_lengkap"] ?? ""); ?> |
            <a href="../auth/logout.php" onclick="return confirm('Yakin ingin logout?');">Logout</a>
        </div>
    </div>

    <div class="container">
        <h1>Data Pelanggan</h1>

        <?php if ($status === "sukses") { ?>
            <div class="alert alert-sukses">Pelanggan berhasil ditambahkan.</div>
        <?php } elseif ($status === "diubah") { ?>
            <div class="alert alert-sukses">Data pelanggan berhasil diubah.</div>
        <?php } elseif ($status === "dihapus") { ?>
            <div class="alert alert-sukses">Data pelanggan berhasil dihapus.</div>
        <?php } elseif ($status === "gagal_relasi") { ?>
            <div class="alert alert-gagal">Pelanggan tidak bisa dihapus karena masih memiliki data order.</div>
        <?php } elseif ($status === "gagal") { ?>
            <div class="alert alert-gagal">Gagal memproses data pelanggan.</div>
        <?php } ?>

        <div class="aksi-atas">
            <a class="btn btn-primary" href="tambah_pelanggan.php">+ Tambah Pelanggan</a>
            <form method="GET">
                <input type="text" name="cari" placeholder="Cari nama / no HP..." value="<?php echo htmlspecialchars($cari); ?>">
                <button class="btn" type="submit">Cari</button>
            </form>
        </div>

        <table class="tabel">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pelanggan</th>
                    <th>No HP</th>
                    <th>Alamat Lengkap</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (mysqli_num_rows($hasil) === 0) { ?>
                <tr><td colspan="5" class="kosong">Data pelanggan tidak ditemukan.</td></tr>
            <?php } ?>
            <?php $no = 1; while ($baris = mysqli_fetch_assoc($hasil)) { ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo htmlspecialchars($baris["nama_pelanggan"]); ?></td>
                    <td><?php echo htmlspecialchars($baris["no_hp"]); ?></td>
                    <td><?php echo nl2br(htmlspecialchars($baris["alamat_lengkap"])); ?></td>
                    <td>
                        <a class="btn btn-warning btn-kecil" href="edit_pelanggan.php?id=<?php echo (int) $baris["id_pelanggan"]; ?>">Edit</a>
                        <form class="inline" action="hapus_pelanggan.php" method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus pelanggan <?php echo htmlspecialchars(addslashes($baris["nama_pelanggan"])); ?>?');">
                            <input type="hidden" name="id" value="<?php echo (int) $baris["id_pelanggan"]; ?>">
                            <button class="btn btn-danger btn-kecil" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>
