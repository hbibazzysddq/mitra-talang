<?php
// Konfirmasi pesanan diterima oleh Pelanggan (US20302)
require_once __DIR__ . '/../../config/app.php';
cek_role('Pelanggan');

$db = koneksi();

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    redirect_ke('pelanggan/pesanan/index.php');
}

$id_pesanan = isset($_POST['id_pesanan']) ? (int) $_POST['id_pesanan'] : 0;
$id_user = (int) $_SESSION['id_user'];

if ($id_pesanan <= 0) {
    $_SESSION['pesan_error'] = 'Pesanan tidak valid.';
    redirect_ke('pelanggan/pesanan/index.php');
}

mysqli_begin_transaction($db);

try {
    $qPesanan = mysqli_query(
        $db,
        "SELECT id_pesanan, status_pesanan
         FROM pesanan
         WHERE id_pesanan = $id_pesanan AND id_pelanggan = $id_user
         LIMIT 1
         FOR UPDATE"
    );
    $pesanan = $qPesanan ? mysqli_fetch_assoc($qPesanan) : null;

    if (!$pesanan) {
        mysqli_rollback($db);
        $_SESSION['pesan_error'] = 'Pesanan tidak ditemukan.';
        redirect_ke('pelanggan/pesanan/index.php');
    }

    if ($pesanan['status_pesanan'] != 'Dikirim') {
        mysqli_rollback($db);
        $_SESSION['pesan_error'] = 'Konfirmasi penerimaan hanya berlaku untuk pesanan berstatus Dikirim.';
        redirect_ke('pelanggan/pesanan/detail.php?id=' . $id_pesanan);
    }

    $updPesanan = mysqli_query(
        $db,
        "UPDATE pesanan
         SET status_pesanan = 'Selesai'
         WHERE id_pesanan = $id_pesanan
           AND id_pelanggan = $id_user
           AND status_pesanan = 'Dikirim'"
    );
    if (!$updPesanan || mysqli_affected_rows($db) !== 1) {
        throw new Exception('Gagal memperbarui status pesanan.');
    }

    mysqli_query(
        $db,
        "UPDATE pengiriman
         SET tanggal_diterima = NOW()
         WHERE id_pesanan = $id_pesanan AND tanggal_diterima IS NULL"
    );

    mysqli_commit($db);
    $_SESSION['pesan_sukses'] = 'Terima kasih! Pesanan ' . kode_pesanan($id_pesanan) . ' telah dikonfirmasi diterima dan berstatus Selesai.';
    redirect_ke('pelanggan/pesanan/detail.php?id=' . $id_pesanan);
} catch (Exception $e) {
    mysqli_rollback($db);
    $_SESSION['pesan_error'] = 'Konfirmasi penerimaan gagal diproses. Silakan coba lagi.';
    redirect_ke('pelanggan/pesanan/detail.php?id=' . $id_pesanan);
}
