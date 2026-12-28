<?php
// Halaman siap cetak Struk/Invoice Pesanan & Riwayat Belanja Pelanggan (US10501)
require_once __DIR__ . '/../../config/app.php';
cek_role('Admin');

$db = koneksi();
$site = info_site();
$jenis = isset($_GET['jenis']) ? $_GET['jenis'] : 'invoice';

$errorCetak = '';
$pesanan = null;
$items = [];
$totalInvoice = 0;
$bayarTerakhir = null;
$pengiriman = null;

$pelanggan = null;
$daftarPesanan = [];
$totalRiwayat = 0;

if ($jenis == 'riwayat') {
    $id_pelanggan = isset($_GET['id_pelanggan']) ? (int) $_GET['id_pelanggan'] : 0;
    $qPel = mysqli_query(
        $db,
        "SELECT id_user, nama_lengkap, email, no_hp, tgl_daftar
         FROM users
         WHERE id_user = $id_pelanggan AND role = 'Pelanggan'
         LIMIT 1"
    );
    $pelanggan = $qPel ? mysqli_fetch_assoc($qPel) : null;

    if (!$pelanggan) {
        $errorCetak = 'Data pelanggan tidak ditemukan.';
    } else {
        $qPes = mysqli_query(
            $db,
            "SELECT p.id_pesanan, p.tanggal_pesanan, p.status_pesanan,
                    COALESCE(SUM(dp.jumlah * dp.harga_satuan), 0) AS total_tagihan,
                    (SELECT pb.status_pembayaran
                     FROM pembayaran pb
                     WHERE pb.id_pesanan = p.id_pesanan
                     ORDER BY pb.id_pembayaran DESC
                     LIMIT 1) AS status_pembayaran
             FROM pesanan p
             LEFT JOIN detail_pesanan dp ON dp.id_pesanan = p.id_pesanan
             WHERE p.id_pelanggan = $id_pelanggan
             GROUP BY p.id_pesanan, p.tanggal_pesanan, p.status_pesanan
             ORDER BY p.id_pesanan DESC"
        );
        if ($qPes) {
            while ($rw = mysqli_fetch_assoc($qPes)) {
                $oid = (int) $rw['id_pesanan'];
                $ringkasanItem = [];
                $qSub = mysqli_query(
                    $db,
                    "SELECT dp.jumlah, pr.nama_produk
                     FROM detail_pesanan dp
                     JOIN produk pr ON pr.id_produk = dp.id_produk
                     WHERE dp.id_pesanan = $oid
                     ORDER BY dp.id_detail ASC"
                );
                if ($qSub) {
                    while ($sb = mysqli_fetch_assoc($qSub)) {
                        $ringkasanItem[] = $sb['nama_produk'] . ' (' . (int) $sb['jumlah'] . ')';
                    }
                }
                $rw['ringkasan_produk'] = count($ringkasanItem) > 0 ? implode(', ', $ringkasanItem) : '-';
                if ($rw['status_pesanan'] != 'Dibatalkan') {
                    $totalRiwayat += (int) $rw['total_tagihan'];
                }
                $daftarPesanan[] = $rw;
            }
        }
    }
    $judulHalaman = 'Cetak Riwayat Belanja - ' . $site['brand_name'];
    $linkKembali = $pelanggan
        ? BASE_URL . 'admin/pesanan/index.php?view=riwayat&id_pelanggan=' . (int) $pelanggan['id_user']
        : BASE_URL . 'admin/pesanan/index.php?view=riwayat';
} else {
    $jenis = 'invoice';
    $id_pesanan = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    $qPes = mysqli_query(
        $db,
        "SELECT p.id_pesanan, p.tanggal_pesanan, p.alamat_pengiriman, p.status_pesanan,
                u.nama_lengkap AS nama_pelanggan, u.email AS email_pelanggan, u.no_hp AS hp_pelanggan
         FROM pesanan p
         JOIN users u ON u.id_user = p.id_pelanggan
         WHERE p.id_pesanan = $id_pesanan
         LIMIT 1"
    );
    $pesanan = $qPes ? mysqli_fetch_assoc($qPes) : null;

    if (!$pesanan) {
        $errorCetak = 'Data pesanan tidak ditemukan.';
    } else {
        $qIt = mysqli_query(
            $db,
            "SELECT dp.jumlah, dp.harga_satuan, pr.nama_produk, pr.jenis
             FROM detail_pesanan dp
             JOIN produk pr ON pr.id_produk = dp.id_produk
             WHERE dp.id_pesanan = $id_pesanan
             ORDER BY dp.id_detail ASC"
        );
        if ($qIt) {
            while ($it = mysqli_fetch_assoc($qIt)) {
                $it['subtotal_item'] = (int) $it['harga_satuan'] * (int) $it['jumlah'];
                $totalInvoice += $it['subtotal_item'];
                $items[] = $it;
            }
        }

        $qBayar = mysqli_query(
            $db,
            "SELECT status_pembayaran, tanggal_verifikasi
             FROM pembayaran
             WHERE id_pesanan = $id_pesanan
             ORDER BY id_pembayaran DESC
             LIMIT 1"
        );
        $bayarTerakhir = $qBayar ? mysqli_fetch_assoc($qBayar) : null;

        $qKirim = mysqli_query(
            $db,
            "SELECT kurir, no_resi, tanggal_kirim, estimasi_hari
             FROM pengiriman
             WHERE id_pesanan = $id_pesanan
             LIMIT 1"
        );
        $pengiriman = $qKirim ? mysqli_fetch_assoc($qKirim) : null;
    }

    $judulHalaman = ($pesanan ? 'Invoice ' . kode_pesanan($pesanan['id_pesanan']) : 'Cetak Invoice') . ' - ' . $site['brand_name'];
    $linkKembali = $pesanan
        ? BASE_URL . 'admin/pesanan/index.php?view=detail&id=' . (int) $pesanan['id_pesanan']
        : BASE_URL . 'admin/pesanan/index.php';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judulHalaman) ?></title>
    <link rel="icon" type="image/png" href="<?= e($site['logo_icon']) ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset_url('assets/css/global.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset_url('assets/css/cetak.css')) ?>">
