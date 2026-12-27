<?php
// Halaman daftar, pratinjau & validasi bukti pembayaran Admin (US10301, US10302)
require_once __DIR__ . '/../../config/app.php';
cek_role('Admin');

$db = koneksi();
$view = isset($_GET['view']) ? $_GET['view'] : 'list';

// Petakan nama badge Bootstrap ke kelas .badge-soft-* yang tersedia di assets/css/panel.css
function kelas_badge_soft($badge)
{
    if (in_array($badge, ['success', 'warning', 'danger', 'info'])) {
        return $badge;
    }
    if ($badge == 'primary') {
        return 'info';
    }
    return 'muted';
}

$panel_title = 'Validasi Pembayaran';
$panel_subtitle = 'Periksa bukti transfer pelanggan dan tetapkan status Valid atau Ditolak.';
$panel_active = 'pembayaran';

// Validasi data sebelum output HTML untuk tampilan detail
$detailBayar = null;
$detailItems = [];
$detailTotal = 0;
$adaStokKurang = false;

if ($view == 'detail') {
    $id_pembayaran = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    if ($id_pembayaran <= 0) {
        $_SESSION['pesan_error'] = 'Data pembayaran tidak valid.';
        redirect_ke('admin/pembayaran/index.php');
    }

    $qDetailBayar = mysqli_query(
        $db,
        "SELECT pb.id_pembayaran, pb.id_pesanan, pb.id_admin, pb.bukti_bayar,
                pb.tanggal_upload, pb.status_pembayaran, pb.tanggal_verifikasi,
                p.tanggal_pesanan, p.alamat_pengiriman, p.status_pesanan,
                u.nama_lengkap AS nama_pelanggan, u.email AS email_pelanggan, u.no_hp AS hp_pelanggan,
                a.nama_lengkap AS nama_admin
         FROM pembayaran pb
         JOIN pesanan p ON p.id_pesanan = pb.id_pesanan
         JOIN users u ON u.id_user = p.id_pelanggan
         LEFT JOIN users a ON a.id_user = pb.id_admin
         WHERE pb.id_pembayaran = $id_pembayaran
         LIMIT 1"
    );
    $detailBayar = $qDetailBayar ? mysqli_fetch_assoc($qDetailBayar) : null;

    if (!$detailBayar) {
        $_SESSION['pesan_error'] = 'Data pembayaran tidak ditemukan.';
        redirect_ke('admin/pembayaran/index.php');
    }

    $id_pesanan_detail = (int) $detailBayar['id_pesanan'];
    $qItems = mysqli_query(
        $db,
        "SELECT dp.id_produk, dp.jumlah, dp.harga_satuan,
                pr.nama_produk, pr.jenis, COALESCE(s.jumlah, 0) AS stok_tersedia
         FROM detail_pesanan dp
         JOIN produk pr ON pr.id_produk = dp.id_produk
         LEFT JOIN stok s ON s.id_produk = dp.id_produk
         WHERE dp.id_pesanan = $id_pesanan_detail
         ORDER BY dp.id_detail ASC"
    );
    if ($qItems) {
        while ($rowItem = mysqli_fetch_assoc($qItems)) {
            $rowItem['subtotal_item'] = (int) $rowItem['harga_satuan'] * (int) $rowItem['jumlah'];
            $rowItem['stok_cukup'] = (int) $rowItem['stok_tersedia'] >= (int) $rowItem['jumlah'];
            if (!$rowItem['stok_cukup']) {
                $adaStokKurang = true;
            }
            $detailTotal += $rowItem['subtotal_item'];
            $detailItems[] = $rowItem;
        }
    }

    $panel_title = 'Detail Pembayaran ' . kode_pesanan($detailBayar['id_pesanan']);
    $panel_subtitle = 'Periksa bukti transfer dan rincian pesanan sebelum verifikasi.';
    $panel_actions = '<a href="' . e(BASE_URL) . 'admin/pembayaran/index.php" class="btn btn-outline-dark btn-sm text-uppercase fw-bold">Kembali ke Daftar</a>';
}

require_once __DIR__ . '/../../includes/header_panel.php';

