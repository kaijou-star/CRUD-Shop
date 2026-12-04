<?php
require 'config/koneksi.php';
wajib_login();
$judul = "Dashboard";

$st = mysqli_fetch_assoc(mysqli_query($koneksi,
    "SELECT COUNT(*) jml, COALESCE(AVG(harga),0) rata, COALESCE(MAX(harga),0) maks FROM produk"));
$baru = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY id_produk DESC LIMIT 5");
include 'partials/header.php';
?>
<h1>Halo, <?= e($_SESSION['user']) ?></h1>
<p class="muted">Ringkasan isi toko hari ini.</p>

<dl class="ringkas">
  <div><dt>Jumlah produk</dt><dd><?= (int)$st['jml'] ?></dd></div>
  <div><dt>Harga rata-rata</dt><dd><?= rupiah($st['rata']) ?></dd></div>
  <div><dt>Harga tertinggi</dt><dd><?= rupiah($st['maks']) ?></dd></div>
</dl>

<div class="judul-baris">
  <h2>Produk terbaru</h2>
  <a class="btn utama" href="tambah.php">Tambah produk</a>
</div>
<div class="tabel-bungkus"><table>
  <tr><th>Kode</th><th>Nama produk</th><th class="kanan">Harga</th></tr>
  <?php while ($d = mysqli_fetch_assoc($baru)) { ?>
  <tr><td><?= e($d['kode_produk']) ?></td><td><?= e($d['nama_produk']) ?></td>
      <td class="kanan"><?= rupiah($d['harga']) ?></td></tr>
  <?php } ?>
</table></div>
<?php include 'partials/footer.php'; ?>
