<?php
require 'config/koneksi.php';
wajib_login();
$judul = "Edit produk";
$id = (int)($_GET['id'] ?? 0);

$s = mysqli_prepare($koneksi, "SELECT * FROM produk WHERE id_produk=?");
mysqli_stmt_bind_param($s, "i", $id);
mysqli_stmt_execute($s);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($s));
if (!$data) { pesan("Produk tidak ditemukan.", "error"); header("Location: index.php"); exit; }

$v = $_SESSION['old'] ?? $data;
unset($_SESSION['old']);
$aksi = "update.php";
$tombol = "Simpan perubahan";
include 'partials/header.php';
?>
<h1>Edit produk</h1>
<?php include 'partials/form.php'; ?>
<?php include 'partials/footer.php'; ?>
