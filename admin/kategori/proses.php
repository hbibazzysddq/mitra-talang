<?php
// Proses CRUD kategori produk (panel Admin)
require_once __DIR__ . '/../../config/app.php';
cek_role('Admin');

$db = koneksi();
$proses = isset($_GET['proses']) ? $_GET['proses'] : '';

if ($proses == 'insert') {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $nama = isset($_POST['nama_kategori']) ? trim($_POST['nama_kategori']) : '';
        if ($nama == '' || strlen($nama) > 50) {
            redirect_ke('admin/kategori/index.php?status=gagal');
        }

        $nama_esc = mysqli_real_escape_string($db, $nama);
        $cek = mysqli_query($db, "SELECT id_kategori FROM kategori WHERE nama_kategori = '$nama_esc' LIMIT 1");
        if ($cek && mysqli_num_rows($cek) > 0) {
            redirect_ke('admin/kategori/index.php?status=duplikat');
        }

        if (mysqli_query($db, "INSERT INTO kategori (nama_kategori) VALUES ('$nama_esc')")) {
            redirect_ke('admin/kategori/index.php?status=sukses');
        }
        redirect_ke('admin/kategori/index.php?status=gagal');
    }
}

if ($proses == 'update') {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        $nama = isset($_POST['nama_kategori']) ? trim($_POST['nama_kategori']) : '';
        if ($id <= 0 || $nama == '' || strlen($nama) > 50) {
            redirect_ke('admin/kategori/index.php?status=gagal');
        }

        $nama_esc = mysqli_real_escape_string($db, $nama);
        $cek = mysqli_query($db, "SELECT id_kategori FROM kategori WHERE nama_kategori = '$nama_esc' AND id_kategori != $id LIMIT 1");
        if ($cek && mysqli_num_rows($cek) > 0) {
            redirect_ke('admin/kategori/index.php?status=duplikat');
        }

        if (mysqli_query($db, "UPDATE kategori SET nama_kategori = '$nama_esc' WHERE id_kategori = $id")) {
            redirect_ke('admin/kategori/index.php?status=sukses');
        }
        redirect_ke('admin/kategori/index.php?status=gagal');
    }
}

if ($proses == 'delete') {
    $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    if ($id <= 0) {
        redirect_ke('admin/kategori/index.php?status=gagal');
    }

    $cekDipakai = mysqli_query($db, "SELECT id_produk FROM produk WHERE id_kategori = $id LIMIT 1");
    if ($cekDipakai && mysqli_num_rows($cekDipakai) > 0) {
        redirect_ke('admin/kategori/index.php?status=dipakai');
    }

    if (mysqli_query($db, "DELETE FROM kategori WHERE id_kategori = $id")) {
        redirect_ke('admin/kategori/index.php?status=hapus');
    }
    redirect_ke('admin/kategori/index.php?status=gagal');
}

redirect_ke('admin/kategori/index.php');
