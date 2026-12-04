<?php
// Koneksi database + fungsi bantu yang dipakai semua halaman
session_start();

$koneksi = mysqli_connect("localhost", "root", "", "db_toko");
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
mysqli_set_charset($koneksi, "utf8mb4");

// Token CSRF: mencegah form dikirim dari situs lain
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

function e($data) { // aman untuk ditampilkan di HTML (anti XSS)
    return htmlspecialchars((string)$data, ENT_QUOTES, 'UTF-8');
}
function wajib_login() { // halaman ini hanya untuk user yang sudah login
    if (empty($_SESSION['user'])) { header("Location: login.php"); exit; }
}
function cek_csrf() {
    if (!isset($_POST['csrf']) || !hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
        die("Permintaan tidak valid.");
    }
}
function pesan($teks, $jenis = 'ok') { // pesan sekali tampil
    $_SESSION['pesan'] = [$teks, $jenis];
}
function rupiah($angka) {
    return "Rp " . number_format((int)$angka, 0, ',', '.');
}

// Validasi input produk. Mengembalikan daftar error (kosong = valid).
function validasi($d, $id = 0) {
    global $koneksi;
    $er = [];
    $k = trim($d['kode_produk'] ?? '');
    $n = trim($d['nama_produk'] ?? '');
    $h = trim($d['harga'] ?? '');

    if ($k === '') $er[] = "Kode produk wajib diisi.";
    elseif (!preg_match('/^[A-Za-z0-9-]{2,20}$/', $k))
        $er[] = "Kode produk 2-20 karakter: huruf, angka, atau tanda hubung.";

    if ($n === '') $er[] = "Nama produk wajib diisi.";
    elseif (mb_strlen($n) > 100) $er[] = "Nama produk maksimal 100 karakter.";

    if (!ctype_digit($h) || strlen($h) > 10 || (int)$h > 2000000000)
        $er[] = "Harga harus angka bulat tanpa titik/koma, maksimal 2.000.000.000.";

    if (!$er) { // kode produk tidak boleh kembar
        $s = mysqli_prepare($koneksi, "SELECT 1 FROM produk WHERE kode_produk=? AND id_produk<>?");
        mysqli_stmt_bind_param($s, "si", $k, $id);
        mysqli_stmt_execute($s);
        if (mysqli_stmt_get_result($s)->num_rows) $er[] = "Kode produk $k sudah dipakai.";
    }
    return $er;
}
