<?php
require 'config/koneksi.php';
wajib_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header("Location: index.php"); exit; }
cek_csrf();

$id = (int)($_POST['id'] ?? 0);
$s = mysqli_prepare($koneksi, "DELETE FROM produk WHERE id_produk=?");
mysqli_stmt_bind_param($s, "i", $id);
mysqli_stmt_execute($s);
pesan("Produk berhasil dihapus.");
header("Location: index.php"); exit;
