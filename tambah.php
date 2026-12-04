<?php
require 'config/koneksi.php';
wajib_login();
$judul = "Tambah produk";
$v = $_SESSION['old'] ?? [];   // isian lama jika validasi gagal
unset($_SESSION['old']);
$aksi = "simpan.php";
$tombol = "Simpan produk";
include 'partials/header.php';
?>
<h1>Tambah produk</h1>
<?php include 'partials/form.php'; ?>
<?php include 'partials/footer.php'; ?>
