<?php
// Proses CRUD produk (panel Admin)
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../includes/upload.php';
cek_role('Admin');

$db = koneksi();
$proses = isset($_GET['proses']) ? $_GET['proses'] : '';

if ($proses == 'insert') {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $id_kategori = isset($_POST['id_kategori']) ? (int) $_POST['id_kategori'] : 0;
        $nama_produk = isset($_POST['nama_produk']) ? trim($_POST['nama_produk']) : '';
        $jenis = isset($_POST['jenis']) ? trim($_POST['jenis']) : '';
        $deskripsi = isset($_POST['deskripsi']) ? trim($_POST['deskripsi']) : '';
        $harga_input = isset($_POST['harga']) ? trim($_POST['harga']) : '';
        $stok_input = isset($_POST['stok']) ? trim($_POST['stok']) : '';
        $unggulan = isset($_POST['unggulan']) ? 1 : 0;

        $cekKat = mysqli_query($db, "SELECT id_kategori FROM kategori WHERE id_kategori = $id_kategori LIMIT 1");

        if ($nama_produk == '' || strlen($nama_produk) > 100) {
            $_SESSION['pesan_error'] = 'Nama produk wajib diisi (maksimal 100 karakter).';
            redirect_ke('admin/produk/index.php?view=input&status=gagal');
        }
        if ($id_kategori <= 0 || !$cekKat || mysqli_num_rows($cekKat) == 0) {
            $_SESSION['pesan_error'] = 'Pilih kategori produk yang valid.';
            redirect_ke('admin/produk/index.php?view=input&status=gagal');
        }
        if (strlen($jenis) > 50) {
            $_SESSION['pesan_error'] = 'Jenis / kemasan maksimal 50 karakter.';
            redirect_ke('admin/produk/index.php?view=input&status=gagal');
        }
        if ($harga_input === '' || !is_numeric($harga_input) || $harga_input < 0) {
            $_SESSION['pesan_error'] = 'Harga wajib diisi dan tidak boleh negatif.';
            redirect_ke('admin/produk/index.php?view=input&status=gagal');
        }
        if ($stok_input === '' || !is_numeric($stok_input) || $stok_input < 0) {
            $_SESSION['pesan_error'] = 'Stok awal wajib diisi dan tidak boleh negatif.';
            redirect_ke('admin/produk/index.php?view=input&status=gagal');
        }

        $upload = upload_foto_produk(isset($_FILES['foto']) ? $_FILES['foto'] : null);
        if ($upload['error'] != null) {
            $_SESSION['pesan_error'] = $upload['error'];
            redirect_ke('admin/produk/index.php?view=input&status=gagal');
        }

        $harga = (int) $harga_input;
        $stok_awal = (int) $stok_input;
        $nama_esc = mysqli_real_escape_string($db, $nama_produk);
        $jenis_sql = $jenis != '' ? "'" . mysqli_real_escape_string($db, $jenis) . "'" : 'NULL';
        $desc_sql = $deskripsi != '' ? "'" . mysqli_real_escape_string($db, $deskripsi) . "'" : 'NULL';
        $foto_sql = $upload['path'] != null ? "'" . mysqli_real_escape_string($db, $upload['path']) . "'" : 'NULL';

        $sqlProduk = "INSERT INTO produk (id_kategori, nama_produk, jenis, deskripsi, harga, foto, unggulan, aktif)
                      VALUES ($id_kategori, '$nama_esc', $jenis_sql, $desc_sql, $harga, $foto_sql, $unggulan, 1)";
        $simpanProduk = mysqli_query($db, $sqlProduk);

        if ($simpanProduk) {
            $id_baru = mysqli_insert_id($db);
            $simpanStok = mysqli_query($db, "INSERT INTO stok (id_produk, jumlah) VALUES ($id_baru, $stok_awal)");
            if ($simpanStok) {
                redirect_ke('admin/produk/index.php?status=sukses');
            }
        }

        if (!empty($upload['path'])) {
            $file_baru = dirname(__DIR__, 2) . '/' . $upload['path'];
            if (is_file($file_baru)) {
                @unlink($file_baru);
            }
        }
        $_SESSION['pesan_error'] = 'Produk gagal disimpan. Silakan coba lagi.';
        redirect_ke('admin/produk/index.php?view=input&status=gagal');
    }
}

