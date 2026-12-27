<?php
// Halaman daftar, detail, update status & riwayat belanja pesanan Admin (US10401, US10501)
require_once __DIR__ . '/../../config/app.php';
cek_role('Admin');

$db = koneksi();
cek_auto_selesai_pesanan($db);
$view = isset($_GET['view']) ? $_GET['view'] : 'list';

$panel_title = 'Kelola Pesanan';
$panel_subtitle = 'Pantau seluruh pesanan pelanggan, perbarui status, dan cetak struk/invoice.';
$panel_active = 'pesanan';
$panel_actions = '<a href="' . e(BASE_URL) . 'admin/pesanan/index.php?view=riwayat" class="btn btn-outline-dark btn-sm text-uppercase fw-bold">Riwayat per Pelanggan</a>';

// Siapkan & validasi data detail sebelum header HTML agar redirect aman
$detailPesanan = null;
$detailItems = [];
$detailTotal = 0;
$bayarTerakhir = null;
$dataPengiriman = null;
$modulPengirimanAda = is_file(__DIR__ . '/../pengiriman/index.php');

if ($view == 'detail') {
    $id_pesanan = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    if ($id_pesanan <= 0) {
        $_SESSION['pesan_error'] = 'Data pesanan tidak valid.';
        redirect_ke('admin/pesanan/index.php');
    }

    $qPesanan = mysqli_query(
        $db,
        "SELECT p.id_pesanan, p.id_pelanggan, p.id_admin, p.tanggal_pesanan,
                p.alamat_pengiriman, p.status_pesanan, p.tanggal_update,
                u.nama_lengkap AS nama_pelanggan, u.email AS email_pelanggan, u.no_hp AS hp_pelanggan,
                a.nama_lengkap AS nama_admin
         FROM pesanan p
         JOIN users u ON u.id_user = p.id_pelanggan
         LEFT JOIN users a ON a.id_user = p.id_admin
         WHERE p.id_pesanan = $id_pesanan
         LIMIT 1"
    );
    $detailPesanan = $qPesanan ? mysqli_fetch_assoc($qPesanan) : null;

    if (!$detailPesanan) {
        $_SESSION['pesan_error'] = 'Data pesanan tidak ditemukan.';
        redirect_ke('admin/pesanan/index.php');
    }

    $qItems = mysqli_query(
        $db,
        "SELECT dp.jumlah, dp.harga_satuan, pr.nama_produk, pr.jenis
         FROM detail_pesanan dp
         JOIN produk pr ON pr.id_produk = dp.id_produk
         WHERE dp.id_pesanan = $id_pesanan
         ORDER BY dp.id_detail ASC"
    );
    if ($qItems) {
        while ($it = mysqli_fetch_assoc($qItems)) {
            $it['subtotal_item'] = (int) $it['harga_satuan'] * (int) $it['jumlah'];
            $detailTotal += $it['subtotal_item'];
            $detailItems[] = $it;
        }
    }

    $qBayar = mysqli_query(
        $db,
        "SELECT id_pembayaran, status_pembayaran, tanggal_upload, tanggal_verifikasi
         FROM pembayaran
         WHERE id_pesanan = $id_pesanan
         ORDER BY id_pembayaran DESC
         LIMIT 1"
    );
    $bayarTerakhir = $qBayar ? mysqli_fetch_assoc($qBayar) : null;

    $qKirim = mysqli_query(
        $db,
        "SELECT id_pengiriman, kurir, no_resi, tanggal_kirim, estimasi_hari, tanggal_diterima
         FROM pengiriman
         WHERE id_pesanan = $id_pesanan
         LIMIT 1"
    );
    $dataPengiriman = $qKirim ? mysqli_fetch_assoc($qKirim) : null;

    $kode = kode_pesanan($detailPesanan['id_pesanan']);
    $panel_title = 'Detail Pesanan ' . $kode;
    $panel_subtitle = 'Rincian transaksi, pembaruan status, dan cetak struk/invoice.';
    $panel_actions = '<a href="' . e(BASE_URL) . 'admin/pesanan/cetak.php?jenis=invoice&id=' . (int) $detailPesanan['id_pesanan'] . '" target="_blank" rel="noopener" class="btn btn-dark btn-sm text-uppercase fw-bold">Cetak Invoice</a>'
        . '<a href="' . e(BASE_URL) . 'admin/pesanan/index.php" class="btn btn-outline-dark btn-sm text-uppercase fw-bold">Kembali ke Daftar</a>';
} elseif ($view == 'riwayat') {
    $panel_title = 'Riwayat Belanja Pelanggan';
    $panel_subtitle = 'Pilih pelanggan untuk melihat dan mencetak arsip riwayat transaksinya.';
    $panel_actions = '<a href="' . e(BASE_URL) . 'admin/pesanan/index.php" class="btn btn-outline-dark btn-sm text-uppercase fw-bold">Kembali ke Pesanan</a>';
}

