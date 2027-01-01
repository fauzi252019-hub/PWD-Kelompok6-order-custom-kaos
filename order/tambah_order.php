<?php
include "../config/auth.php";
require_once __DIR__ . "/../auth/koneksi.php";

$errors = [];
$daftar_status = ['Pending', 'Diproses', 'Selesai', 'Batal'];
$daftar_ukuran = ['S', 'M', 'L', 'XL', 'XXL'];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_pelanggan  = isset($_POST["id_pelanggan"]) ? (int)$_POST["id_pelanggan"] : 0;
    $tanggal_input = trim($_POST["tanggal_order"] ?? "");
    $status_order  = trim($_POST["status_order"] ?? "Pending");

    $id_bahan_arr  = $_POST["id_bahan"] ?? [];
    $id_sablon_arr = $_POST["id_sablon"] ?? [];
    $ukuran_arr    = $_POST["ukuran"] ?? [];
    $jumlah_arr    = $_POST["jumlah"] ?? [];

    if ($id_pelanggan <= 0) {
        $errors[] = "Pelanggan wajib dipilih.";
    }

    if ($tanggal_input === "") {
        $errors[] = "Tanggal order wajib diisi.";
    } else {
        $tanggal_order = strlen($tanggal_input) === 10
            ? $tanggal_input . " " . date("H:i:s")
            : str_replace("T", " ", $tanggal_input);
        if (strtotime($tanggal_order) === false) {
            $errors[] = "Format tanggal order tidak valid.";
        }
    }

    if (!in_array($status_order, $daftar_status, true)) {
        $errors[] = "Status order tidak valid.";
    }

    if (!is_array($id_bahan_arr) || count($id_bahan_arr) === 0) {
        $errors[] = "Minimal harus ada 1 item detail order.";
    } else {
        for ($i = 0; $i < count($id_bahan_arr); $i++) {
            $b_id = (int)($id_bahan_arr[$i] ?? 0);
            $s_id = (int)($id_sablon_arr[$i] ?? 0);
            $uk   = trim($ukuran_arr[$i] ?? "");
            $jml  = (int)($jumlah_arr[$i] ?? 0);

            if ($b_id <= 0 || $s_id <= 0) {
                $errors[] = "Bahan dan opsi sablon wajib dipilih pada item #" . ($i + 1) . ".";
            }
            if (!in_array($uk, $daftar_ukuran, true)) {
                $errors[] = "Ukuran tidak valid pada item #" . ($i + 1) . ".";
            }
            if ($jml < 1) {
                $errors[] = "Jumlah minimal 1 pada item #" . ($i + 1) . ".";
            }
        }
    }

    if (empty($errors)) {
        $kode_order = "ORD-" . date("YmdHis") . "-" . rand(100, 999);
        $stmt_order = mysqli_prepare(
            $koneksi,
            "INSERT INTO orders (kode_order, id_pelanggan, tanggal_order, status_order) VALUES (?, ?, ?, ?)"
        );

        if (!$stmt_order) {
            $errors[] = "Gagal menyiapkan query order: " . mysqli_error($koneksi);
        } else {
            mysqli_stmt_bind_param($stmt_order, "siss", $kode_order, $id_pelanggan, $tanggal_order, $status_order);

            if (!mysqli_stmt_execute($stmt_order)) {
                $errors[] = "Gagal menyimpan order: " . mysqli_stmt_error($stmt_order);
                mysqli_stmt_close($stmt_order);
            } else {
                $id_order = mysqli_insert_id($koneksi);
                mysqli_stmt_close($stmt_order);

                $upload_dir = "../uploads/";
                $stmt_detail = mysqli_prepare(
                    $koneksi,
                    "INSERT INTO detail_order (id_order, id_bahan, id_sablon, ukuran, jumlah, file_desain) VALUES (?, ?, ?, ?, ?, ?)"
                );

                if (!$stmt_detail) {
                    $errors[] = "Gagal menyiapkan query detail order: " . mysqli_error($koneksi);
                } else {
                    $semua_berhasil = true;

                    for ($i = 0; $i < count($id_bahan_arr); $i++) {
                        $b_id = (int)$id_bahan_arr[$i];
                        $s_id = (int)$id_sablon_arr[$i];
                        $uk   = trim($ukuran_arr[$i]);
                        $jml  = (int)$jumlah_arr[$i];
                        $file = "";

                        if (
                            isset($_FILES["file_desain"]["error"][$i]) &&
                            $_FILES["file_desain"]["error"][$i] === UPLOAD_ERR_OK &&
                            !empty($_FILES["file_desain"]["name"][$i])
                        ) {
                            if (!is_dir($upload_dir)) {
                                mkdir($upload_dir);
                            }
                            $nama_file = basename($_FILES["file_desain"]["name"][$i]);
                            $nama_file = str_replace(" ", "_", $nama_file);
                            $nama_baru = uniqid() . "_" . $nama_file;

                            if (move_uploaded_file($_FILES["file_desain"]["tmp_name"][$i], $upload_dir . $nama_baru)) {
                                $file = $nama_baru;
                            }
                        }

                        mysqli_stmt_bind_param($stmt_detail, "iiisis", $id_order, $b_id, $s_id, $uk, $jml, $file);
                        if (!mysqli_stmt_execute($stmt_detail)) {
                            $errors[] = "Gagal menyimpan detail order: " . mysqli_stmt_error($stmt_detail);
                            $semua_berhasil = false;
                            break;
                        }
                    }

                    mysqli_stmt_close($stmt_detail);

                    if ($semua_berhasil) {
                        header("Location: order.php?status=created");
                        exit();
                    }
                }
            }
        }
    }
}