if ($proses == 'update') {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        $queryLama = mysqli_query($db, "SELECT * FROM produk WHERE id_produk = $id AND aktif = 1 LIMIT 1");
        $produkLama = $queryLama ? mysqli_fetch_assoc($queryLama) : null;

        if (!$produkLama) {
            redirect_ke('admin/produk/index.php?status=gagal');
        }

        $id_kategori = isset($_POST['id_kategori']) ? (int) $_POST['id_kategori'] : 0;
        $nama_produk = isset($_POST['nama_produk']) ? trim($_POST['nama_produk']) : '';
        $jenis = isset($_POST['jenis']) ? trim($_POST['jenis']) : '';
        $deskripsi = isset($_POST['deskripsi']) ? trim($_POST['deskripsi']) : '';
        $harga_input = isset($_POST['harga']) ? trim($_POST['harga']) : '';
        $unggulan = isset($_POST['unggulan']) ? 1 : 0;

        $cekKat = mysqli_query($db, "SELECT id_kategori FROM kategori WHERE id_kategori = $id_kategori LIMIT 1");

        if ($nama_produk == '' || strlen($nama_produk) > 100) {
            $_SESSION['pesan_error'] = 'Nama produk wajib diisi (maksimal 100 karakter).';
            redirect_ke("admin/produk/index.php?view=edit&id=$id&status=gagal");
        }
        if ($id_kategori <= 0 || !$cekKat || mysqli_num_rows($cekKat) == 0) {
            $_SESSION['pesan_error'] = 'Pilih kategori produk yang valid.';
            redirect_ke("admin/produk/index.php?view=edit&id=$id&status=gagal");
        }
        if (strlen($jenis) > 50) {
            $_SESSION['pesan_error'] = 'Jenis / kemasan maksimal 50 karakter.';
            redirect_ke("admin/produk/index.php?view=edit&id=$id&status=gagal");
        }
        if ($harga_input === '' || !is_numeric($harga_input) || $harga_input < 0) {
            $_SESSION['pesan_error'] = 'Harga wajib diisi dan tidak boleh negatif.';
            redirect_ke("admin/produk/index.php?view=edit&id=$id&status=gagal");
        }

        $upload = upload_foto_produk(isset($_FILES['foto']) ? $_FILES['foto'] : null);
        if ($upload['error'] != null) {
            $_SESSION['pesan_error'] = $upload['error'];
            redirect_ke("admin/produk/index.php?view=edit&id=$id&status=gagal");
        }

        $harga = (int) $harga_input;
        $fotoSimpan = $upload['path'] != null ? $upload['path'] : $produkLama['foto'];
        $nama_esc = mysqli_real_escape_string($db, $nama_produk);
        $jenis_sql = $jenis != '' ? "'" . mysqli_real_escape_string($db, $jenis) . "'" : 'NULL';
        $desc_sql = $deskripsi != '' ? "'" . mysqli_real_escape_string($db, $deskripsi) . "'" : 'NULL';
        $foto_sql = !empty($fotoSimpan) ? "'" . mysqli_real_escape_string($db, $fotoSimpan) . "'" : 'NULL';

        $query = "UPDATE produk
                  SET id_kategori = $id_kategori,
                      nama_produk = '$nama_esc',
                      jenis = $jenis_sql,
                      deskripsi = $desc_sql,
                      harga = $harga,
                      foto = $foto_sql,
                      unggulan = $unggulan
                  WHERE id_produk = $id";

        if (mysqli_query($db, $query)) {
            redirect_ke('admin/produk/index.php?status=sukses');
        }

        if (!empty($upload['path'])) {
            $file_baru = dirname(__DIR__, 2) . '/' . $upload['path'];
            if (is_file($file_baru)) {
                @unlink($file_baru);
            }
        }
        $_SESSION['pesan_error'] = 'Perubahan produk gagal disimpan.';
        redirect_ke("admin/produk/index.php?view=edit&id=$id&status=gagal");
    }
}

if ($proses == 'delete') {
    $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    if ($id <= 0) {
        redirect_ke('admin/produk/index.php?status=gagal');
    }

    $hapus = mysqli_query($db, "UPDATE produk SET aktif = 0, unggulan = 0 WHERE id_produk = $id AND aktif = 1");
    if ($hapus && mysqli_affected_rows($db) > 0) {
        redirect_ke('admin/produk/index.php?status=hapus');
    }
    redirect_ke('admin/produk/index.php?status=gagal');
}

redirect_ke('admin/produk/index.php');
