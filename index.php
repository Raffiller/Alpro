<?php
session_start();
$pesan = "";
if (isset($_POST['login'])) {
    $u = trim($_POST['username']);
    $p = trim($_POST['password']);
    $ok = false;
    if (file_exists("pengguna.txt")) {
        $file = fopen("pengguna.txt", "r");
        while (!feof($file)) {
            $baris = trim(fgets($file));
            if ($baris == "") continue;
            $d = explode("|", $baris);          // format: username|password
            if (count($d) == 2 && $d[0] == $u && $d[1] == $p) { $ok = true; break; }
        }
        fclose($file);
    } else {
        $pesan = "File pengguna.txt tidak ditemukan";
    }
    if ($ok) {
        $_SESSION['user'] = $u;
        header("Location: utama.php");
        exit;
    } elseif ($pesan == "") {
        $pesan = "Username atau password salah";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login Admin Desa</title>
<style>
    body {
        min-height: 100vh;
        margin: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        font-family: Arial, sans-serif;
    }

    .login-box {
        text-align: center;
        padding: 20px;
    }

    .login-box h2 {
        margin-top: 0;
    }

    .form-group {
        margin-bottom: 15px;
    }

    .form-group label {
        display: block;
        margin-bottom: 5px;
    }

    .form-group input {
        width: 220px;
        padding: 6px;
        text-align: center;
    }

    button {
        padding: 6px 20px;
    }
</style>
</head>
<body>

<div class="login-box">
    <h2>Login Administrasi Data Penduduk</h2>

    <?php if ($pesan != "") echo "<p>" . htmlspecialchars($pesan) . "</p>"; ?>

    <form method="post">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit" name="login">Login</button>
    </form>
</div>

</body>
</html>