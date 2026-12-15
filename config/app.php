<?php
// Konfigurasi utama aplikasi Mitra Talang

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Sesuaikan jika nama folder di htdocs berbeda
define('BASE_URL', '/mitra-talang/');

require_once __DIR__ . '/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

$data_site = null;

// Ambil info toko dari tabel info_toko (fallback bila kosong)
function info_site()
{
    global $data_site;
    if ($data_site !== null) {
        return $data_site;
    }

    $db = koneksi();
    $infoToko = null;
    $query = mysqli_query($db, 'SELECT * FROM info_toko ORDER BY id_info ASC LIMIT 1');
    if ($query) {
        $infoToko = mysqli_fetch_assoc($query);
    }

    $alamatDefault = 'Tim, Sigando, Kec. Padang Panjang Timur, Kota Padang Panjang, Sumatera Barat 27122';
    $alamat = !empty($infoToko['alamat']) ? $infoToko['alamat'] : $alamatDefault;
    $namaToko = !empty($infoToko['nama_toko']) ? $infoToko['nama_toko'] : 'Mitra Talang';

    $whatsappRaw = isset($infoToko['no_whatsapp']) ? $infoToko['no_whatsapp'] : '6282287239919';
    $whatsapp = preg_replace('/[^0-9]/', '', (string) $whatsappRaw);
    if ($whatsapp == '') {
        $whatsapp = '6282287239919';
    }
    if (substr($whatsapp, 0, 1) == '0') {
        $whatsapp = '62' . substr($whatsapp, 1);
    }

    $mapsDirect = !empty($infoToko['link_maps'])
        ? $infoToko['link_maps']
        : 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($alamat);

    $data_site = [
        'brand_short' => 'MTL',
        'brand_name' => $namaToko,
        'tagline' => 'Beras pilihan, hasil penggilingan padi (heler), dan bubuk kopi giling segar langsung dari Mitra Talang.',
        'deskripsi' => !empty($infoToko['deskripsi'])
            ? $infoToko['deskripsi']
            : 'Mitra Talang adalah usaha jual beli beras, penggilingan padi (heler), dan bubuk kopi giling pilihan di Sigando, Padang Panjang Timur.',
        'email' => 'halo@mitratalang.id',
        'whatsapp_display' => wa_display($whatsapp),
        'whatsapp_number' => $whatsapp,
        'hours_days' => 'Setiap hari',
        'hours_time' => '09.00–17.00 WIB',
        'address' => $alamat,
        'maps_embed_url' => 'https://www.google.com/maps?q=' . rawurlencode($alamat) . '&output=embed',
        'maps_direct_url' => $mapsDirect,
        'nama_bank' => isset($infoToko['nama_bank']) ? $infoToko['nama_bank'] : '',
        'no_rekening' => isset($infoToko['no_rekening']) ? $infoToko['no_rekening'] : '',
        'atas_nama' => isset($infoToko['atas_nama']) ? $infoToko['atas_nama'] : '',
    ];

    return $data_site;
}

$site = info_site();