$pelanggan = mysqli_query($koneksi, "SELECT id_pelanggan, nama_pelanggan FROM pelanggan ORDER BY nama_pelanggan");
$bahan     = mysqli_query($koneksi, "SELECT id_bahan, nama_bahan, warna, harga_bahan FROM bahan_kaos ORDER BY nama_bahan");
$sablon    = mysqli_query($koneksi, "SELECT id_sablon, posisi_sablon, ukuran_sablon, biaya_sablon FROM opsi_sablon ORDER BY id_sablon DESC");

if (!$pelanggan || !$bahan || !$sablon) {
    die("Query error: " . htmlspecialchars(mysqli_error($koneksi)));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Order - Kaos Custom</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<nav>
    <div>Kaos Custom</div>
    <div>
        <a href="../docs/dashboard.php">Dashboard</a>
        <a href="../pelanggan/pelanggan.php">Pelanggan</a>
        <a href="../bahan/bahan.php">Bahan</a>
        <a href="../sablon/sablon.php">Sablon</a>
        <a href="order.php" class="active">Order</a>
    </div>
    <div>
        <?= htmlspecialchars($_SESSION["nama_lengkap"] ?? ""); ?> |
        <a href="../auth/logout.php" onclick="return confirm('Yakin ingin logout?');">Logout</a>
    </div>
</nav>

<div class="container">
    <h1>Tambah Order Kaos</h1>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul>
                <?php foreach ($errors as $err): ?>
                    <li><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="id_pelanggan">Pelanggan</label>
            <select id="id_pelanggan" name="id_pelanggan" required>
                <option value="">Pilih Pelanggan</option>
                <?php while ($p = mysqli_fetch_assoc($pelanggan)): ?>
                    <option value="<?= (int)$p['id_pelanggan']; ?>"><?= htmlspecialchars($p['nama_pelanggan'], ENT_QUOTES, 'UTF-8'); ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="tanggal_order">Tanggal Order</label>
            <input type="date" id="tanggal_order" name="tanggal_order" value="<?= date('Y-m-d'); ?>" required>
        </div>

        <div class="form-group">
            <label for="status_order">Status Order</label>
            <select id="status_order" name="status_order" required>
                <?php foreach ($daftar_status as $st): ?>
                    <option value="<?= $st; ?>"><?= $st; ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <h3>Detail Item Kaos</h3>

        <div class="form-group">
            <label>Bahan Kaos</label>
            <select name="id_bahan[]" required>
                <option value="">Pilih Bahan</option>
                <?php while ($b = mysqli_fetch_assoc($bahan)): ?>
                    <option value="<?= (int)$b['id_bahan']; ?>">
                        <?= htmlspecialchars($b['nama_bahan'], ENT_QUOTES, 'UTF-8'); ?> - <?= htmlspecialchars($b['warna'], ENT_QUOTES, 'UTF-8'); ?> (Rp <?= number_format((float)$b['harga_bahan'], 0, ',', '.'); ?>)
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Opsi Sablon</label>
            <select name="id_sablon[]" required>
                <option value="">Pilih Sablon</option>
                <?php while ($s = mysqli_fetch_assoc($sablon)): ?>
                    <option value="<?= (int)$s['id_sablon']; ?>">
                        <?= htmlspecialchars($s['posisi_sablon'], ENT_QUOTES, 'UTF-8'); ?> - <?= htmlspecialchars($s['ukuran_sablon'], ENT_QUOTES, 'UTF-8'); ?> (Rp <?= number_format((float)$s['biaya_sablon'], 0, ',', '.'); ?>)
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Ukuran</label>
            <select name="ukuran[]" required>
                <?php foreach ($daftar_ukuran as $uk): ?>
                    <option value="<?= $uk; ?>"><?= $uk; ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Jumlah</label>
            <input type="number" name="jumlah[]" min="1" value="1" required>
        </div>

        <div class="form-group">
            <label>File Desain (Opsional)</label>
            <input type="file" name="file_desain[]">
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan Order</button>
            <a href="order.php" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>

</body>
</html>
