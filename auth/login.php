<?php
session_start();

//Tampilan halaman login

// Kalau sudah login, langsung ke dashboard
if (isset($_SESSION["user_id"])) {
    header("Location: ../docs/dashboard.php");
    exit;
}

$error = $_SESSION["login_error"] ?? "";
unset($_SESSION["login_error"]);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Kaos Custom</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body class="halaman-login">
    <form class="kotak-login" action="proses_login.php" method="POST" onsubmit="return validasiLogin()">
        <h1>Login Kaos Custom</h1>
        <p class="sub">Silakan login untuk melanjutkan</p>

        <?php if ($error !== ""): ?>
            <div class="alert alert-gagal"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <label for="username">Username</label>
        <input type="text" id="username" name="username" maxlength="50" autofocus>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" maxlength="100">

        <button type="submit" class="btn btn-primary btn-block">Login</button>
    </form>

    <script>
    function validasiLogin() {
        var u = document.getElementById("username").value.trim();
        var p = document.getElementById("password").value.trim();
        if (u === "") { alert("Username wajib diisi!"); return false; }
        if (p === "") { alert("Password wajib diisi!"); return false; }
        return true;
    }
    </script>
</body>
</html>
