<?php
// Proses pembaruan status pesanan oleh Admin (US10401)
require_once __DIR__ . '/../../config/app.php';
cek_role('Admin');

$db = koneksi();
$proses = isset($_GET['proses']) ? $_GET['proses'] : (isset($_POST['aksi']) ? $_POST['aksi'] : '');

if ($_SERVER['REQUEST_METHOD'] != 'POST' || $proses != 'update_status') {
    redirect_ke('admin/pesanan/index.php');
}

$id_pesanan = isset($_POST['id_pesanan']) ? (int) $_POST['id_pesanan'] : 0;
$status_baru = isset($_POST['status_pesanan']) ? trim($_POST['status_pesanan']) : '';
$kembali = isset($_POST['kembali']) ? $_POST['kembali'] : 'detail';
$id_admin = (int) $_SESSION['id_user'];

$statusDiizinkan = [
    'Menunggu Pembayaran',
    'Diproses',
    'Dikirim',
    'Selesai',
    'Dibatalkan',
];

if ($id_pesanan <= 0) {
    $_SESSION['pesan_error'] = 'Data pesanan tidak valid.';
    redirect_ke('admin/pesanan/index.php');
}

if (!in_array($status_baru, $statusDiizinkan)) {
    $_SESSION['pesan_error'] = 'Pilihan status pesanan tidak valid.';
    redirect_ke('admin/pesanan/index.php?view=detail&id=' . $id_pesanan);
}

$qCek = mysqli_query($db, "SELECT id_pesanan, status_pesanan FROM pesanan WHERE id_pesanan = $id_pesanan LIMIT 1");
$pesanan = $qCek ? mysqli_fetch_assoc($qCek) : null;

if (!$pesanan) {
    $_SESSION['pesan_error'] = 'Data pesanan tidak ditemukan.';
    redirect_ke('admin/pesanan/index.php');
}

$status_esc = mysqli_real_escape_string($db, $status_baru);
$update = mysqli_query(
    $db,
    "UPDATE pesanan
     SET status_pesanan = '$status_esc',
         id_admin = $id_admin
     WHERE id_pesanan = $id_pesanan"
);

if (!$update) {
    $_SESSION['pesan_error'] = 'Status pesanan gagal diperbarui. Silakan coba lagi.';
    redirect_ke('admin/pesanan/index.php?view=detail&id=' . $id_pesanan);
}

if ($status_baru == 'Selesai') {
    mysqli_query(
        $db,
        "UPDATE pengiriman
         SET tanggal_diterima = NOW()
         WHERE id_pesanan = $id_pesanan AND tanggal_diterima IS NULL"
    );
}

$_SESSION['pesan_sukses'] = 'Status pesanan ' . kode_pesanan($id_pesanan) . ' berhasil diubah menjadi ' . $status_baru . '.';

if ($kembali == 'list') {
    redirect_ke('admin/pesanan/index.php');
}
redirect_ke('admin/pesanan/index.php?view=detail&id=' . $id_pesanan);
