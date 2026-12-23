<?php
include "../config/auth.php";
require_once "../admin dan koneksi/koneksi.php";

$errors = array();

$id = 0;
if (isset($_POST["id"])) {
    $id = (int) $_POST["id"];
} elseif (isset($_GET["id"])) {
    $id = (int) $_GET["id"];
}

if ($id <= 0) {
    header("Location: pelanggan.php");
    exit;
}

$stmt = mysqli_prepare($koneksi, "SELECT * FROM pelanggan WHERE id_pelanggan = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$data) {
    die("Data pelanggan tidak ditemukan. <a href='pelanggan.php'>Kembali</a>");
}

$nama_pelanggan = $data["nama_pelanggan"];
$no_hp          = $data["no_hp"];
$alamat_lengkap = $data["alamat_lengkap"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama_pelanggan = isset($_POST["nama_pelanggan"]) ? trim($_POST["nama_pelanggan"]) : "";
    $no_hp          = isset($_POST["no_hp"])          ? trim($_POST["no_hp"])          : "";
    $alamat_lengkap = isset($_POST["alamat_lengkap"]) ? trim($_POST["alamat_lengkap"]) : "";

    if ($nama_pelanggan === "") {
        $errors[] = "Nama pelanggan wajib diisi.";
    } elseif (strlen($nama_pelanggan) > 100) {
        $errors[] = "Nama pelanggan maksimal 100 karakter.";
    }

    if ($no_hp === "") {
        $errors[] = "No HP wajib diisi.";
    } elseif (!ctype_digit($no_hp) || strlen($no_hp) < 10 || strlen($no_hp) > 20) {
        $errors[] = "No HP harus berisi 10-20 digit angka.";
    }

    if ($alamat_lengkap === "") {
        $errors[] = "Alamat lengkap wajib diisi.";
    }

    if (empty($errors)) {
        $sql = "UPDATE pelanggan SET nama_pelanggan = ?, no_hp = ?, alamat_lengkap = ? WHERE id_pelanggan = ?";
        $stmt = mysqli_prepare($koneksi, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "sssi", $nama_pelanggan, $no_hp, $alamat_lengkap, $id);
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                header("Location: pelanggan.php?status=diubah");
                exit;
            }
            $errors[] = "Gagal mengubah data: " . mysqli_stmt_error($stmt);
            mysqli_stmt_close($stmt);
        } else {
            $errors[] = "Gagal mengubah data: " . mysqli_error($koneksi);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pelanggan - Kaos Custom</title>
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
        <h1>Edit Pelanggan</h1>

        <?php if (!empty($errors)) { ?>
            <div class="alert alert-gagal">
                <ul>
                    <?php foreach ($errors as $pesan) { ?>
                        <li><?php echo htmlspecialchars($pesan); ?></li>
                    <?php } ?>
                </ul>
            </div>
        <?php } ?>

        <form class="form" action="edit_pelanggan.php" method="POST" onsubmit="return validasiPelanggan(this)">
            <input type="hidden" name="id" value="<?php echo $id; ?>">

            <label for="nama_pelanggan">Nama Pelanggan <span class="wajib">*</span></label>
            <input type="text" id="nama_pelanggan" name="nama_pelanggan" maxlength="100" value="<?php echo htmlspecialchars($nama_pelanggan); ?>">

            <label for="no_hp">No HP <span class="wajib">*</span></label>
            <input type="text" id="no_hp" name="no_hp" maxlength="20" value="<?php echo htmlspecialchars($no_hp); ?>">

            <label for="alamat_lengkap">Alamat Lengkap <span class="wajib">*</span></label>
            <textarea id="alamat_lengkap" name="alamat_lengkap" rows="3"><?php echo htmlspecialchars($alamat_lengkap); ?></textarea>

            <div class="tombol">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="pelanggan.php" class="btn">Batal</a>
            </div>
        </form>
    </div>

    <script>
    function validasiPelanggan(f) {
        var pesan = [];
        f.nama_pelanggan.classList.remove("error-input");
        f.no_hp.classList.remove("error-input");
        f.alamat_lengkap.classList.remove("error-input");

        if (f.nama_pelanggan.value.trim() === "") {
            pesan.push("Nama pelanggan wajib diisi.");
            f.nama_pelanggan.classList.add("error-input");
        }
        if (!/^[0-9]{10,20}$/.test(f.no_hp.value.trim())) {
            pesan.push("No HP harus 10-20 digit angka.");
            f.no_hp.classList.add("error-input");
        }
        if (f.alamat_lengkap.value.trim() === "") {
            pesan.push("Alamat lengkap wajib diisi.");
            f.alamat_lengkap.classList.add("error-input");
        }

        if (pesan.length > 0) {
            alert(pesan.join("\n"));
            return false;
        }
        return confirm("Simpan perubahan data pelanggan?");
    }
    </script>
</body>
</html>
