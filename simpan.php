<?php
require 'config/koneksi.php';
wajib_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header("Location: tambah.php"); exit; }
cek_csrf();

$er = validasi($_POST);
if ($er) {
    $_SESSION['error'] = $er;
    $_SESSION['old'] = $_POST;
    header("Location: tambah.php"); exit;
}
$k = trim($_POST['kode_produk']);
$n = trim($_POST['nama_produk']);
$h = (int)$_POST['harga'];
$s = mysqli_prepare($koneksi, "INSERT INTO produk (kode_produk, nama_produk, harga) VALUES (?,?,?)");
mysqli_stmt_bind_param($s, "ssi", $k, $n, $h);
mysqli_stmt_execute($s);
pesan("Produk $n berhasil ditambahkan.");
header("Location: index.php"); exit;