</head>
<body class="cetak-body">

<div class="toolbar-cetak no-print">
    <a href="<?= e($linkKembali) ?>" class="btn btn-outline-dark btn-sm text-uppercase fw-bold">Kembali</a>
    <?php if ($errorCetak == ''): ?>
        <button type="button" onclick="window.print()" class="btn btn-dark btn-sm text-uppercase fw-bold px-4">
            Cetak / Simpan PDF
        </button>
    <?php endif; ?>
</div>

<div class="kertas-cetak">
    <?php if ($errorCetak != ''): ?>
        <div class="alert alert-danger mb-0"><?= e($errorCetak) ?></div>
    <?php elseif ($jenis == 'invoice'): ?>
        <?php
        $kode = kode_pesanan($pesanan['id_pesanan']);
        $statusBayar = $bayarTerakhir ? $bayarTerakhir['status_pembayaran'] : 'Belum Unggah';
        ?>
        <header class="kop-cetak">
            <div class="kop-identitas">
                <img src="<?= e($site['logo_icon']) ?>" alt="Logo <?= e($site['brand_name']) ?>" class="kop-logo" width="52" height="52" style="width: 52px; height: 52px; object-fit: contain;">
                <div>
                    <div class="kop-brand"><?= e($site['brand_short']) ?> &mdash; <?= e($site['brand_name']) ?></div>
                    <p class="kop-alamat">
                        <?= e($site['address']) ?><br>
                        WhatsApp: <?= e($site['whatsapp_display']) ?> &bull; Email: <?= e($site['email']) ?>
                    </p>
                </div>
            </div>
            <div class="kop-judul">
                <h1>Struk / Invoice</h1>
                <p>Nomor: <strong><?= e($kode) ?></strong></p>
                <p>Tanggal: <?= e(tanggal_indonesia($pesanan['tanggal_pesanan'])) ?></p>
            </div>
        </header>

        <section class="info-grid-cetak">
            <div class="kotak-info-cetak">
                <div class="label-cetak">Data Pelanggan &amp; Tujuan</div>
                <div class="fw-bold"><?= e($pesanan['nama_pelanggan']) ?></div>
                <div><?= e($pesanan['email_pelanggan']) ?></div>
                <div>No. HP/WA: <?= e(!empty($pesanan['hp_pelanggan']) ? $pesanan['hp_pelanggan'] : '-') ?></div>
                <div class="mt-2"><?= nl2br(e($pesanan['alamat_pengiriman'])) ?></div>
            </div>
            <div class="kotak-info-cetak">
                <div class="label-cetak">Status Transaksi &amp; Pengiriman</div>
                <div>Status Pesanan: <strong><?= e($pesanan['status_pesanan']) ?></strong></div>
                <div>Status Pembayaran: <strong><?= e($statusBayar) ?></strong></div>
                <?php if ($bayarTerakhir && !empty($bayarTerakhir['tanggal_verifikasi'])): ?>
                    <div>Tgl. Verifikasi: <?= e(tanggal_indonesia($bayarTerakhir['tanggal_verifikasi'])) ?></div>
                <?php endif; ?>
                <?php if ($pengiriman): ?>
                    <div class="mt-2">Kurir: <strong><?= e($pengiriman['kurir']) ?></strong></div>
                    <div>No. Resi: <strong><?= e($pengiriman['no_resi']) ?></strong></div>
                    <div>Estimasi: <?= (int) $pengiriman['estimasi_hari'] ?> hari sejak <?= e(tanggal_indonesia($pengiriman['tanggal_kirim'])) ?></div>
                <?php else: ?>
                    <div class="mt-2">Pengiriman: Belum diinput</div>
                <?php endif; ?>
            </div>
        </section>

        <table class="tabel-cetak">
            <thead>
                <tr>
                    <th style="width: 44px;" class="text-center">No</th>
                    <th>Produk</th>
                    <th>Kemasan</th>
                    <th class="text-end" style="width: 130px;">Harga Satuan</th>
                    <th class="text-center" style="width: 64px;">Qty</th>
                    <th class="text-end" style="width: 140px;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($items as $it): ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td class="fw-semibold"><?= e($it['nama_produk']) ?></td>
                        <td><?= e(!empty($it['jenis']) ? $it['jenis'] : '-') ?></td>
                        <td class="text-end"><?= e(rupiah($it['harga_satuan'])) ?></td>
                        <td class="text-center"><?= (int) $it['jumlah'] ?></td>
                        <td class="text-end fw-semibold"><?= e(rupiah($it['subtotal_item'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="5" class="text-end">TOTAL TAGIHAN</td>
                    <td class="text-end fs-6"><?= e(rupiah($totalInvoice)) ?></td>
                </tr>
            </tfoot>
        </table>

        <section class="ringkasan-cetak">
            <?php if (!empty($site['nama_bank']) && !empty($site['no_rekening'])): ?>
                <div class="mb-1">
                    <strong>Transfer Bank Manual:</strong> <?= e($site['nama_bank']) ?> &mdash; <?= e($site['no_rekening']) ?> a.n. <?= e($site['atas_nama']) ?>.
                </div>
            <?php endif; ?>
            <div>
                Dokumen ini dicetak pada <?= e(tanggal_indonesia(date('Y-m-d'))) ?> <?= e(date('H.i')) ?> WIB. Untuk pertanyaan atau pengajuan retur fisik barang, hubungi WhatsApp resmi <?= e($site['whatsapp_display']) ?>.
            </div>
        </section>

        <section class="tanda-tangan-cetak">
            <div class="kolom-ttd">
                <div>Padang Panjang, <?= e(tanggal_indonesia(date('Y-m-d'))) ?></div>
                <div class="garis-ttd">Admin <?= e($site['brand_name']) ?></div>
            </div>
        </section>
    <?php else: ?>
        <header class="kop-cetak">
            <div class="kop-identitas">
                <img src="<?= e($site['logo_icon']) ?>" alt="Logo <?= e($site['brand_name']) ?>" class="kop-logo" width="52" height="52" style="width: 52px; height: 52px; object-fit: contain;">
                <div>
                    <div class="kop-brand"><?= e($site['brand_short']) ?> &mdash; <?= e($site['brand_name']) ?></div>
                    <p class="kop-alamat">
                        <?= e($site['address']) ?><br>
                        WhatsApp: <?= e($site['whatsapp_display']) ?> &bull; Email: <?= e($site['email']) ?>
                    </p>
                </div>
            </div>
            <div class="kop-judul">
                <h1>Riwayat Belanja</h1>
                <p>Dicetak: <?= e(tanggal_indonesia(date('Y-m-d'))) ?></p>
            </div>
        </header>

        <section class="info-grid-cetak">
            <div class="kotak-info-cetak">
                <div class="label-cetak">Identitas Pelanggan</div>
                <div class="fw-bold"><?= e($pelanggan['nama_lengkap']) ?></div>
                <div><?= e($pelanggan['email']) ?></div>
                <div>No. HP/WA: <?= e(!empty($pelanggan['no_hp']) ? $pelanggan['no_hp'] : '-') ?></div>
            </div>
            <div class="kotak-info-cetak">
                <div class="label-cetak">Ringkasan Arsip</div>
                <div>Jumlah Pesanan: <strong><?= count($daftarPesanan) ?></strong></div>
                <div>Total Nilai Belanja: <strong><?= e(rupiah($totalRiwayat)) ?></strong></div>
                <div class="small text-secondary">(Tidak termasuk pesanan dibatalkan)</div>
            </div>
        </section>

        <table class="tabel-cetak">
            <thead>
                <tr>
                    <th style="width: 40px;" class="text-center">No</th>
                    <th style="width: 100px;">Kode</th>
                    <th style="width: 110px;">Tanggal</th>
                    <th>Rincian Produk</th>
                    <th style="width: 120px;">Status Bayar</th>
                    <th style="width: 125px;">Status Pesanan</th>
                    <th class="text-end" style="width: 120px;">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($daftarPesanan) == 0): ?>
                    <tr>
                        <td colspan="7" class="text-center py-4">Pelanggan ini belum memiliki riwayat pesanan.</td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($daftarPesanan as $rw): ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td class="fw-semibold"><?= e(kode_pesanan($rw['id_pesanan'])) ?></td>
                            <td><?= e(tanggal_indonesia($rw['tanggal_pesanan'])) ?></td>
                            <td><?= e($rw['ringkasan_produk']) ?></td>
                            <td><?= e(!empty($rw['status_pembayaran']) ? $rw['status_pembayaran'] : 'Belum Unggah') ?></td>
                            <td><?= e($rw['status_pesanan']) ?></td>
                            <td class="text-end fw-semibold"><?= e(rupiah($rw['total_tagihan'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="6" class="text-end">TOTAL NILAI BELANJA (NON-BATAL)</td>
                    <td class="text-end"><?= e(rupiah($totalRiwayat)) ?></td>
                </tr>
            </tfoot>
        </table>

        <section class="ringkasan-cetak">
            Arsip riwayat belanja dicetak dari sistem <?= e($site['brand_name']) ?> pada <?= e(tanggal_indonesia(date('Y-m-d'))) ?> <?= e(date('H.i')) ?> WIB.
        </section>
    <?php endif; ?>
</div>

</body>
</html>
