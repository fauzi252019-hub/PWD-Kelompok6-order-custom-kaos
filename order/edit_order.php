<?php
include "../config/auth.php";
require_once __DIR__ . "/../auth/koneksi.php";

$daftar_status = ['Pending', 'Diproses', 'Selesai', 'Batal'];
$errors = [];

$id = 0;
if (isset($_POST['id_order'])) {
    $id = (int)$_POST['id_order'];
} elseif (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
}

if ($id <= 0) {
    header("Location: order.php");
    exit();
}

$stmt = mysqli_prepare($koneksi, "SELECT id_order, kode_order, id_pelanggan, tanggal_order, status_order FROM orders WHERE id_order = ?");
if (!$stmt) {
    die("Query error: " . htmlspecialchars(mysqli_error($koneksi)));
}
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$data) {
    die("Data order tidak ditemukan. <a href='order.php'>Kembali</a>");
}

$id_pelanggan  = (int)$data['id_pelanggan'];
$tanggal_value = date('Y-m-d\TH:i', strtotime($data['tanggal_order']));
$status_order  = $data['status_order'];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_pelanggan  = isset($_POST['id_pelanggan']) ? (int)$_POST['id_pelanggan'] : 0;
    $tanggal_input = trim($_POST['tanggal_order'] ?? '');
    $status_order  = trim($_POST['status_order'] ?? '');

    if ($id_pelanggan <= 0) {
        $errors[] = "Pelanggan wajib dipilih.";
    }

    if ($tanggal_input === "" || strtotime($tanggal_input) === false) {
        $errors[] = "Tanggal order tidak valid.";
    } else {
        $tanggal_sql = date('Y-m-d H:i:s', strtotime($tanggal_input));
        $tanggal_value = date('Y-m-d\TH:i', strtotime($tanggal_input));
    }

    if (!in_array($status_order, $daftar_status, true)) {
        $errors[] = "Status order tidak valid.";
    }

    if (empty($errors)) {
        $stmt_upd = mysqli_prepare(
            $koneksi,
            "UPDATE orders SET id_pelanggan = ?, tanggal_order = ?, status_order = ? WHERE id_order = ?"
        );
        if ($stmt_upd) {
            mysqli_stmt_bind_param($stmt_upd, "issi", $id_pelanggan, $tanggal_sql, $status_order, $id);
            if (mysqli_stmt_execute($stmt_upd)) {
                mysqli_stmt_close($stmt_upd);
                header("Location: order.php?status=updated");
                exit();
            } else {
                $errors[] = "Gagal memperbarui order: " . mysqli_stmt_error($stmt_upd);
                mysqli_stmt_close($stmt_upd);
            }
        } else {
            $errors[] = "Gagal menyiapkan query: " . mysqli_error($koneksi);
        }
    }
}

$pelanggan = mysqli_query($koneksi, "SELECT id_pelanggan, nama_pelanggan FROM pelanggan ORDER BY nama_pelanggan");
if (!$pelanggan) {
    die("Query error: " . htmlspecialchars(mysqli_error($koneksi)));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Order - Kaos Custom</title>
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
    <h1>Edit Order: <?= htmlspecialchars($data['kode_order'], ENT_QUOTES, 'UTF-8'); ?></h1>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul>
                <?php foreach ($errors as $err): ?>
                    <li><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="edit_order.php" method="POST">
        <input type="hidden" name="id_order" value="<?= (int)$data['id_order']; ?>">

        <div class="form-group">
            <label for="id_pelanggan">Pelanggan</label>
            <select id="id_pelanggan" name="id_pelanggan" required>
                <option value="">Pilih Pelanggan</option>
                <?php while ($p = mysqli_fetch_assoc($pelanggan)): ?>
                    <option value="<?= (int)$p['id_pelanggan']; ?>" <?= (int)$p['id_pelanggan'] === $id_pelanggan ? 'selected' : ''; ?>>
                        <?= htmlspecialchars($p['nama_pelanggan'], ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="tanggal_order">Tanggal & Waktu Order</label>
            <input type="datetime-local" id="tanggal_order" name="tanggal_order" value="<?= htmlspecialchars($tanggal_value, ENT_QUOTES, 'UTF-8'); ?>" required>
        </div>

        <div class="form-group">
            <label for="status_order">Status Order</label>
            <select id="status_order" name="status_order" required>
                <?php foreach ($daftar_status as $st): ?>
                    <option value="<?= $st; ?>" <?= $st === $status_order ? 'selected' : ''; ?>><?= $st; ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="detail_order.php?id=<?= (int)$data['id_order']; ?>" class="btn btn-secondary">Lihat Detail Item</a>
            <a href="order.php" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

</body>
</html>
