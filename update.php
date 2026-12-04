<?php
require 'config/koneksi.php';
wajib_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header("Location: index.php"); exit; }
cek_csrf();

$id = (int)($_POST['id'] ?? 0);
$er = validasi($_POST, $id);
if ($er) {
    $_SESSION['error'] = $er;
    $_SESSION['old'] = $_POST;
    header("Location: edit.php?id=$id"); exit;
}
$k = trim($_POST['kode_produk']);
$n = trim($_POST['nama_produk']);
$h = (int)$_POST['harga'];
$s = mysqli_prepare($koneksi, "UPDATE produk SET kode_produk=?, nama_produk=?, harga=? WHERE id_produk=?");
mysqli_stmt_bind_param($s, "ssii", $k, $n, $h, $id);
mysqli_stmt_execute($s);
pesan("Produk $n berhasil diperbarui.");
header("Location: index.php"); exit;
