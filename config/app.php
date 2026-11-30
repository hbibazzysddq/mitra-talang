<?php
// konfigurasi toko Mitra Talang
$alamat = 'Tim, Sigando, Kec. Padang Panjang Timur, Kota Padang Panjang, Sumatera Barat 27122';
$site = [
    'brand_short' => 'MTL',
    'brand_name' => 'Mitra Talang',
    'tagline' => 'Beras pilihan, hasil penggilingan padi (heler), dan bubuk kopi giling segar langsung dari Mitra Talang.',
    'email' => 'halo@mitratalang.id',
    'whatsapp_display' => '0812-3456-7890',
    'whatsapp_number' => '6281234567890',
    'hours_days' => 'Setiap hari',
    'hours_time' => '09.00–17.00 WIB',
    'address' => $alamat,
    'maps_embed_url' => 'https://www.google.com/maps?q=' . rawurlencode($alamat) . '&output=embed',
    'maps_direct_url' => 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($alamat),
];

// fungsi bantu biar aman dari XSS saat tampilkan teks
function e($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

// format angka ke rupiah
function rupiah($angka)
{
    return 'Rp ' . number_format((int) $angka, 0, ',', '.');
}

// bikin link whatsapp
function link_wa($pesan = '')
{
    global $site;
    $url = 'https://wa.me/' . $site['whatsapp_number'];
    if ($pesan != '') {
        $url .= '?text=' . rawurlencode($pesan);
    }
    return $url;
}

// data kategori sementara sebelum pakai database MySQL
$categories = [
    'beras' => [
        'slug' => 'beras',
        'name' => 'Beras',
        'description' => 'Pilih beras Solok, Sokan, atau Kuriak dari penggilingan Mitra Talang.',
        'image' => 'assets/img/kategori-beras.png',
        'tampil_home' => true,
    ],
    'kopi' => [
        'slug' => 'kopi',
        'name' => 'Bubuk Kopi',
        'description' => 'Bubuk kopi dari biji sangrai yang digiling di Mitra Talang.',
        'image' => 'assets/img/kategori-kopi.png',
        'tampil_home' => true,
    ],
];

// data produk sementara sebelum disambungkan ke MySQL PDO
$products = [
    [
        'id' => 7,
        'name' => 'Beras Solok',
        'category' => 'beras',
        'category_label' => 'Beras',
        'price' => 75000,
        'unit' => '5 kg',
        'stock' => 42,
        'unggulan' => true,
        'terlaris' => true,
        'image' => 'assets/img/produk-beras-ramos.png',
        'short_desc' => 'Beras Solok hasil gilingan Mitra Talang dalam kemasan 5 kg.',
        'description' => 'Beras Solok tersedia dalam kemasan 5 kg untuk kebutuhan dapur sehari-hari.',
    ],
    [
        'id' => 8,
        'name' => 'Bubuk Kopi',
        'category' => 'kopi',
        'category_label' => 'Bubuk Kopi',
        'price' => 45000,
        'unit' => '250 gr',
        'stock' => 28,
        'unggulan' => true,
        'terlaris' => true,
        'image' => 'assets/img/produk-kopi-robusta.png',
        'short_desc' => 'Bubuk kopi sangrai siap seduh dalam kemasan 250 gram.',
        'description' => 'Biji kopi disangrai dan digiling di Mitra Talang, lalu dikemas dalam ukuran 250 gram. Bisa diseduh sebagai kopi tubruk atau kopi saring.',
    ],
    [
        'id' => 9,
        'name' => 'Beras Sokan',
        'category' => 'beras',
        'category_label' => 'Beras',
        'price' => 88000,
        'unit' => '5 kg',
        'stock' => 19,
        'unggulan' => false,
        'terlaris' => true,
        'image' => 'assets/img/kategori-beras.png',
        'short_desc' => 'Beras Sokan tersedia dalam kemasan 5 kg.',
        'description' => 'Beras Sokan digiling di Mitra Talang dan dikemas dalam ukuran 5 kg untuk kebutuhan rumah tangga.',
    ],
    [
        'id' => 10,
        'name' => 'Beras Kuriak',
        'category' => 'beras',
        'category_label' => 'Beras',
        'price' => 335000,
        'unit' => '25 kg',
        'stock' => 14,
        'unggulan' => false,
        'terlaris' => false,
        'image' => 'assets/img/produk-beras-ramos.png',
        'short_desc' => 'Beras Kuriak tersedia dalam karung 25 kg.',
        'description' => 'Beras Kuriak dari penggilingan Mitra Talang tersedia dalam karung 25 kg untuk stok dapur, warung, atau katering.',
    ],
];