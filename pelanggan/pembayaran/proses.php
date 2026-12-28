<?php
// Proses unggah & unggah ulang bukti transfer pembayaran pelanggan (US20201, US20202)
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../includes/upload.php';
cek_role('Pelanggan');

$db = koneksi();
$proses = isset($_GET['proses']) ? $_GET['proses'] : (isset($_POST['aksi']) ? $_POST['aksi'] : '');

if ($_SERVER['REQUEST_METHOD'] != 'POST' || $proses != 'unggah') {
    redirect_ke('pelanggan/pembayaran/index.php');
}

$id_pesanan = isset($_POST['id_pesanan']) ? (int) $_POST['id_pesanan'] : 0;
$id_user = (int) $_SESSION['id_user'];

if ($id_pesanan <= 0) {
    $_SESSION['pesan_error'] = 'Pesanan tidak valid.';
    redirect_ke('pelanggan/pembayaran/index.php');
}

$queryPesanan = mysqli_query(
    $db,
    "SELECT id_pesanan, status_pesanan
     FROM pesanan
     WHERE id_pesanan = $id_pesanan AND id_pelanggan = $id_user
     LIMIT 1"
);
$pesanan = $queryPesanan ? mysqli_fetch_assoc($queryPesanan) : null;

if (!$pesanan) {
    $_SESSION['pesan_error'] = 'Pesanan tidak ditemukan.';
    redirect_ke('pelanggan/pembayaran/index.php');
}

if ($pesanan['status_pesanan'] != 'Menunggu Pembayaran') {
    $_SESSION['pesan_error'] = 'Status pesanan ini tidak lagi menerima unggahan bukti pembayaran.';
    redirect_ke('pelanggan/pembayaran/index.php?id=' . $id_pesanan);
}

$queryBayar = mysqli_query(
    $db,
    "SELECT id_pembayaran, status_pembayaran
     FROM pembayaran
     WHERE id_pesanan = $id_pesanan
     ORDER BY id_pembayaran DESC
     LIMIT 1"
);
$bayarTerakhir = $queryBayar ? mysqli_fetch_assoc($queryBayar) : null;

if ($bayarTerakhir && $bayarTerakhir['status_pembayaran'] == 'Valid') {
    $_SESSION['pesan_error'] = 'Pembayaran untuk pesanan ini sudah diverifikasi Valid.';
    redirect_ke('pelanggan/pembayaran/index.php?id=' . $id_pesanan);
}

if ($bayarTerakhir && $bayarTerakhir['status_pembayaran'] == 'Menunggu Verifikasi') {
    $_SESSION['pesan_error'] = 'Bukti transfer sebelumnya masih menunggu verifikasi Admin.';
    redirect_ke('pelanggan/pembayaran/index.php?id=' . $id_pesanan);
}

$isUnggahUlang = ($bayarTerakhir && $bayarTerakhir['status_pembayaran'] == 'Ditolak');

$upload = upload_bukti_bayar(isset($_FILES['bukti_bayar']) ? $_FILES['bukti_bayar'] : null);
if ($upload['error'] != null) {
    $_SESSION['pesan_error'] = $upload['error'];
    redirect_ke('pelanggan/pembayaran/index.php?id=' . $id_pesanan);
}

$path_esc = mysqli_real_escape_string($db, $upload['path']);
$simpan = mysqli_query(
    $db,
    "INSERT INTO pembayaran (id_pesanan, bukti_bayar, status_pembayaran)
     VALUES ($id_pesanan, '$path_esc', 'Menunggu Verifikasi')"
);

if (!$simpan) {
    $fileBaru = dirname(__DIR__, 2) . '/' . $upload['path'];
    if (is_file($fileBaru)) {
        @unlink($fileBaru);
    }
    $_SESSION['pesan_error'] = 'Bukti pembayaran gagal disimpan. Silakan coba lagi.';
    redirect_ke('pelanggan/pembayaran/index.php?id=' . $id_pesanan);
}

$kode = kode_pesanan($id_pesanan);
if ($isUnggahUlang) {
    $_SESSION['pesan_sukses'] = 'Bukti transfer baru berhasil diunggah ulang untuk pesanan ' . $kode . '. Menunggu verifikasi kembali oleh Admin.';
} else {
    $_SESSION['pesan_sukses'] = 'Bukti transfer berhasil diunggah untuk pesanan ' . $kode . '. Status pembayaran kini Menunggu Verifikasi.';
}

redirect_ke('pelanggan/pembayaran/index.php?id=' . $id_pesanan);
