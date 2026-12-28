<?php
// Proses keranjang belanja pelanggan (PHP Session + cek stok real-time)
require_once __DIR__ . '/../../config/app.php';
cek_role('Pelanggan');

$db = koneksi();
$proses = isset($_GET['proses']) ? $_GET['proses'] : (isset($_POST['aksi']) ? $_POST['aksi'] : '');

if (!isset($_SESSION['keranjang']) || !is_array($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

if ($proses == 'tambah') {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $id_produk = isset($_POST['id_produk']) ? (int) $_POST['id_produk'] : 0;
        $jumlah = isset($_POST['jumlah']) ? (int) $_POST['jumlah'] : 1;

        if ($id_produk <= 0 || $jumlah < 1) {
            $_SESSION['pesan_error'] = 'Produk atau jumlah pembelian tidak valid.';
            redirect_ke('katalog.php');
        }

        $query = mysqli_query(
            $db,
            "SELECT p.id_produk, p.nama_produk, COALESCE(s.jumlah, 0) AS jumlah_stok
             FROM produk p
             LEFT JOIN stok s ON s.id_produk = p.id_produk
             WHERE p.id_produk = $id_produk AND p.aktif = 1
             LIMIT 1"
        );
        $produk = $query ? mysqli_fetch_assoc($query) : null;

        if (!$produk) {
            $_SESSION['pesan_error'] = 'Produk tidak ditemukan atau sudah tidak dijual.';
            redirect_ke('katalog.php');
        }

        $stok_tersedia = (int) $produk['jumlah_stok'];
        $qty_lama = isset($_SESSION['keranjang'][$id_produk]) ? (int) $_SESSION['keranjang'][$id_produk] : 0;
        $qty_baru = $qty_lama + $jumlah;

        if ($stok_tersedia <= 0) {
            $_SESSION['pesan_error'] = 'Maaf, stok ' . $produk['nama_produk'] . ' sedang habis.';
            redirect_ke('detail_produk.php?id=' . $id_produk);
        }

        if ($qty_baru > $stok_tersedia) {
            $_SESSION['pesan_error'] = 'Jumlah melebihi stok tersedia untuk ' . $produk['nama_produk'] . ' (stok tersisa: ' . $stok_tersedia . ').';
            if ($qty_lama == 0) {
                redirect_ke('detail_produk.php?id=' . $id_produk);
            }
            redirect_ke('pelanggan/keranjang/index.php');
        }

        $_SESSION['keranjang'][$id_produk] = $qty_baru;
        $_SESSION['pesan_sukses'] = $produk['nama_produk'] . ' berhasil ditambahkan ke keranjang.';
        redirect_ke('pelanggan/keranjang/index.php');
    }
}

if ($proses == 'update') {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $daftarQty = [];
        if (isset($_POST['qty']) && is_array($_POST['qty'])) {
            $daftarQty = $_POST['qty'];
        } elseif (isset($_POST['id_produk']) && isset($_POST['jumlah'])) {
            $daftarQty[(int) $_POST['id_produk']] = $_POST['jumlah'];
        }

        $errors = [];
        $adaPerubahan = false;

        foreach ($daftarQty as $id_produk => $qty_input) {
            $id_produk = (int) $id_produk;
            if ($id_produk <= 0 || !isset($_SESSION['keranjang'][$id_produk])) {
                continue;
            }

            if (!is_numeric($qty_input)) {
                $errors[] = 'Jumlah produk tidak valid.';
                continue;
            }

            $qty = (int) $qty_input;
            if ($qty <= 0) {
                unset($_SESSION['keranjang'][$id_produk]);
                $adaPerubahan = true;
                continue;
            }

            $query = mysqli_query(
                $db,
                "SELECT p.nama_produk, p.aktif, COALESCE(s.jumlah, 0) AS jumlah_stok
                 FROM produk p
                 LEFT JOIN stok s ON s.id_produk = p.id_produk
                 WHERE p.id_produk = $id_produk
                 LIMIT 1"
            );
            $produk = $query ? mysqli_fetch_assoc($query) : null;

            if (!$produk || (int) $produk['aktif'] !== 1) {
                $errors[] = 'Produk #' . $id_produk . ' sudah tidak tersedia. Silakan hapus dari keranjang.';
                continue;
            }

            $stok_tersedia = (int) $produk['jumlah_stok'];
            if ($qty > $stok_tersedia) {
                $errors[] = $stok_tersedia <= 0
                    ? 'Stok ' . $produk['nama_produk'] . ' sedang habis. Silakan hapus dari keranjang.'
                    : 'Jumlah ' . $produk['nama_produk'] . ' melebihi stok tersedia (stok tersisa: ' . $stok_tersedia . ').';
                continue;
            }

            $_SESSION['keranjang'][$id_produk] = $qty;
            $adaPerubahan = true;
        }

        if (count($errors) > 0) {
            $_SESSION['pesan_error'] = implode(' ', $errors);
        } elseif ($adaPerubahan) {
            $_SESSION['pesan_sukses'] = 'Jumlah keranjang berhasil diperbarui.';
        }

        redirect_ke('pelanggan/keranjang/index.php');
    }
}

if ($proses == 'hapus') {
    $id_produk = isset($_POST['id_produk']) ? (int) $_POST['id_produk'] : (isset($_GET['id']) ? (int) $_GET['id'] : 0);
    if ($id_produk > 0 && isset($_SESSION['keranjang'][$id_produk])) {
        unset($_SESSION['keranjang'][$id_produk]);
        $_SESSION['pesan_sukses'] = 'Produk dihapus dari keranjang.';
    }
    redirect_ke('pelanggan/keranjang/index.php');
}

if ($proses == 'kosongkan') {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $_SESSION['keranjang'] = [];
        $_SESSION['pesan_sukses'] = 'Keranjang belanja berhasil dikosongkan.';
    }
    redirect_ke('pelanggan/keranjang/index.php');
}

redirect_ke('pelanggan/keranjang/index.php');
