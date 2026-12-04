<?php // Isi $judul sebelum include file ini
$pesan = $_SESSION['pesan'] ?? null;
unset($_SESSION['pesan']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($judul) ?> - Toko Cakra</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="bar">
  <strong class="brand">Toko Cakra</strong>
  <nav>
    <a href="dashboard.php">Dashboard</a>
    <a href="index.php">Data produk</a>
  </nav>
  <span class="who"><?= e($_SESSION['user']) ?> <a href="logout.php">Keluar</a></span>
</header>
<main>
<?php if ($pesan) { ?>
  <div class="flash <?= e($pesan[1]) ?>"><?= e($pesan[0]) ?></div>
<?php } ?>
