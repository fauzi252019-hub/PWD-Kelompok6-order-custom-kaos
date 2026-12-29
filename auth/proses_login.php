<?php
session_start();
require_once "../admin dan koneksi/koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.php");
    exit;
}

$username = trim($_POST["username"] ?? "");
$password = trim($_POST["password"] ?? "");

if ($username === "" || $password === "") {
    $_SESSION["login_error"] = "Username dan password wajib diisi.";
    header("Location: login.php");
    exit;
}

// Cari user dengan prepared statement (aman dari SQL Injection)
$stmt = mysqli_prepare($koneksi, "SELECT id, username, password, nama_lengkap FROM users WHERE username = ?");
if (!$stmt) {
    die("Query error: " . htmlspecialchars(mysqli_error($koneksi)));
}
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if ($user && password_verify($password, $user["password"])) {
    session_regenerate_id(true); // cegah session fixation

    $_SESSION["user_id"]      = $user["id"];
    $_SESSION["username"]     = $user["username"];
    $_SESSION["nama_lengkap"] = $user["nama_lengkap"];

    header("Location: ../docs/dashboard.php");
    exit;
}

$_SESSION["login_error"] = "Username atau password salah.";
header("Location: login.php");
exit;
