<?php
// Proses pembaruan jumlah stok produk (panel Admin)
require_once __DIR__ . '/../../config/app.php';
cek_role('Admin');

$db = koneksi();
$proses = isset($_GET['proses']) ? $_GET['proses'] : '';

if ($proses == 'update') {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : (isset($_POST['id_produk']) ? (int) $_POST['id_produk'] : 0);
        $jumlah_input = isset($_POST['jumlah']) ? trim($_POST['jumlah']) : '';

        if ($id <= 0 || $jumlah_input === '' || !is_numeric($jumlah_input) || $jumlah_input < 0) {
            $_SESSION['pesan_error'] = 'Jumlah stok harus berupa angka 0 atau lebih.';
            redirect_ke('admin/stok/index.php?status=gagal');
        }

        $jumlah = (int) $jumlah_input;

        $cekProduk = mysqli_query($db, "SELECT id_produk FROM produk WHERE id_produk = $id AND aktif = 1 LIMIT 1");
        if (!$cekProduk || mysqli_num_rows($cekProduk) == 0) {
            $_SESSION['pesan_error'] = 'Produk tidak ditemukan atau sudah dihapus.';
            redirect_ke('admin/stok/index.php?status=gagal');
        }

        $cekStok = mysqli_query($db, "SELECT id_stok FROM stok WHERE id_produk = $id LIMIT 1");
        if ($cekStok && mysqli_num_rows($cekStok) > 0) {
            $ok = mysqli_query($db, "UPDATE stok SET jumlah = $jumlah, tanggal_update = NOW() WHERE id_produk = $id");
        } else {
            $ok = mysqli_query($db, "INSERT INTO stok (id_produk, jumlah) VALUES ($id, $jumlah)");
        }

        if ($ok) {
            redirect_ke('admin/stok/index.php?status=sukses');
        }
        redirect_ke('admin/stok/index.php?status=gagal');
    }
}

redirect_ke('admin/stok/index.php');
