<?php
// Proses checkout pesanan pelanggan (validasi stok real-time & simpan transaksi DB)
require_once __DIR__ . '/../../config/app.php';
cek_role('Pelanggan');

$db = koneksi();
$proses = isset($_GET['proses']) ? $_GET['proses'] : (isset($_POST['aksi']) ? $_POST['aksi'] : '');

if ($_SERVER['REQUEST_METHOD'] != 'POST' || $proses != 'simpan') {
    redirect_ke('pelanggan/checkout/index.php');
}

if (!isset($_SESSION['keranjang']) || !is_array($_SESSION['keranjang']) || count($_SESSION['keranjang']) == 0) {
    $_SESSION['pesan_error'] = 'Keranjang belanja masih kosong. Silakan pilih produk terlebih dahulu.';
    redirect_ke('pelanggan/keranjang/index.php');
}

$alamat = isset($_POST['alamat_pengiriman']) ? trim($_POST['alamat_pengiriman']) : '';
if (strlen($alamat) < 10) {
    $_SESSION['checkout_alamat_lama'] = $alamat;
    $_SESSION['pesan_error'] = 'Alamat pengiriman wajib diisi lengkap (minimal 10 karakter).';
    redirect_ke('pelanggan/checkout/index.php');
}
if (strlen($alamat) > 1000) {
    $_SESSION['checkout_alamat_lama'] = $alamat;
    $_SESSION['pesan_error'] = 'Alamat pengiriman maksimal 1000 karakter.';
    redirect_ke('pelanggan/checkout/index.php');
}

$keranjang = $_SESSION['keranjang'];
ksort($keranjang);

$id_pelanggan = (int) $_SESSION['id_user'];
$itemValid = [];

mysqli_begin_transaction($db);

try {
    foreach ($keranjang as $id_produk => $qty) {
        $id_produk = (int) $id_produk;
        $qty = (int) $qty;

        if ($id_produk <= 0 || $qty <= 0) {
            mysqli_rollback($db);
            $_SESSION['checkout_alamat_lama'] = $alamat;
            $_SESSION['pesan_error'] = 'Data item di keranjang tidak valid.';
            redirect_ke('pelanggan/keranjang/index.php');
        }

        $queryProduk = mysqli_query(
            $db,
            "SELECT p.id_produk, p.nama_produk, p.harga, p.aktif, COALESCE(s.jumlah, 0) AS jumlah_stok
             FROM produk p
             LEFT JOIN stok s ON s.id_produk = p.id_produk
             WHERE p.id_produk = $id_produk
             LIMIT 1
             FOR UPDATE"
        );
        $produk = $queryProduk ? mysqli_fetch_assoc($queryProduk) : null;

        if (!$produk || (int) $produk['aktif'] !== 1) {
            mysqli_rollback($db);
            $_SESSION['checkout_alamat_lama'] = $alamat;
            $_SESSION['pesan_error'] = 'Salah satu produk di keranjang sudah tidak tersedia. Silakan perbarui keranjang.';
            redirect_ke('pelanggan/keranjang/index.php');
        }

        $stok_tersedia = (int) $produk['jumlah_stok'];
        if ($qty > $stok_tersedia) {
            mysqli_rollback($db);
            $_SESSION['checkout_alamat_lama'] = $alamat;
            $_SESSION['pesan_error'] = $stok_tersedia <= 0
                ? 'Stok ' . $produk['nama_produk'] . ' sedang habis. Silakan hapus dari keranjang.'
                : 'Jumlah ' . $produk['nama_produk'] . ' melebihi stok tersedia (stok tersisa: ' . $stok_tersedia . ').';
            redirect_ke('pelanggan/keranjang/index.php');
        }

        $itemValid[] = [
            'id_produk' => $id_produk,
            'jumlah' => $qty,
            'harga_satuan' => (int) $produk['harga'],
        ];
    }

    if (count($itemValid) == 0) {
        mysqli_rollback($db);
        $_SESSION['pesan_error'] = 'Keranjang belanja masih kosong.';
        redirect_ke('pelanggan/keranjang/index.php');
    }

    $alamat_esc = mysqli_real_escape_string($db, $alamat);
    $insertPesanan = mysqli_query(
        $db,
        "INSERT INTO pesanan (id_pelanggan, alamat_pengiriman, status_pesanan)
         VALUES ($id_pelanggan, '$alamat_esc', 'Menunggu Pembayaran')"
    );

    if (!$insertPesanan) {
        throw new Exception('Gagal menyimpan data pesanan.');
    }

    $id_pesanan = (int) mysqli_insert_id($db);

    foreach ($itemValid as $item) {
        $id_produk = (int) $item['id_produk'];
        $jumlah = (int) $item['jumlah'];
        $harga_satuan = (int) $item['harga_satuan'];

        $insertDetail = mysqli_query(
            $db,
            "INSERT INTO detail_pesanan (id_pesanan, id_produk, jumlah, harga_satuan)
             VALUES ($id_pesanan, $id_produk, $jumlah, $harga_satuan)"
        );

        if (!$insertDetail) {
            throw new Exception('Gagal menyimpan rincian pesanan.');
        }
    }

    // Catatan: stok dipotong otomatis saat pembayaran ditetapkan 'Valid' oleh Admin (US10302).
    mysqli_commit($db);
    $_SESSION['keranjang'] = [];
    unset($_SESSION['checkout_alamat_lama']);
    $_SESSION['pesan_sukses'] = 'Pesanan ' . kode_pesanan($id_pesanan) . ' berhasil dibuat. Silakan lakukan pembayaran transfer bank.';

    if (is_file(__DIR__ . '/../pembayaran/index.php')) {
        redirect_ke('pelanggan/pembayaran/index.php?id=' . $id_pesanan);
    }
    redirect_ke('pelanggan/checkout/index.php?view=sukses&id=' . $id_pesanan);
} catch (Exception $e) {
    mysqli_rollback($db);
    $_SESSION['checkout_alamat_lama'] = $alamat;
    $_SESSION['pesan_error'] = 'Pesanan gagal diproses. Silakan coba lagi.';
    redirect_ke('pelanggan/checkout/index.php');
}
