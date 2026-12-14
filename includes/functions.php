<?php
// Helper umum aplikasi Mitra Talang

// Amankan teks saat ditampilkan ke HTML (anti XSS)
function e($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

// Format angka ke Rupiah tanpa desimal
function rupiah($angka)
{
    return 'Rp ' . number_format((int) $angka, 0, ',', '.');
}

// Pindah halaman berdasarkan path relatif dari root aplikasi
function redirect_ke($path = '')
{
    header('Location: ' . BASE_URL . ltrim((string) $path, '/'));
    exit;
}

// Buat tautan WhatsApp resmi toko
function link_wa($pesan = '')
{
    $site = info_site();
    $nomor = isset($site['whatsapp_number']) ? $site['whatsapp_number'] : '';
    $url = 'https://api.whatsapp.com/send?phone=' . rawurlencode($nomor);
    if ($pesan != '') {
        $url .= '&text=' . rawurlencode($pesan);
    }
    return $url;
}

// Tampilkan nomor WA dengan format 0822-8723-9919
function wa_display($nomor)
{
    $bersih = preg_replace('/[^0-9]/', '', (string) $nomor);
    if (substr($bersih, 0, 2) == '62') {
        $bersih = '0' . substr($bersih, 2);
    }
    if ($bersih == '') {
        return '';
    }
    return implode('-', str_split($bersih, 4));
}

// URL foto produk, dengan gambar cadangan bila kosong
function produk_foto($foto, $kategori = '')
{
    $foto = trim((string) $foto);
    if ($foto != '') {
        if (strpos($foto, 'http://') === 0 || strpos($foto, 'https://') === 0) {
            return $foto;
        }
        return BASE_URL . ltrim($foto, '/');
    }
    $kategori = strtolower((string) $kategori);
    if (strpos($kategori, 'kopi') !== false) {
        return BASE_URL . 'assets/img/produk-kopi-robusta.png';
    }
    return BASE_URL . 'assets/img/produk-beras-ramos.png';
}

// Gambar ilustrasi kategori berdasarkan namanya
function kategori_gambar($nama)
{
    $nama = strtolower((string) $nama);
    if (strpos($nama, 'kopi') !== false) {
        return BASE_URL . 'assets/img/kategori-kopi.png';
    }
    if (strpos($nama, 'beras') !== false) {
        return BASE_URL . 'assets/img/kategori-beras.png';
    }
    return BASE_URL . 'assets/img/hero-mitra-talang.png';
}

// Label dan warna indikator stok produk
function stok_info($jumlah)
{
    $jumlah = (int) $jumlah;
    if ($jumlah <= 0) {
        return ['label' => 'Stok Habis', 'kelas' => 'text-danger', 'badge' => 'danger'];
    }
    if ($jumlah <= 10) {
        return ['label' => 'Stok menipis: ' . $jumlah, 'kelas' => 'text-warning', 'badge' => 'warning'];
    }
    return ['label' => 'Stok ' . $jumlah, 'kelas' => 'text-secondary', 'badge' => 'success'];
}

// Potong deskripsi panjang untuk kartu produk
function ringkas($teks, $panjang = 110)
{
    $teks = trim(strip_tags((string) $teks));
    if (strlen($teks) <= $panjang) {
        return $teks;
    }
    return rtrim(substr($teks, 0, $panjang - 3)) . '...';
}

// Format tanggal Indonesia, contoh: 12 Des 2026
function tanggal_indonesia($datetime)
{
    if (empty($datetime)) {
        return '-';
    }
    $bulan = [
        1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
        'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des',
    ];
    $waktu = strtotime((string) $datetime);
    if ($waktu === false) {
        return '-';
    }
    return date('j', $waktu) . ' ' . $bulan[(int) date('n', $waktu)] . ' ' . date('Y', $waktu);
}
