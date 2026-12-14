<?php
// Koneksi database MySQL Mitra Talang
$host = 'localhost';
$user = 'root';
$pass = '';
$nama_db = 'db_mitra_talang';

$koneksi_db = mysqli_connect($host, $user, $pass, $nama_db);
if (!$koneksi_db) {
    die('Koneksi database gagal: ' . mysqli_connect_error());
}
mysqli_set_charset($koneksi_db, 'utf8mb4');

/**
 * Mengembalikan koneksi database aktif.
 *
 * @return mysqli
 */
function koneksi()
{
    global $koneksi_db;
    return $koneksi_db;
}
