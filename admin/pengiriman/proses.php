<?php
// Proses input & pembaruan kurir JNE/J&T, nomor resi, dan estimasi hari manual (US10402)
require_once __DIR__ . '/../../config/app.php';
cek_role('Admin');

$db = koneksi();
$proses = isset($_GET['proses']) ? $_GET['proses'] : (isset($_POST['aksi']) ? $_POST['aksi'] : '');

if ($_SERVER['REQUEST_METHOD'] != 'POST' || $proses != 'simpan') {
    redirect_ke('admin/pengiriman/index.php');
}

$id_pesanan = isset($_POST['id_pesanan']) ? (int) $_POST['id_pesanan'] : 0;
$kurir = isset($_POST['kurir']) ? trim($_POST['kurir']) : '';
$no_resi = isset($_POST['no_resi']) ? trim($_POST['no_resi']) : '';
$estimasi_hari = isset($_POST['estimasi_hari']) ? (int) $_POST['estimasi_hari'] : 0;
$id_admin = (int) $_SESSION['id_user'];

if ($id_pesanan <= 0) {
    $_SESSION['pesan_error'] = 'Data pesanan tidak valid.';
    redirect_ke('admin/pengiriman/index.php');
}

if (!in_array($kurir, ['JNE', 'J&T'])) {
    $_SESSION['pesan_error'] = 'Pilih kurir pengiriman yang valid (JNE atau J&T).';
    redirect_ke('admin/pengiriman/index.php?id=' . $id_pesanan);
}

$panjangResi = strlen($no_resi);
if ($panjangResi < 5 || $panjangResi > 50) {
    $_SESSION['pesan_error'] = 'Nomor resi wajib diisi (5 sampai 50 karakter).';
    redirect_ke('admin/pengiriman/index.php?id=' . $id_pesanan);
}

if ($estimasi_hari < 2 || $estimasi_hari > 7) {
    $_SESSION['pesan_error'] = 'Estimasi hari pengiriman wajib di antara 2 sampai 7 hari.';
    redirect_ke('admin/pengiriman/index.php?id=' . $id_pesanan);
}

mysqli_begin_transaction($db);

try {
    $qPesanan = mysqli_query(
        $db,
        "SELECT id_pesanan, status_pesanan
         FROM pesanan
         WHERE id_pesanan = $id_pesanan
         LIMIT 1
         FOR UPDATE"
    );
    $pesanan = $qPesanan ? mysqli_fetch_assoc($qPesanan) : null;

    if (!$pesanan) {
        mysqli_rollback($db);
        $_SESSION['pesan_error'] = 'Data pesanan tidak ditemukan.';
        redirect_ke('admin/pengiriman/index.php');
    }

    if (!in_array($pesanan['status_pesanan'], ['Diproses', 'Dikirim'])) {
        mysqli_rollback($db);
        $_SESSION['pesan_error'] = 'Pengiriman hanya dapat diinput untuk pesanan berstatus Diproses atau Dikirim.';
        redirect_ke('admin/pengiriman/index.php?id=' . $id_pesanan);
    }

    $kurir_esc = mysqli_real_escape_string($db, $kurir);
    $resi_esc = mysqli_real_escape_string($db, $no_resi);

    $qCek = mysqli_query(
        $db,
        "SELECT id_pengiriman FROM pengiriman WHERE id_pesanan = $id_pesanan LIMIT 1 FOR UPDATE"
    );
    $sudahAda = ($qCek && mysqli_num_rows($qCek) > 0);

    if ($sudahAda) {
        $simpan = mysqli_query(
            $db,
            "UPDATE pengiriman
             SET kurir = '$kurir_esc',
                 no_resi = '$resi_esc',
                 estimasi_hari = $estimasi_hari
             WHERE id_pesanan = $id_pesanan"
        );
    } else {
        $simpan = mysqli_query(
            $db,
            "INSERT INTO pengiriman (id_pesanan, kurir, no_resi, tanggal_kirim, estimasi_hari)
             VALUES ($id_pesanan, '$kurir_esc', '$resi_esc', NOW(), $estimasi_hari)"
        );
    }

    if (!$simpan) {
        throw new Exception('Gagal menyimpan data pengiriman.');
    }

    $updPesanan = mysqli_query(
        $db,
        "UPDATE pesanan
         SET status_pesanan = 'Dikirim',
             id_admin = $id_admin
         WHERE id_pesanan = $id_pesanan
           AND status_pesanan IN ('Diproses', 'Dikirim')"
    );
    if (!$updPesanan) {
        throw new Exception('Gagal memperbarui status pesanan.');
    }

    mysqli_commit($db);
    $kode = kode_pesanan($id_pesanan);
    if ($sudahAda) {
        $_SESSION['pesan_sukses'] = 'Data pengiriman pesanan ' . $kode . ' diperbarui (' . $kurir . ' - ' . $no_resi . ', estimasi ' . $estimasi_hari . ' hari).';
    } else {
        $_SESSION['pesan_sukses'] = 'Pengiriman pesanan ' . $kode . ' berhasil disimpan (' . $kurir . ' - ' . $no_resi . ', estimasi ' . $estimasi_hari . ' hari). Status pesanan kini Dikirim.';
    }
    redirect_ke('admin/pengiriman/index.php');
} catch (Exception $e) {
    mysqli_rollback($db);
    $_SESSION['pesan_error'] = 'Data pengiriman gagal disimpan. Silakan coba lagi.';
    redirect_ke('admin/pengiriman/index.php?id=' . $id_pesanan);
}