require_once __DIR__ . '/../../includes/header_panel.php';

switch ($view) {
    case 'detail':
        $kode = kode_pesanan($detailPesanan['id_pesanan']);
        $softPesanan = badge_soft_panel(badge_status_pesanan($detailPesanan['status_pesanan']));
        $statusBayar = $bayarTerakhir ? $bayarTerakhir['status_pembayaran'] : 'Belum Unggah';
        $softBayar = badge_soft_panel(badge_status_pembayaran($statusBayar));
        $daftarStatus = ['Menunggu Pembayaran', 'Diproses', 'Dikirim', 'Selesai', 'Dibatalkan'];
        ?>

        <div class="row g-4 align-items-start">
            <div class="col-lg-7">
                <div class="panel-card mb-4">
                    <div class="panel-card-header">
                        <h2 class="h5 fw-bold mb-0">Informasi Pesanan</h2>
                        <div class="d-flex flex-wrap gap-2">
                            <span class="badge-soft badge-soft-<?= e($softBayar) ?>">Bayar: <?= e($statusBayar) ?></span>
                            <span class="badge-soft badge-soft-<?= e($softPesanan) ?>">Pesanan: <?= e($detailPesanan['status_pesanan']) ?></span>
                        </div>
                    </div>
                    <div class="panel-card-body">
                        <dl class="row small mb-0">
                            <dt class="col-sm-4 text-secondary fw-semibold">Kode Pesanan</dt>
                            <dd class="col-sm-8 fw-bold"><?= e($kode) ?></dd>

                            <dt class="col-sm-4 text-secondary fw-semibold">Pelanggan</dt>
                            <dd class="col-sm-8">
                                <div class="fw-semibold"><?= e($detailPesanan['nama_pelanggan']) ?></div>
                                <div class="text-secondary">
                                    <?= e($detailPesanan['email_pelanggan']) ?>
                                    <?= !empty($detailPesanan['hp_pelanggan']) ? ' &bull; ' . e($detailPesanan['hp_pelanggan']) : '' ?>
                                </div>
                            </dd>

                            <dt class="col-sm-4 text-secondary fw-semibold">Tanggal Pesanan</dt>
                            <dd class="col-sm-8"><?= e(tanggal_indonesia($detailPesanan['tanggal_pesanan'])) ?> <?= e(date('H.i', strtotime($detailPesanan['tanggal_pesanan']))) ?> WIB</dd>

                            <dt class="col-sm-4 text-secondary fw-semibold">Terakhir Diperbarui</dt>
                            <dd class="col-sm-8">
                                <?= e(tanggal_indonesia($detailPesanan['tanggal_update'])) ?> <?= e(date('H.i', strtotime($detailPesanan['tanggal_update']))) ?> WIB
                                <?= !empty($detailPesanan['nama_admin']) ? ' &bull; Admin: ' . e($detailPesanan['nama_admin']) : '' ?>
                            </dd>

                            <dt class="col-sm-4 text-secondary fw-semibold">Alamat Pengiriman</dt>
                            <dd class="col-sm-8 mb-0"><?= nl2br(e($detailPesanan['alamat_pengiriman'])) ?></dd>
                        </dl>
                    </div>
                </div>

                <div class="panel-card mb-4">
                    <div class="panel-card-header">
                        <h2 class="h5 fw-bold mb-0">Rincian Item Pesanan</h2>
                    </div>
                    <div class="table-responsive">
                        <table class="tabel-panel">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th class="text-end">Harga Satuan</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($detailItems as $item): ?>
                                    <tr>
                                        <td data-label="Produk">
                                            <div class="fw-semibold"><?= e($item['nama_produk']) ?></div>
                                            <div class="small text-secondary"><?= e(!empty($item['jenis']) ? $item['jenis'] : '-') ?></div>
                                        </td>
                                        <td data-label="Harga Satuan" class="text-end"><?= e(rupiah($item['harga_satuan'])) ?></td>
                                        <td data-label="Qty" class="text-center fw-semibold"><?= (int) $item['jumlah'] ?></td>
                                        <td data-label="Subtotal" class="text-end fw-semibold"><?= e(rupiah($item['subtotal_item'])) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end fw-bold">Total Tagihan</td>
                                    <td class="text-end fw-bold fs-6"><?= e(rupiah($detailTotal)) ?></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <div class="panel-card">
                    <div class="panel-card-header">
                        <h2 class="h5 fw-bold mb-0">Informasi Pengiriman</h2>
                        <?php if ($modulPengirimanAda): ?>
                            <a href="<?= e(BASE_URL) ?>admin/pengiriman/index.php?id=<?= (int) $detailPesanan['id_pesanan'] ?>" class="small fw-semibold text-decoration-none">Kelola Pengiriman</a>
                        <?php endif; ?>
                    </div>
                    <div class="panel-card-body">
                        <?php if ($dataPengiriman): ?>
                            <dl class="row small mb-0">
                                <dt class="col-sm-4 text-secondary fw-semibold">Kurir</dt>
                                <dd class="col-sm-8 fw-semibold"><?= e($dataPengiriman['kurir']) ?></dd>

                                <dt class="col-sm-4 text-secondary fw-semibold">Nomor Resi</dt>
                                <dd class="col-sm-8 fw-semibold"><?= e($dataPengiriman['no_resi']) ?></dd>

                                <dt class="col-sm-4 text-secondary fw-semibold">Tanggal Kirim</dt>
                                <dd class="col-sm-8"><?= e(tanggal_indonesia($dataPengiriman['tanggal_kirim'])) ?></dd>

                                <dt class="col-sm-4 text-secondary fw-semibold">Estimasi Tiba</dt>
                                <dd class="col-sm-8"><?= (int) $dataPengiriman['estimasi_hari'] ?> hari</dd>

                                <dt class="col-sm-4 text-secondary fw-semibold">Tanggal Diterima</dt>
                                <dd class="col-sm-8 mb-0"><?= !empty($dataPengiriman['tanggal_diterima']) ? e(tanggal_indonesia($dataPengiriman['tanggal_diterima'])) : 'Belum dikonfirmasi' ?></dd>
                            </dl>
                        <?php else: ?>
                            <p class="small text-secondary mb-0">Data kurir dan nomor resi belum diinput untuk pesanan ini.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="panel-card mb-4">
                    <div class="panel-card-header">
                        <h2 class="h5 fw-bold mb-0">Perbarui Status Pesanan</h2>
                    </div>
                    <div class="panel-card-body">
                        <form method="post" action="proses.php?proses=update_status" class="panel-form">
                            <input type="hidden" name="id_pesanan" value="<?= (int) $detailPesanan['id_pesanan'] ?>">
                            <input type="hidden" name="kembali" value="detail">

                            <div class="mb-3">
                                <label for="status_pesanan" class="form-label">Status Pesanan</label>
                                <select class="form-select" id="status_pesanan" name="status_pesanan" required>
                                    <?php foreach ($daftarStatus as $st): ?>
                                        <option value="<?= e($st) ?>" <?= $detailPesanan['status_pesanan'] == $st ? 'selected' : '' ?>>
                                            <?= e($st) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="form-text">Perubahan status langsung tersimpan dan terlihat oleh pelanggan.</div>
                            </div>

                            <button type="submit" class="btn btn-dark w-100 text-uppercase fw-bold">Simpan Status</button>
                        </form>
                    </div>
                </div>

                <div class="panel-card">
                    <div class="panel-card-header">
                        <h2 class="h5 fw-bold mb-0">Dokumen &amp; Pintasan</h2>
                    </div>
                    <div class="panel-card-body d-flex flex-column gap-2">
                        <a
                            href="<?= e(BASE_URL) ?>admin/pesanan/cetak.php?jenis=invoice&id=<?= (int) $detailPesanan['id_pesanan'] ?>"
                            target="_blank"
                            rel="noopener"
                            class="btn btn-dark text-uppercase fw-bold"
                        >
                            Cetak Struk / Invoice
                        </a>
                        <a
                            href="<?= e(BASE_URL) ?>admin/pesanan/index.php?view=riwayat&id_pelanggan=<?= (int) $detailPesanan['id_pelanggan'] ?>"
                            class="btn btn-outline-dark text-uppercase fw-bold"
                        >
                            Riwayat Belanja Pelanggan
                        </a>
                        <?php if ($bayarTerakhir): ?>
                            <a
                                href="<?= e(BASE_URL) ?>admin/pembayaran/index.php?view=detail&id=<?= (int) $bayarTerakhir['id_pembayaran'] ?>"
                                class="btn btn-outline-dark text-start"
                            >
                                Lihat Bukti Pembayaran (<?= e($statusBayar) ?>)
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php
        break;

    case 'riwayat':
        $id_pelanggan = isset($_GET['id_pelanggan']) ? (int) $_GET['id_pelanggan'] : 0;

        $qPelangganList = mysqli_query(
            $db,
            "SELECT u.id_user, u.nama_lengkap, u.email, u.no_hp, COUNT(p.id_pesanan) AS total_pesanan
             FROM users u
             LEFT JOIN pesanan p ON p.id_pelanggan = u.id_user
             WHERE u.role = 'Pelanggan'
             GROUP BY u.id_user, u.nama_lengkap, u.email, u.no_hp
             ORDER BY u.nama_lengkap ASC"
        );

        $pelangganTerpilih = null;
        $riwayatPesanan = [];
        $totalBelanjaAktif = 0;

        if ($id_pelanggan > 0) {
            $qPel = mysqli_query(
                $db,
                "SELECT id_user, nama_lengkap, email, no_hp, tgl_daftar
                 FROM users
                 WHERE id_user = $id_pelanggan AND role = 'Pelanggan'
                 LIMIT 1"
            );
            $pelangganTerpilih = $qPel ? mysqli_fetch_assoc($qPel) : null;

            if ($pelangganTerpilih) {
                $qRiwayat = mysqli_query(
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
                if ($qRiwayat) {
                    while ($rw = mysqli_fetch_assoc($qRiwayat)) {
                        if ($rw['status_pesanan'] != 'Dibatalkan') {
                            $totalBelanjaAktif += (int) $rw['total_tagihan'];
                        }
                        $riwayatPesanan[] = $rw;
                    }
                }
            }
        }
        ?>

        <div class="panel-card mb-4">
            <div class="panel-card-header">
                <h2 class="h5 fw-bold mb-0">Pilih Pelanggan</h2>
            </div>
            <div class="panel-card-body">
                <form method="get" action="index.php" class="row g-2 align-items-end panel-form">
                    <input type="hidden" name="view" value="riwayat">
                    <div class="col-md-8">
                        <label for="id_pelanggan" class="form-label">Nama Pelanggan</label>
                        <select class="form-select" id="id_pelanggan" name="id_pelanggan" required>
                            <option value="">-- Pilih pelanggan --</option>
                            <?php if ($qPelangganList): ?>
                                <?php while ($pl = mysqli_fetch_assoc($qPelangganList)): ?>
                                    <option value="<?= (int) $pl['id_user'] ?>" <?= $id_pelanggan == (int) $pl['id_user'] ? 'selected' : '' ?>>
                                        <?= e($pl['nama_lengkap']) ?> (<?= e($pl['email']) ?>) &mdash; <?= (int) $pl['total_pesanan'] ?> pesanan
                                    </option>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-dark w-100 text-uppercase fw-bold" style="min-height: 44px;">
                            Tampilkan Riwayat
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <?php if ($id_pelanggan > 0 && !$pelangganTerpilih): ?>
            <div class="alert alert-danger">Data pelanggan tidak ditemukan.</div>
        <?php elseif ($pelangganTerpilih): ?>
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="stat-card">
                        <p class="stat-label">Pelanggan</p>
                        <div class="h5 fw-bold mb-1"><?= e($pelangganTerpilih['nama_lengkap']) ?></div>
                        <p class="stat-note mb-0"><?= e($pelangganTerpilih['email']) ?></p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <p class="stat-label">Total Pesanan</p>
                        <div class="stat-value"><?= count($riwayatPesanan) ?></div>
                        <p class="stat-note mb-0">Seluruh status pesanan</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <p class="stat-label">Total Nilai Belanja</p>
                        <div class="stat-value" style="font-size: 24px;"><?= e(rupiah($totalBelanjaAktif)) ?></div>
                        <p class="stat-note mb-0">Tidak termasuk pesanan dibatalkan</p>
                    </div>
                </div>
            </div>

            <div class="panel-card">
                <div class="panel-card-header">
                    <h2 class="h5 fw-bold mb-0">Daftar Riwayat Transaksi</h2>
                    <a
                        href="<?= e(BASE_URL) ?>admin/pesanan/cetak.php?jenis=riwayat&id_pelanggan=<?= (int) $pelangganTerpilih['id_user'] ?>"
                        target="_blank"
                        rel="noopener"
                        class="btn btn-dark btn-sm text-uppercase fw-bold"
                    >
                        Cetak Riwayat Belanja
                    </a>
                </div>

                <?php if (count($riwayatPesanan) == 0): ?>
                    <div class="panel-empty">
                        <p class="mb-0">Pelanggan ini belum memiliki riwayat pesanan.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="tabel-panel">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Tanggal</th>
                                    <th class="text-end">Total Tagihan</th>
                                    <th>Status Bayar</th>
                                    <th>Status Pesanan</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($riwayatPesanan as $rw): ?>
                                    <?php
                                    $stBayar = !empty($rw['status_pembayaran']) ? $rw['status_pembayaran'] : 'Belum Unggah';
                                    $softB = badge_soft_panel(badge_status_pembayaran($stBayar));
                                    $softP = badge_soft_panel(badge_status_pesanan($rw['status_pesanan']));
                                    ?>
                                    <tr>
                                        <td data-label="Kode" class="fw-bold"><?= e(kode_pesanan($rw['id_pesanan'])) ?></td>
                                        <td data-label="Tanggal"><?= e(tanggal_indonesia($rw['tanggal_pesanan'])) ?></td>
                                        <td data-label="Total Tagihan" class="text-end fw-semibold"><?= e(rupiah($rw['total_tagihan'])) ?></td>
                                        <td data-label="Status Bayar">
                                            <span class="badge-soft badge-soft-<?= e($softB) ?>"><?= e($stBayar) ?></span>
                                        </td>
                                        <td data-label="Status Pesanan">
                                            <span class="badge-soft badge-soft-<?= e($softP) ?>"><?= e($rw['status_pesanan']) ?></span>
                                        </td>
                                        <td data-label="Aksi">
                                            <div class="panel-actions justify-content-end">
                                                <a href="?view=detail&id=<?= (int) $rw['id_pesanan'] ?>" class="btn btn-outline-dark btn-sm">Detail</a>
                                                <a href="cetak.php?jenis=invoice&id=<?= (int) $rw['id_pesanan'] ?>" target="_blank" rel="noopener" class="btn btn-dark btn-sm">Invoice</a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        <?php
        break;

    case 'list':
    default:
        $filter = isset($_GET['filter']) ? $_GET['filter'] : 'semua';
        $cari = isset($_GET['q']) ? trim($_GET['q']) : '';

        $petaFilter = [
            'semua' => '1 = 1',
            'menunggu' => "p.status_pesanan = 'Menunggu Pembayaran'",
            'diproses' => "p.status_pesanan = 'Diproses'",
            'dikirim' => "p.status_pesanan = 'Dikirim'",
            'selesai' => "p.status_pesanan = 'Selesai'",
            'dibatalkan' => "p.status_pesanan = 'Dibatalkan'",
        ];
        if (!isset($petaFilter[$filter])) {
            $filter = 'semua';
        }
        $whereSql = $petaFilter[$filter];

        if ($cari != '') {
            $cari_esc = mysqli_real_escape_string($db, $cari);
            if (preg_match('/^(MTL-)?\d+$/i', $cari)) {
                $idCari = (int) preg_replace('/[^0-9]/', '', $cari);
                $whereSql .= " AND (p.id_pesanan = $idCari OR u.nama_lengkap LIKE '%$cari_esc%' OR u.email LIKE '%$cari_esc%')";
            } else {
                $whereSql .= " AND (u.nama_lengkap LIKE '%$cari_esc%' OR u.email LIKE '%$cari_esc%')";
            }
        }

        $stat = [
            'semua' => 0,
            'menunggu' => 0,
            'diproses' => 0,
            'dikirim' => 0,
            'selesai' => 0,
            'dibatalkan' => 0,
        ];
        $qStat = mysqli_query($db, "SELECT status_pesanan, COUNT(*) AS total FROM pesanan GROUP BY status_pesanan");
        if ($qStat) {
            while ($rs = mysqli_fetch_assoc($qStat)) {
                $jml = (int) $rs['total'];
                $stat['semua'] += $jml;
                if ($rs['status_pesanan'] == 'Menunggu Pembayaran') {
                    $stat['menunggu'] = $jml;
                } elseif ($rs['status_pesanan'] == 'Diproses') {
                    $stat['diproses'] = $jml;
                } elseif ($rs['status_pesanan'] == 'Dikirim') {
                    $stat['dikirim'] = $jml;
                } elseif ($rs['status_pesanan'] == 'Selesai') {
                    $stat['selesai'] = $jml;
                } elseif ($rs['status_pesanan'] == 'Dibatalkan') {
                    $stat['dibatalkan'] = $jml;
                }
            }
        }

        $qList = mysqli_query(
            $db,
            "SELECT p.id_pesanan, p.tanggal_pesanan, p.status_pesanan,
                    u.nama_lengkap AS nama_pelanggan, u.email AS email_pelanggan, u.no_hp AS hp_pelanggan,
                    COALESCE(SUM(dp.jumlah * dp.harga_satuan), 0) AS total_tagihan,
                    (SELECT pb.status_pembayaran
                     FROM pembayaran pb
                     WHERE pb.id_pesanan = p.id_pesanan
                     ORDER BY pb.id_pembayaran DESC
                     LIMIT 1) AS status_pembayaran
             FROM pesanan p
             JOIN users u ON u.id_user = p.id_pelanggan
             LEFT JOIN detail_pesanan dp ON dp.id_pesanan = p.id_pesanan
             WHERE $whereSql
             GROUP BY p.id_pesanan, p.tanggal_pesanan, p.status_pesanan,
                      u.nama_lengkap, u.email, u.no_hp
             ORDER BY p.id_pesanan DESC"
        );
        $jumlahBaris = $qList ? mysqli_num_rows($qList) : 0;
        ?>

        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-3">
                <div class="stat-card">
                    <p class="stat-label">Total Pesanan</p>
                    <div class="stat-value"><?= $stat['semua'] ?></div>
                    <p class="stat-note">Semua transaksi masuk</p>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="stat-card">
                    <p class="stat-label">Menunggu Bayar</p>
                    <div class="stat-value <?= $stat['menunggu'] > 0 ? 'teks-warning' : '' ?>"><?= $stat['menunggu'] ?></div>
                    <p class="stat-note">Belum lunas / diverifikasi</p>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="stat-card">
                    <p class="stat-label">Diproses / Dikirim</p>
                    <div class="stat-value"><?= $stat['diproses'] + $stat['dikirim'] ?></div>
                    <p class="stat-note"><?= $stat['diproses'] ?> diproses &bull; <?= $stat['dikirim'] ?> dikirim</p>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="stat-card">
                    <p class="stat-label">Pesanan Selesai</p>
                    <div class="stat-value teks-success"><?= $stat['selesai'] ?></div>
                    <p class="stat-note"><?= $stat['dibatalkan'] ?> dibatalkan</p>
                </div>
            </div>
        </div>

        <div class="panel-card">
            <div class="panel-card-header">
                <ul class="nav nav-pills gap-1 small">
                    <li class="nav-item"><a class="nav-link py-1 px-2 <?= $filter == 'semua' ? 'active' : '' ?>" href="?filter=semua">Semua (<?= $stat['semua'] ?>)</a></li>
                    <li class="nav-item"><a class="nav-link py-1 px-2 <?= $filter == 'menunggu' ? 'active' : '' ?>" href="?filter=menunggu">Menunggu (<?= $stat['menunggu'] ?>)</a></li>
                    <li class="nav-item"><a class="nav-link py-1 px-2 <?= $filter == 'diproses' ? 'active' : '' ?>" href="?filter=diproses">Diproses (<?= $stat['diproses'] ?>)</a></li>
                    <li class="nav-item"><a class="nav-link py-1 px-2 <?= $filter == 'dikirim' ? 'active' : '' ?>" href="?filter=dikirim">Dikirim (<?= $stat['dikirim'] ?>)</a></li>
                    <li class="nav-item"><a class="nav-link py-1 px-2 <?= $filter == 'selesai' ? 'active' : '' ?>" href="?filter=selesai">Selesai (<?= $stat['selesai'] ?>)</a></li>
                    <li class="nav-item"><a class="nav-link py-1 px-2 <?= $filter == 'dibatalkan' ? 'active' : '' ?>" href="?filter=dibatalkan">Batal (<?= $stat['dibatalkan'] ?>)</a></li>
                </ul>

                <form method="get" action="index.php" class="d-flex gap-2">
                    <input type="hidden" name="filter" value="<?= e($filter) ?>">
                    <input type="search" name="q" value="<?= e($cari) ?>" class="form-control form-control-sm" placeholder="Cari kode / pelanggan..." aria-label="Cari pesanan">
                    <button type="submit" class="btn btn-outline-dark btn-sm fw-bold">CARI</button>
                </form>
            </div>

            <?php if ($jumlahBaris == 0): ?>
                <div class="panel-empty">
                    <p class="mb-0">Belum ada data pesanan yang sesuai.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="tabel-panel">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Pelanggan</th>
                                <th>Tanggal</th>
                                <th class="text-end">Total Tagihan</th>
                                <th>Status Bayar</th>
                                <th>Status Pesanan</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($qList)): ?>
                                <?php
                                $stBayar = !empty($row['status_pembayaran']) ? $row['status_pembayaran'] : 'Belum Unggah';
                                $softB = badge_soft_panel(badge_status_pembayaran($stBayar));
                                $softP = badge_soft_panel(badge_status_pesanan($row['status_pesanan']));
                                ?>
                                <tr>
                                    <td data-label="Kode" class="fw-bold"><?= e(kode_pesanan($row['id_pesanan'])) ?></td>
                                    <td data-label="Pelanggan">
                                        <div class="fw-semibold"><?= e($row['nama_pelanggan']) ?></div>
                                        <div class="small text-secondary"><?= e(!empty($row['hp_pelanggan']) ? $row['hp_pelanggan'] : $row['email_pelanggan']) ?></div>
                                    </td>
                                    <td data-label="Tanggal">
                                        <?= e(tanggal_indonesia($row['tanggal_pesanan'])) ?>
                                        <div class="small text-secondary"><?= e(date('H.i', strtotime($row['tanggal_pesanan']))) ?> WIB</div>
                                    </td>
                                    <td data-label="Total Tagihan" class="text-end fw-semibold"><?= e(rupiah($row['total_tagihan'])) ?></td>
                                    <td data-label="Status Bayar">
                                        <span class="badge-soft badge-soft-<?= e($softB) ?>"><?= e($stBayar) ?></span>
                                    </td>
                                    <td data-label="Status Pesanan">
                                        <span class="badge-soft badge-soft-<?= e($softP) ?>"><?= e($row['status_pesanan']) ?></span>
                                    </td>
                                    <td data-label="Aksi">
                                        <div class="panel-actions justify-content-end">
                                            <a href="?view=detail&id=<?= (int) $row['id_pesanan'] ?>" class="btn btn-outline-dark btn-sm">Detail</a>
                                            <a href="cetak.php?jenis=invoice&id=<?= (int) $row['id_pesanan'] ?>" target="_blank" rel="noopener" class="btn btn-dark btn-sm">Invoice</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
        <?php
        break;
}

require_once __DIR__ . '/../../includes/footer_panel.php';
