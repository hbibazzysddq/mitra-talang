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

// URL aset statis dengan versi filemtime agar browser tidak memakai cache CSS/JS lama
function asset_url($path)
{
    $bersih = ltrim((string) $path, '/');
    $lokasi = __DIR__ . '/../' . $bersih;
    $versi = is_file($lokasi) ? '?v=' . filemtime($lokasi) : '';
    return BASE_URL . $bersih . $versi;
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

// Format kode pesanan dari id_pesanan, contoh: MTL-0001
function kode_pesanan($id_pesanan)
{
    return 'MTL-' . str_pad((int) $id_pesanan, 4, '0', STR_PAD_LEFT);
}

// Hitung total kuantitas item pada keranjang session
function jumlah_item_keranjang()
{
    if (!isset($_SESSION['keranjang']) || !is_array($_SESSION['keranjang'])) {
        return 0;
    }

    $total = 0;
    foreach ($_SESSION['keranjang'] as $qty) {
        $qty = (int) $qty;
        if ($qty > 0) {
            $total += $qty;
        }
    }
    return $total;
}

// Ambil rincian item keranjang beserta pengecekan stok real-time dari database
function ambil_keranjang_detail($db)
{
    $hasil = [
        'items' => [],
        'total_qty' => 0,
        'total_harga' => 0,
        'ada_masalah' => false,
    ];

    if (!isset($_SESSION['keranjang']) || !is_array($_SESSION['keranjang']) || count($_SESSION['keranjang']) == 0) {
        return $hasil;
    }

    $ids = [];
    foreach ($_SESSION['keranjang'] as $id_produk => $qty) {
        $id_produk = (int) $id_produk;
        $qty = (int) $qty;
        if ($id_produk > 0 && $qty > 0) {
            $ids[] = $id_produk;
        }
    }

    if (count($ids) == 0) {
        return $hasil;
    }

    $idList = implode(',', $ids);
    $query = mysqli_query(
        $db,
        "SELECT p.id_produk, p.nama_produk, p.jenis, p.harga, p.foto, p.aktif,
                k.nama_kategori, COALESCE(s.jumlah, 0) AS jumlah_stok
         FROM produk p
         JOIN kategori k ON k.id_kategori = p.id_kategori
         LEFT JOIN stok s ON s.id_produk = p.id_produk
         WHERE p.id_produk IN ($idList)"
    );

    $petaProduk = [];
    if ($query) {
        while ($row = mysqli_fetch_assoc($query)) {
            $petaProduk[(int) $row['id_produk']] = $row;
        }
    }

    foreach ($_SESSION['keranjang'] as $id_produk => $qty) {
        $id_produk = (int) $id_produk;
        $qty = (int) $qty;
        if ($id_produk <= 0 || $qty <= 0) {
            continue;
        }

        if (!isset($petaProduk[$id_produk])) {
            $hasil['items'][] = [
                'id_produk' => $id_produk,
                'nama_produk' => 'Produk #' . $id_produk,
                'nama_kategori' => '-',
                'jenis' => '-',
                'harga' => 0,
                'foto' => '',
                'stok' => 0,
                'qty' => $qty,
                'subtotal' => 0,
                'tersedia' => false,
                'melebihi_stok' => false,
                'pesan_masalah' => 'Produk sudah tidak tersedia.',
            ];
            $hasil['total_qty'] += $qty;
            $hasil['ada_masalah'] = true;
            continue;
        }

        $row = $petaProduk[$id_produk];
        $stok = (int) $row['jumlah_stok'];
        $harga = (int) $row['harga'];
        $aktif = (int) $row['aktif'] === 1;
        $subtotal = $harga * $qty;

        $tersedia = true;
        $melebihiStok = false;
        $pesanMasalah = '';

        if (!$aktif) {
            $tersedia = false;
            $pesanMasalah = 'Produk sudah tidak tersedia.';
            $hasil['ada_masalah'] = true;
        } elseif ($qty > $stok) {
            $melebihiStok = true;
            $pesanMasalah = $stok <= 0
                ? 'Stok produk sedang habis.'
                : 'Jumlah melebihi stok tersedia (' . $stok . ').';
            $hasil['ada_masalah'] = true;
        }

        $hasil['items'][] = [
            'id_produk' => $id_produk,
            'nama_produk' => $row['nama_produk'],
            'nama_kategori' => $row['nama_kategori'],
            'jenis' => !empty($row['jenis']) ? $row['jenis'] : '-',
            'harga' => $harga,
            'foto' => $row['foto'],
            'stok' => $stok,
            'qty' => $qty,
            'subtotal' => $subtotal,
            'tersedia' => $tersedia,
            'melebihi_stok' => $melebihiStok,
            'pesan_masalah' => $pesanMasalah,
        ];
        $hasil['total_qty'] += $qty;
        $hasil['total_harga'] += $subtotal;
    }

    return $hasil;
}

// Kelas badge Bootstrap untuk status pesanan
function badge_status_pesanan($status)
{
    if ($status == 'Menunggu Pembayaran') {
        return 'warning';
    }
    if ($status == 'Diproses') {
        return 'info';
    }
    if ($status == 'Dikirim') {
        return 'primary';
    }
    if ($status == 'Selesai') {
        return 'success';
    }
    if ($status == 'Dibatalkan') {
        return 'danger';
    }
    return 'secondary';
}

// Kelas badge Bootstrap untuk status pembayaran
function badge_status_pembayaran($status)
{
    if ($status == 'Menunggu Verifikasi') {
        return 'warning';
    }
    if ($status == 'Valid') {
        return 'success';
    }
    if ($status == 'Ditolak') {
        return 'danger';
    }
    return 'secondary';
}

// Petakan warna badge Bootstrap ke kelas .badge-soft-* di assets/css/panel.css
function badge_soft_panel($badge)
{
    if (in_array($badge, ['success', 'warning', 'danger', 'info'])) {
        return $badge;
    }
    if ($badge == 'primary') {
        return 'info';
    }
    return 'muted';
}

// Selesaikan otomatis pesanan 'Dikirim' tanpa komplain yang sudah melewati tanggal_kirim + estimasi_hari (US20302)
function cek_auto_selesai_pesanan($db)
{
    mysqli_query(
        $db,
        "UPDATE pesanan p
         JOIN pengiriman pg ON pg.id_pesanan = p.id_pesanan
         LEFT JOIN komplain k ON k.id_pesanan = p.id_pesanan
         SET p.status_pesanan = 'Selesai',
             pg.tanggal_diterima = COALESCE(pg.tanggal_diterima, DATE_ADD(pg.tanggal_kirim, INTERVAL pg.estimasi_hari DAY))
         WHERE p.status_pesanan = 'Dikirim'
           AND k.id_komplain IS NULL
           AND NOW() >= DATE_ADD(pg.tanggal_kirim, INTERVAL pg.estimasi_hari DAY)"
    );
}

// Format perkiraan tanggal tiba dari tanggal_kirim + estimasi_hari (2–7 hari)
function estimasi_tiba_teks($tanggal_kirim, $estimasi_hari)
{
    if (empty($tanggal_kirim) || (int) $estimasi_hari <= 0) {
        return '-';
    }
    $hari = (int) $estimasi_hari;
    $waktu = strtotime((string) $tanggal_kirim . ' +' . $hari . ' days');
    if ($waktu === false) {
        return '-';
    }
    return tanggal_indonesia(date('Y-m-d', $waktu)) . ' (' . $hari . ' hari)';
}
