<?php // Form dipakai bersama oleh tambah.php dan edit.php
// Butuh: $aksi (file tujuan), $v (nilai isian), $tombol, $id (opsional)
$errors = $_SESSION['error'] ?? [];
unset($_SESSION['error']);
?>
<?php if ($errors) { ?>
  <div class="flash error"><ul>
    <?php foreach ($errors as $m) { echo "<li>" . e($m) . "</li>"; } ?>
  </ul></div>
<?php } ?>
<form method="POST" action="<?= e($aksi) ?>" class="form" novalidate>
  <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
  <?php if (!empty($id)) { ?><input type="hidden" name="id" value="<?= (int)$id ?>"><?php } ?>

  <label for="kode_produk">Kode produk</label>
  <input id="kode_produk" name="kode_produk" maxlength="20" required value="<?= e($v['kode_produk'] ?? '') ?>" placeholder="contoh: BRS-001">

  <label for="nama_produk">Nama produk</label>
  <input id="nama_produk" name="nama_produk" maxlength="100" required value="<?= e($v['nama_produk'] ?? '') ?>" placeholder="contoh: Beras Premium 5 kg">

  <label for="harga">Harga (Rp)</label>
  <input id="harga" name="harga" inputmode="numeric" required value="<?= e($v['harga'] ?? '') ?>" placeholder="contoh: 68000">

  <div class="aksi">
    <button class="btn utama"><?= e($tombol) ?></button>
    <a class="btn" href="index.php">Batal</a>
  </div>
</form>
