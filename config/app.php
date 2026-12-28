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

    $alamatLama = 'Tim, Sigando, Kec. Padang Panjang Timur, Kota Padang Panjang, Sumatera Barat 27122';
    $alamatDefault = 'GCJM+4FG, Sigando, Kec. Padang Panjang Tim., Kota Padang Panjang, Sumatera Barat 27122';
    $koordinatDefault = '-0.46965355026693667,100.43357275694785';
    $mapsDirectDefault = 'https://www.google.com/maps/search/?api=1&query=' . $koordinatDefault;
    $mapsEmbedDefault = 'https://www.google.com/maps?q=' . $koordinatDefault . '&z=17&output=embed';

    $alamatDb = !empty($infoToko['alamat']) ? trim($infoToko['alamat']) : '';
    $pakaiDefaultLokasi = ($alamatDb == '' || $alamatDb === $alamatLama);
    $alamat = $pakaiDefaultLokasi ? $alamatDefault : $alamatDb;
    $namaToko = !empty($infoToko['nama_toko']) ? $infoToko['nama_toko'] : 'Mitra Talang';

    $whatsappRaw = isset($infoToko['no_whatsapp']) ? $infoToko['no_whatsapp'] : '6282287239919';
    $whatsapp = preg_replace('/[^0-9]/', '', (string) $whatsappRaw);
    if ($whatsapp == '') {
        $whatsapp = '6282287239919';
    }
    if (substr($whatsapp, 0, 1) == '0') {
        $whatsapp = '62' . substr($whatsapp, 1);
    }

    $linkMapsDb = !empty($infoToko['link_maps']) ? trim($infoToko['link_maps']) : '';
    $mapsLama = ($linkMapsDb != '' && strpos($linkMapsDb, 'Tim%2C%20Sigando') !== false);
    if ($linkMapsDb != '' && !$mapsLama) {
        $mapsDirect = $linkMapsDb;
    } else {
        $mapsDirect = $pakaiDefaultLokasi
            ? $mapsDirectDefault
            : 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($alamat);
    }

    $mapsEmbed = ($pakaiDefaultLokasi || $alamat === $alamatDefault)
        ? $mapsEmbedDefault
        : 'https://www.google.com/maps?q=' . rawurlencode($alamat) . '&output=embed';

    $data_site = [
        'brand_short' => 'MTL',
        'brand_name' => $namaToko,
        'logo' => asset_url('assets/img/logo-mitra-talang.png'),
        'logo_icon' => asset_url('assets/img/logo-mitra-talang-icon.png'),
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
        'coordinates' => $koordinatDefault,
        'maps_embed_url' => $mapsEmbed,
        'maps_direct_url' => $mapsDirect,
        'nama_bank' => isset($infoToko['nama_bank']) ? $infoToko['nama_bank'] : '',
        'no_rekening' => isset($infoToko['no_rekening']) ? $infoToko['no_rekening'] : '',
        'atas_nama' => isset($infoToko['atas_nama']) ? $infoToko['atas_nama'] : '',
    ];

    return $data_site;
}

$site = info_site();
