<?php
// Halaman awal: arahkan sesuai status login
session_start();

if (isset($_SESSION["user_id"])) {
    header("Location: docs/dashboard.php");
} else {
    header("Location: auth/login.php");
}
exit;

