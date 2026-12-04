<?php
require 'config/koneksi.php';
if (!empty($_SESSION['user'])) { header("Location: dashboard.php"); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $u = trim($_POST['username'] ?? '');
    $p = $_POST['password'] ?? '';
    if ($u === '' || $p === '') {
        $error = "Username dan password wajib diisi.";
    } else {
        $s = mysqli_prepare($koneksi, "SELECT nama, password FROM users WHERE username=?");
        mysqli_stmt_bind_param($s, "s", $u);
        mysqli_stmt_execute($s);
        $r = mysqli_fetch_assoc(mysqli_stmt_get_result($s));
        if ($r && password_verify($p, $r['password'])) {
            session_regenerate_id(true);
            $_SESSION['user'] = $r['nama'];
            header("Location: dashboard.php"); exit;
        }
        $error = "Username atau password salah.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masuk - Toko Cakra</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="masuk">
<form method="POST" class="form kartu-login" novalidate>
  <h1>Toko Cakra</h1>
  <p class="muted">Masuk untuk mengelola data produk.</p>
  <?php if ($error) { ?><div class="flash error"><?= e($error) ?></div><?php } ?>
  <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
  <label for="username">Username</label>
  <input id="username" name="username" autofocus value="<?= e($_POST['username'] ?? '') ?>">
  <label for="password">Password</label>
  <input id="password" name="password" type="password">
  <div class="aksi"><button class="btn utama">Masuk</button></div>
</form>
</body>
</html>
