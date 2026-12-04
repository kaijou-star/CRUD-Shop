<?php
require 'config/koneksi.php';
wajib_login();
$judul = "Data produk";

$cari = trim($_GET['cari'] ?? '');
if ($cari !== '') {
    $s = mysqli_prepare($koneksi,
        "SELECT * FROM produk WHERE kode_produk LIKE ? OR nama_produk LIKE ? ORDER BY id_produk DESC");
    $kw = "%$cari%";
    mysqli_stmt_bind_param($s, "ss", $kw, $kw);
} else {
    $s = mysqli_prepare($koneksi, "SELECT * FROM produk ORDER BY id_produk DESC");
}
mysqli_stmt_execute($s);
$hasil = mysqli_stmt_get_result($s);
include 'partials/header.php';
?>
<div class="judul-baris">
  <h1>Data produk</h1>
  <a class="btn utama" href="tambah.php">Tambah produk</a>
</div>

<form method="GET" class="cari">
  <input name="cari" placeholder="Cari kode atau nama produk" value="<?= e($cari) ?>">
  <button class="btn">Cari</button>
</form>

<div class="tabel-bungkus"><table>
  <tr><th>No.</th><th>Kode</th><th>Nama produk</th><th class="kanan">Harga</th><th>Aksi</th></tr>
  <?php $no = 1; while ($d = mysqli_fetch_assoc($hasil)) { ?>
  <tr>
    <td><?= $no++ ?></td>
    <td><?= e($d['kode_produk']) ?></td>
    <td><?= e($d['nama_produk']) ?></td>
    <td class="kanan"><?= rupiah($d['harga']) ?></td>
    <td class="aksi-sel">
      <a class="btn kecil" href="edit.php?id=<?= (int)$d['id_produk'] ?>">Edit</a>
      <form method="POST" action="hapus.php" onsubmit="return confirm('Hapus produk ini?')">
        <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
        <input type="hidden" name="id" value="<?= (int)$d['id_produk'] ?>">
        <button class="btn kecil bahaya">Hapus</button>
      </form>
    </td>
  </tr>
  <?php } ?>
  <?php if ($no === 1) { ?>
  <tr><td colspan="5" class="kosong">
    <?= $cari !== '' ? "Tidak ada produk yang cocok dengan \"" . e($cari) . "\"." : "Belum ada produk. Klik Tambah produk untuk mulai." ?>
  </td></tr>
  <?php } ?>
</table></div>
<?php include 'partials/footer.php'; ?>