switch ($view) {
    case 'detail':
        $kode = kode_pesanan($detailBayar['id_pesanan']);
        $softBayar = kelas_badge_soft(badge_status_pembayaran($detailBayar['status_pembayaran']));
        $softPesanan = kelas_badge_soft(badge_status_pesanan($detailBayar['status_pesanan']));
        $bisaVerifikasi = (
            $detailBayar['status_pembayaran'] == 'Menunggu Verifikasi'
            && $detailBayar['status_pesanan'] == 'Menunggu Pembayaran'
        );
        $fileUrl = !empty($detailBayar['bukti_bayar']) ? BASE_URL . ltrim($detailBayar['bukti_bayar'], '/') : '';
        $extFile = !empty($detailBayar['bukti_bayar']) ? strtolower(pathinfo($detailBayar['bukti_bayar'], PATHINFO_EXTENSION)) : '';
        ?>

        <div class="row g-4 align-items-start">
            <div class="col-lg-7">
                <div class="panel-card mb-4">
                    <div class="panel-card-header">
                        <h2 class="h5 fw-bold mb-0">Informasi Pembayaran &amp; Pesanan</h2>
                        <div class="d-flex flex-wrap gap-2">
                            <span class="badge-soft badge-soft-<?= e($softBayar) ?>">Bayar: <?= e($detailBayar['status_pembayaran']) ?></span>
                            <span class="badge-soft badge-soft-<?= e($softPesanan) ?>">Pesanan: <?= e($detailBayar['status_pesanan']) ?></span>
                        </div>
                    </div>
                    <div class="panel-card-body">
                        <dl class="row small mb-0">
                            <dt class="col-sm-4 text-secondary fw-semibold">Kode Pesanan</dt>
                            <dd class="col-sm-8 fw-bold"><?= e($kode) ?></dd>

                            <dt class="col-sm-4 text-secondary fw-semibold">Pelanggan</dt>
                            <dd class="col-sm-8">
                                <div class="fw-semibold"><?= e($detailBayar['nama_pelanggan']) ?></div>
                                <div class="text-secondary">
                                    <?= e($detailBayar['email_pelanggan']) ?>
                                    <?= !empty($detailBayar['hp_pelanggan']) ? ' &bull; ' . e($detailBayar['hp_pelanggan']) : '' ?>
                                </div>
                            </dd>

                            <dt class="col-sm-4 text-secondary fw-semibold">Tanggal Pesanan</dt>
                            <dd class="col-sm-8"><?= e(tanggal_indonesia($detailBayar['tanggal_pesanan'])) ?> <?= e(date('H.i', strtotime($detailBayar['tanggal_pesanan']))) ?> WIB</dd>

                            <dt class="col-sm-4 text-secondary fw-semibold">Tanggal Unggah Bukti</dt>
                            <dd class="col-sm-8"><?= e(tanggal_indonesia($detailBayar['tanggal_upload'])) ?> <?= e(date('H.i', strtotime($detailBayar['tanggal_upload']))) ?> WIB</dd>

                            <dt class="col-sm-4 text-secondary fw-semibold">Alamat Pengiriman</dt>
                            <dd class="col-sm-8"><?= nl2br(e($detailBayar['alamat_pengiriman'])) ?></dd>

                            <dt class="col-sm-4 text-secondary fw-semibold">Total Tagihan</dt>
                            <dd class="col-sm-8 mb-0 fs-5 fw-bold"><?= e(rupiah($detailTotal)) ?></dd>
                        </dl>
                    </div>
                </div>

                <div class="panel-card mb-4">
                    <div class="panel-card-header">
                        <h2 class="h5 fw-bold mb-0">Rincian Produk Pesanan</h2>
                    </div>
                    <div class="table-responsive">
                        <table class="tabel-panel">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th class="text-end">Harga</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-center">Stok Kini</th>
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
                                        <td data-label="Harga" class="text-end"><?= e(rupiah($item['harga_satuan'])) ?></td>
                                        <td data-label="Qty" class="text-center fw-semibold"><?= (int) $item['jumlah'] ?></td>
                                        <td data-label="Stok Kini" class="text-center">
                                            <?php if ($bisaVerifikasi && !$item['stok_cukup']): ?>
                                                <span class="badge-soft badge-soft-danger">Kurang (<?= (int) $item['stok_tersedia'] ?>)</span>
                                            <?php else: ?>
                                                <span class="badge-soft badge-soft-success"><?= (int) $item['stok_tersedia'] ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td data-label="Subtotal" class="text-end fw-semibold"><?= e(rupiah($item['subtotal_item'])) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="4" class="text-end fw-bold">Total Tagihan</td>
                                    <td class="text-end fw-bold fs-6"><?= e(rupiah($detailTotal)) ?></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <div class="panel-card">
                    <div class="panel-card-header">
                        <h2 class="h5 fw-bold mb-0">Keputusan Verifikasi</h2>
                    </div>
                    <div class="panel-card-body">
                        <?php if ($bisaVerifikasi): ?>
                            <?php if ($adaStokKurang): ?>
                                <div class="alert alert-danger small" role="alert">
                                    Stok salah satu produk saat ini tidak mencukupi untuk pesanan ini. Silakan perbarui stok terlebih dahulu di
                                    <a href="<?= e(BASE_URL) ?>admin/stok/index.php" class="alert-link">Kelola Stok</a> atau tolak pembayaran ini.
                                </div>
                            <?php else: ?>
                                <p class="small text-secondary mb-3">
                                    Menetapkan <strong>Valid</strong> akan otomatis memotong stok produk, mengubah status pesanan menjadi <strong>Diproses</strong>, dan mencatat pemasukan sebesar <strong><?= e(rupiah($detailTotal)) ?></strong> ke tabel keuangan.
                                </p>
                            <?php endif; ?>

                            <div class="d-flex flex-wrap gap-2">
                                <form method="post" action="proses.php?proses=valid" onsubmit="return confirm('Tetapkan pembayaran <?= e($kode) ?> sebagai VALID? Stok akan dipotong otomatis dan pemasukan dicatat ke keuangan.');">
                                    <input type="hidden" name="id_pembayaran" value="<?= (int) $detailBayar['id_pembayaran'] ?>">
                                    <button
                                        type="submit"
                                        class="btn btn-dark text-uppercase fw-bold"
                                        <?= $adaStokKurang ? 'disabled' : '' ?>
                                    >
                                        Tetapkan Valid (Potong Stok)
                                    </button>
                                </form>

                                <form method="post" action="proses.php?proses=tolak" onsubmit="return confirm('Tolak bukti pembayaran <?= e($kode) ?>? Pelanggan akan diminta mengunggah ulang bukti baru.');">
                                    <input type="hidden" name="id_pembayaran" value="<?= (int) $detailBayar['id_pembayaran'] ?>">
                                    <button type="submit" class="btn btn-outline-danger text-uppercase fw-bold">
                                        Tolak Pembayaran
                                    </button>
                                </form>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-<?= $detailBayar['status_pembayaran'] == 'Valid' ? 'success' : ($detailBayar['status_pembayaran'] == 'Ditolak' ? 'danger' : 'info') ?> mb-0 small" role="alert">
                                <div class="fw-bold mb-1">Status verifikasi: <?= e($detailBayar['status_pembayaran']) ?></div>
                                <?php if (!empty($detailBayar['tanggal_verifikasi'])): ?>
                                    <div>
                                        Diverifikasi pada <?= e(tanggal_indonesia($detailBayar['tanggal_verifikasi'])) ?>
                                        <?= e(date('H.i', strtotime($detailBayar['tanggal_verifikasi']))) ?> WIB
                                        <?= !empty($detailBayar['nama_admin']) ? ' oleh ' . e($detailBayar['nama_admin']) : '' ?>.
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="panel-card">
                    <div class="panel-card-header">
                        <h2 class="h5 fw-bold mb-0">Pratinjau Bukti Transfer</h2>
                        <?php if ($fileUrl != ''): ?>
                            <a href="<?= e($fileUrl) ?>" target="_blank" rel="noopener noreferrer" class="small fw-semibold text-decoration-none">
                                Buka Tab Baru
                            </a>
                        <?php endif; ?>
                    </div>
                    <div class="panel-card-body text-center">
                        <?php if ($fileUrl == ''): ?>
                            <p class="small text-secondary mb-0">File bukti transfer tidak tersedia.</p>
                        <?php elseif (in_array($extFile, ['jpg', 'jpeg', 'png'])): ?>
                            <img
                                src="<?= e($fileUrl) ?>"
                                alt="Bukti transfer <?= e($kode) ?>"
                                class="img-fluid rounded border bg-white mb-3"
                            >
                            <div>
                                <a href="<?= e($fileUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-dark btn-sm text-uppercase fw-bold">
                                    Buka Ukuran Penuh
                                </a>
                            </div>
                        <?php elseif ($extFile == 'pdf'): ?>
                            <iframe
                                src="<?= e($fileUrl) ?>"
                                title="Bukti transfer PDF <?= e($kode) ?>"
                                class="w-100 rounded border bg-white mb-3"
                                style="height: 420px;"
                            ></iframe>
                            <div>
                                <a href="<?= e($fileUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-dark btn-sm text-uppercase fw-bold">
                                    Buka PDF di Tab Baru
                                </a>
                            </div>
                        <?php else: ?>
                            <p class="small text-secondary mb-3">Pratinjau tidak tersedia untuk format file ini.</p>
                            <a href="<?= e($fileUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-dark btn-sm text-uppercase fw-bold">
                                Unduh / Buka File
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php
        break;

    case 'list':
    default:
        $filter = isset($_GET['filter']) ? $_GET['filter'] : 'menunggu';
        $petaFilter = [
            'menunggu' => "pb.status_pembayaran = 'Menunggu Verifikasi'",
            'valid' => "pb.status_pembayaran = 'Valid'",
            'ditolak' => "pb.status_pembayaran = 'Ditolak'",
            'semua' => '1 = 1',
        ];
        if (!isset($petaFilter[$filter])) {
            $filter = 'menunggu';
        }
        $whereSql = $petaFilter[$filter];

        $hitung = ['menunggu' => 0, 'valid' => 0, 'ditolak' => 0, 'semua' => 0];
        $qCount = mysqli_query(
            $db,
            "SELECT status_pembayaran, COUNT(*) AS total FROM pembayaran GROUP BY status_pembayaran"
        );
        if ($qCount) {
            while ($rc = mysqli_fetch_assoc($qCount)) {
                $jml = (int) $rc['total'];
                $hitung['semua'] += $jml;
                if ($rc['status_pembayaran'] == 'Menunggu Verifikasi') {
                    $hitung['menunggu'] = $jml;
                } elseif ($rc['status_pembayaran'] == 'Valid') {
                    $hitung['valid'] = $jml;
                } elseif ($rc['status_pembayaran'] == 'Ditolak') {
                    $hitung['ditolak'] = $jml;
                }
            }
        }

        $queryBayar = mysqli_query(
            $db,
            "SELECT pb.id_pembayaran, pb.id_pesanan, pb.bukti_bayar, pb.tanggal_upload,
                    pb.status_pembayaran, pb.tanggal_verifikasi, p.status_pesanan,
                    u.nama_lengkap AS nama_pelanggan, u.email AS email_pelanggan, u.no_hp AS hp_pelanggan,
                    COALESCE(SUM(dp.jumlah * dp.harga_satuan), 0) AS total_tagihan
             FROM pembayaran pb
             JOIN pesanan p ON p.id_pesanan = pb.id_pesanan
             JOIN users u ON u.id_user = p.id_pelanggan
             LEFT JOIN detail_pesanan dp ON dp.id_pesanan = p.id_pesanan
             WHERE $whereSql
             GROUP BY pb.id_pembayaran, pb.id_pesanan, pb.bukti_bayar, pb.tanggal_upload,
                      pb.status_pembayaran, pb.tanggal_verifikasi, p.status_pesanan,
                      u.nama_lengkap, u.email, u.no_hp
             ORDER BY pb.id_pembayaran DESC"
        );
        $jumlahBaris = $queryBayar ? mysqli_num_rows($queryBayar) : 0;
        ?>

        <div class="row g-3 mb-4">
            <div class="col-sm-4">
                <div class="stat-card">
                    <p class="stat-label">Menunggu Verifikasi</p>
                    <div class="stat-value <?= $hitung['menunggu'] > 0 ? 'teks-warning' : 'teks-success' ?>"><?= $hitung['menunggu'] ?></div>
                    <p class="stat-note">Perlu segera diperiksa</p>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="stat-card">
                    <p class="stat-label">Pembayaran Valid</p>
                    <div class="stat-value teks-success"><?= $hitung['valid'] ?></div>
                    <p class="stat-note">Stok terpotong &amp; tercatat kas</p>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="stat-card">
                    <p class="stat-label">Pembayaran Ditolak</p>
                    <div class="stat-value <?= $hitung['ditolak'] > 0 ? 'teks-danger' : '' ?>"><?= $hitung['ditolak'] ?></div>
                    <p class="stat-note">Menunggu unggah ulang bukti</p>
                </div>
            </div>
        </div>

        <div class="panel-card">
            <div class="panel-card-header">
                <ul class="nav nav-pills gap-1 small">
                    <li class="nav-item">
                        <a class="nav-link py-1 px-3 <?= $filter == 'menunggu' ? 'active' : '' ?>" href="?filter=menunggu">Menunggu (<?= $hitung['menunggu'] ?>)</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link py-1 px-3 <?= $filter == 'valid' ? 'active' : '' ?>" href="?filter=valid">Valid (<?= $hitung['valid'] ?>)</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link py-1 px-3 <?= $filter == 'ditolak' ? 'active' : '' ?>" href="?filter=ditolak">Ditolak (<?= $hitung['ditolak'] ?>)</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link py-1 px-3 <?= $filter == 'semua' ? 'active' : '' ?>" href="?filter=semua">Semua (<?= $hitung['semua'] ?>)</a>
                    </li>
                </ul>
                <span class="small text-secondary"><?= $jumlahBaris ?> data</span>
            </div>

            <?php if ($jumlahBaris == 0): ?>
                <div class="panel-empty">
                    <p class="mb-0">
                        <?= $filter == 'menunggu' ? 'Tidak ada pembayaran yang menunggu verifikasi saat ini.' : 'Belum ada data pembayaran pada filter ini.' ?>
                    </p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="tabel-panel">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Pelanggan</th>
                                <th>Tanggal Unggah</th>
                                <th class="text-end">Total Tagihan</th>
                                <th>Bukti</th>
                                <th>Status Bayar</th>
                                <th>Status Pesanan</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($b = mysqli_fetch_assoc($queryBayar)): ?>
                                <?php
                                $extList = strtolower(pathinfo($b['bukti_bayar'], PATHINFO_EXTENSION));
                                $urlList = BASE_URL . ltrim($b['bukti_bayar'], '/');
                                $softB = kelas_badge_soft(badge_status_pembayaran($b['status_pembayaran']));
                                $softP = kelas_badge_soft(badge_status_pesanan($b['status_pesanan']));
                                $isPending = ($b['status_pembayaran'] == 'Menunggu Verifikasi');
                                ?>
                                <tr>
                                    <td data-label="Kode" class="fw-bold"><?= e(kode_pesanan($b['id_pesanan'])) ?></td>
                                    <td data-label="Pelanggan">
                                        <div class="fw-semibold"><?= e($b['nama_pelanggan']) ?></div>
                                        <div class="small text-secondary"><?= e(!empty($b['hp_pelanggan']) ? $b['hp_pelanggan'] : $b['email_pelanggan']) ?></div>
                                    </td>
                                    <td data-label="Tanggal Unggah">
                                        <?= e(tanggal_indonesia($b['tanggal_upload'])) ?>
                                        <div class="small text-secondary"><?= e(date('H.i', strtotime($b['tanggal_upload']))) ?> WIB</div>
                                    </td>
                                    <td data-label="Total Tagihan" class="text-end fw-semibold"><?= e(rupiah($b['total_tagihan'])) ?></td>
                                    <td data-label="Bukti">
                                        <?php if (in_array($extList, ['jpg', 'jpeg', 'png'])): ?>
                                            <a href="<?= e($urlList) ?>" target="_blank" rel="noopener noreferrer">
                                                <img src="<?= e($urlList) ?>" alt="Bukti" class="thumb-produk">
                                            </a>
                                        <?php else: ?>
                                            <a href="<?= e($urlList) ?>" target="_blank" rel="noopener noreferrer" class="badge-soft badge-soft-info text-decoration-none">PDF</a>
                                        <?php endif; ?>
                                    </td>
                                    <td data-label="Status Bayar">
                                        <span class="badge-soft badge-soft-<?= e($softB) ?>"><?= e($b['status_pembayaran']) ?></span>
                                    </td>
                                    <td data-label="Status Pesanan">
                                        <span class="badge-soft badge-soft-<?= e($softP) ?>"><?= e($b['status_pesanan']) ?></span>
                                    </td>
                                    <td data-label="Aksi">
                                        <div class="panel-actions justify-content-end">
                                            <a
                                                href="?view=detail&id=<?= (int) $b['id_pembayaran'] ?>"
                                                class="btn <?= $isPending ? 'btn-dark' : 'btn-outline-dark' ?> btn-sm text-uppercase fw-bold"
                                            >
                                                <?= $isPending ? 'Periksa' : 'Detail' ?>
                                            </a>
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
