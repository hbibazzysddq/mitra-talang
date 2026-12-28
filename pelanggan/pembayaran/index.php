<?php
// Halaman daftar tagihan, info rekening & unggah/ulang bukti bayar pelanggan (US20201, US20202)
require_once __DIR__ . '/../../config/app.php';
cek_role('Pelanggan');

$db = koneksi();
$site = info_site();
$id_user = (int) $_SESSION['id_user'];
$id_pesanan = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$active_page = 'pembayaran';

if ($id_pesanan <= 0) {
    $queryDaftar = mysqli_query(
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
         WHERE p.id_pelanggan = $id_user
         GROUP BY p.id_pesanan, p.tanggal_pesanan, p.status_pesanan
         ORDER BY p.id_pesanan DESC"
    );

    $page_title = 'Pembayaran Pesanan - Mitra Talang';
    $page_desc = 'Daftar tagihan dan status pembayaran pesanan Anda di Mitra Talang.';

    require_once __DIR__ . '/../../includes/head.php';
    require_once __DIR__ . '/../../includes/navbar.php';
    ?>

    <main class="py-4 pb-5">
        <div class="container">
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb small mb-0">
                    <li class="breadcrumb-item"><a href="<?= e(BASE_URL) ?>index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Pembayaran</li>
                </ol>
            </nav>

            <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
                <div>
                    <p class="label-kecil mb-1">Transaksi Pelanggan</p>
                    <h1 class="h2 fw-bold mb-0">Pembayaran Pesanan</h1>
                </div>
                <a href="<?= e(BASE_URL) ?>katalog.php" class="btn btn-outline-dark btn-sm text-uppercase fw-bold">Belanja Lagi</a>
            </div>

            <?php if (!$queryDaftar || mysqli_num_rows($queryDaftar) == 0): ?>
                <div class="card p-5 text-center kartu-mtl">
                    <p class="label-kecil">Belum Ada Tagihan</p>
                    <h2 class="h4 fw-bold mb-2">Belum ada pesanan yang perlu dibayar</h2>
                    <p class="text-secondary mb-4">Silakan pilih produk beras atau kopi dari katalog dan lakukan checkout terlebih dahulu.</p>
                    <div>
                        <a href="<?= e(BASE_URL) ?>katalog.php" class="btn btn-dark px-4 text-uppercase fw-bold">LIHAT KATALOG</a>
                    </div>
                </div>
            <?php else: ?>
                <div class="card kartu-mtl overflow-hidden">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Kode Pesanan</th>
                                    <th>Tanggal</th>
                                    <th class="text-end">Total Tagihan</th>
                                    <th>Status Pesanan</th>
                                    <th>Status Pembayaran</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = mysqli_fetch_assoc($queryDaftar)): ?>
                                    <?php
                                    $statusBayar = !empty($row['status_pembayaran']) ? $row['status_pembayaran'] : 'Belum Unggah';
                                    $badgePesanan = badge_status_pesanan($row['status_pesanan']);
                                    $badgeBayar = badge_status_pembayaran($statusBayar);

                                    $labelAksi = 'Lihat Detail';
                                    $kelasAksi = 'btn-outline-dark';
                                    if ($row['status_pesanan'] == 'Menunggu Pembayaran') {
                                        if ($statusBayar == 'Belum Unggah') {
                                            $labelAksi = 'Unggah Bukti';
                                            $kelasAksi = 'btn-dark';
                                        } elseif ($statusBayar == 'Ditolak') {
                                            $labelAksi = 'Unggah Ulang';
                                            $kelasAksi = 'btn-danger';
                                        }
                                    }
                                    ?>
                                    <tr>
                                        <td class="fw-bold"><?= e(kode_pesanan($row['id_pesanan'])) ?></td>
                                        <td><?= e(tanggal_indonesia($row['tanggal_pesanan'])) ?></td>
                                        <td class="text-end fw-semibold"><?= e(rupiah($row['total_tagihan'])) ?></td>
                                        <td>
                                            <span class="badge rounded-pill text-bg-<?= e($badgePesanan) ?>">
                                                <?= e($row['status_pesanan']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge rounded-pill text-bg-<?= e($badgeBayar) ?>">
                                                <?= e($statusBayar) ?>
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <a
                                                href="<?= e(BASE_URL) ?>pelanggan/pembayaran/index.php?id=<?= (int) $row['id_pesanan'] ?>"
                                                class="btn <?= e($kelasAksi) ?> btn-sm text-uppercase fw-bold"
                                            >
                                                <?= e($labelAksi) ?>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <?php
    require_once __DIR__ . '/../../includes/footer.php';
    exit;
}

// Tampilan detail pembayaran & form unggah / unggah ulang
$queryPesanan = mysqli_query(
    $db,
    "SELECT id_pesanan, tanggal_pesanan, alamat_pengiriman, status_pesanan
     FROM pesanan
     WHERE id_pesanan = $id_pesanan AND id_pelanggan = $id_user
     LIMIT 1"
);
$pesanan = $queryPesanan ? mysqli_fetch_assoc($queryPesanan) : null;

if (!$pesanan) {
    $_SESSION['pesan_error'] = 'Pesanan tidak ditemukan.';
    redirect_ke('pelanggan/pembayaran/index.php');
}

$queryDetail = mysqli_query(
    $db,
    "SELECT dp.jumlah, dp.harga_satuan, p.nama_produk, p.jenis
     FROM detail_pesanan dp
     JOIN produk p ON p.id_produk = dp.id_produk
     WHERE dp.id_pesanan = $id_pesanan
     ORDER BY dp.id_detail ASC"
);
$items = [];
$totalTagihan = 0;
if ($queryDetail) {
    while ($item = mysqli_fetch_assoc($queryDetail)) {
        $item['subtotal_item'] = (int) $item['harga_satuan'] * (int) $item['jumlah'];
        $totalTagihan += $item['subtotal_item'];
        $items[] = $item;
    }
}

$queryRiwayat = mysqli_query(
    $db,
    "SELECT id_pembayaran, bukti_bayar, tanggal_upload, status_pembayaran, tanggal_verifikasi
     FROM pembayaran
     WHERE id_pesanan = $id_pesanan
     ORDER BY id_pembayaran DESC"
);
$riwayat = [];
if ($queryRiwayat) {
    while ($b = mysqli_fetch_assoc($queryRiwayat)) {
        $riwayat[] = $b;
    }
}

$pembayaranTerakhir = count($riwayat) > 0 ? $riwayat[0] : null;
$statusBayarTerakhir = $pembayaranTerakhir ? $pembayaranTerakhir['status_pembayaran'] : 'Belum Unggah';
$bolehUnggah = (
    $pesanan['status_pesanan'] == 'Menunggu Pembayaran'
    && (!$pembayaranTerakhir || $statusBayarTerakhir == 'Ditolak')
);
$isUnggahUlang = ($pembayaranTerakhir && $statusBayarTerakhir == 'Ditolak');

$kode = kode_pesanan($pesanan['id_pesanan']);
$page_title = 'Pembayaran ' . $kode . ' - Mitra Talang';
$page_desc = 'Informasi rekening tujuan transfer dan unggah bukti pembayaran pesanan ' . $kode . '.';

require_once __DIR__ . '/../../includes/head.php';
require_once __DIR__ . '/../../includes/navbar.php';
?>

<main class="py-4 pb-5">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="<?= e(BASE_URL) ?>index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="<?= e(BASE_URL) ?>pelanggan/pembayaran/index.php">Pembayaran</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= e($kode) ?></li>
            </ol>
        </nav>

        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <p class="label-kecil mb-1">Pembayaran Transfer Bank Manual</p>
                <h1 class="h2 fw-bold mb-1">Pesanan <?= e($kode) ?></h1>
                <p class="small text-secondary mb-0">Dipesan pada <?= e(tanggal_indonesia($pesanan['tanggal_pesanan'])) ?></p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <span class="badge rounded-pill text-bg-<?= e(badge_status_pesanan($pesanan['status_pesanan'])) ?> px-3 py-2">
                    Pesanan: <?= e($pesanan['status_pesanan']) ?>
                </span>
                <span class="badge rounded-pill text-bg-<?= e(badge_status_pembayaran($statusBayarTerakhir)) ?> px-3 py-2">
                    Pembayaran: <?= e($statusBayarTerakhir) ?>
                </span>
            </div>
        </div>

        <div class="row g-4 align-items-start">
            <div class="col-lg-7">
                <!-- Info rekening tujuan transfer -->
                <div class="card p-4 kartu-mtl mb-4">
                    <h2 class="h5 fw-bold pb-3 mb-3 border-bottom">Informasi Rekening Tujuan Transfer</h2>

                    <div class="bg-light rounded border p-3 mb-3">
                        <div class="small text-secondary">Total Tagihan</div>
                        <div class="fs-3 fw-bold text-dark"><?= e(rupiah($totalTagihan)) ?></div>
                    </div>

                    <?php if (!empty($site['nama_bank']) && !empty($site['no_rekening'])): ?>
                        <dl class="row mb-0 small">
                            <dt class="col-sm-4 text-secondary fw-semibold">Nama Bank</dt>
                            <dd class="col-sm-8 fw-semibold"><?= e($site['nama_bank']) ?></dd>

                            <dt class="col-sm-4 text-secondary fw-semibold">Nomor Rekening</dt>
                            <dd class="col-sm-8 d-flex flex-wrap align-items-center gap-2">
                                <strong class="fs-6" id="nomor-rekening-toko"><?= e($site['no_rekening']) ?></strong>
                                <button
                                    type="button"
                                    class="btn btn-outline-dark btn-sm py-0 px-2"
                                    id="btn-salin-rekening"
                                    data-rekening="<?= e($site['no_rekening']) ?>"
                                >
                                    Salin
                                </button>
                            </dd>

                            <dt class="col-sm-4 text-secondary fw-semibold">Atas Nama</dt>
                            <dd class="col-sm-8 mb-0 fw-semibold"><?= e($site['atas_nama']) ?></dd>
                        </dl>
                    <?php else: ?>
                        <div class="alert alert-warning mb-0 small">
                            Informasi rekening toko belum tersedia. Silakan hubungi WhatsApp resmi Mitra Talang di <?= e($site['whatsapp_display']) ?>.
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Status pembayaran & form unggah / unggah ulang -->
                <div class="card p-4 kartu-mtl">
                    <h2 class="h5 fw-bold pb-3 mb-3 border-bottom">
                        <?= $isUnggahUlang ? 'Unggah Ulang Bukti Transfer' : 'Bukti Transfer Pembayaran' ?>
                    </h2>

                    <?php if ($pesanan['status_pesanan'] == 'Dibatalkan'): ?>
                        <div class="alert alert-danger mb-0" role="alert">
                            Pesanan ini telah dibatalkan sehingga tidak lagi menerima pembayaran.
                        </div>
                    <?php elseif ($pembayaranTerakhir && $statusBayarTerakhir == 'Valid'): ?>
                        <div class="alert alert-success mb-3" role="alert">
                            Pembayaran Anda telah diverifikasi <strong>Valid</strong><?= !empty($pembayaranTerakhir['tanggal_verifikasi']) ? ' pada ' . e(tanggal_indonesia($pembayaranTerakhir['tanggal_verifikasi'])) : '' ?>. Pesanan sedang diproses oleh Mitra Talang.
                        </div>
                    <?php elseif ($pembayaranTerakhir && $statusBayarTerakhir == 'Menunggu Verifikasi'): ?>
                        <div class="alert alert-info mb-3" role="alert">
                            Bukti transfer telah diterima pada <?= e(tanggal_indonesia($pembayaranTerakhir['tanggal_upload'])) ?> dan sedang <strong>Menunggu Verifikasi</strong> dari Admin.
                        </div>
                    <?php elseif ($isUnggahUlang): ?>
                        <div class="alert alert-danger mb-3" role="alert">
                            <div class="fw-bold mb-1">Bukti pembayaran sebelumnya ditolak Admin.</div>
                            <p class="small mb-0">
                                <?= !empty($pembayaranTerakhir['tanggal_verifikasi']) ? 'Diperiksa pada ' . e(tanggal_indonesia($pembayaranTerakhir['tanggal_verifikasi'])) . '. ' : '' ?>
                                Pastikan nominal transfer sesuai <strong><?= e(rupiah($totalTagihan)) ?></strong> ke rekening <strong><?= e($site['nama_bank']) ?> <?= e($site['no_rekening']) ?></strong>, lalu unggah ulang bukti transfer yang jelas agar diverifikasi kembali.
                            </p>
                        </div>
                    <?php endif; ?>

                    <?php if ($pembayaranTerakhir && !empty($pembayaranTerakhir['bukti_bayar'])): ?>
                        <?php
                        $fileUrl = BASE_URL . ltrim($pembayaranTerakhir['bukti_bayar'], '/');
                        $extFile = strtolower(pathinfo($pembayaranTerakhir['bukti_bayar'], PATHINFO_EXTENSION));
                        ?>
                        <div class="border rounded bg-light p-3 mb-3">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2 small">
                                <span class="fw-semibold">
                                    <?= $isUnggahUlang ? 'Bukti Sebelumnya (Ditolak)' : 'Pratinjau Bukti Terakhir' ?>
                                </span>
                                <a href="<?= e($fileUrl) ?>" target="_blank" rel="noopener noreferrer" class="fw-semibold text-decoration-none">
                                    Buka File
                                </a>
                            </div>
                            <?php if (in_array($extFile, ['jpg', 'jpeg', 'png'])): ?>
                                <img
                                    src="<?= e($fileUrl) ?>"
                                    alt="Bukti transfer <?= e($kode) ?>"
                                    class="img-fluid rounded border bg-white"
                                    style="max-height: 320px;"
                                >
                            <?php else: ?>
                                <p class="small text-secondary mb-2">File bukti transfer berformat PDF.</p>
                                <a href="<?= e($fileUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-dark btn-sm">
                                    Lihat Bukti PDF
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($bolehUnggah): ?>
                        <form method="post" action="proses.php?proses=unggah" enctype="multipart/form-data">
                            <input type="hidden" name="id_pesanan" value="<?= (int) $pesanan['id_pesanan'] ?>">

                            <div class="mb-3">
                                <label for="bukti_bayar" class="form-label fw-semibold">
                                    Pilih File Bukti Transfer <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="file"
                                    class="form-control"
                                    id="bukti_bayar"
                                    name="bukti_bayar"
                                    accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf"
                                    required
                                >
                                <div class="form-text">Format yang didukung: JPG, PNG, atau PDF (ukuran maksimal 2 MB).</div>
                            </div>

                            <div class="d-flex flex-wrap gap-2">
                                <button type="submit" name="submit" class="btn btn-dark px-4 text-uppercase fw-bold">
                                    <?= $isUnggahUlang ? 'Unggah Ulang Bukti Transfer' : 'Kirim Bukti Transfer' ?>
                                </button>
                                <a href="<?= e(BASE_URL) ?>pelanggan/pembayaran/index.php" class="btn btn-outline-dark px-4 text-uppercase fw-bold">
                                    Kembali
                                </a>
                            </div>
                        </form>
                    <?php else: ?>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="<?= e(BASE_URL) ?>pelanggan/pembayaran/index.php" class="btn btn-outline-dark px-4 text-uppercase fw-bold">
                                Kembali ke Daftar Pembayaran
                            </a>
                            <a href="<?= e(BASE_URL) ?>katalog.php" class="btn btn-dark px-4 text-uppercase fw-bold">
                                Belanja Katalog
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card p-4 kartu-mtl mb-4">
                    <h2 class="h5 fw-bold pb-3 mb-3 border-bottom">Ringkasan Pesanan</h2>

                    <div class="d-flex flex-column gap-3 mb-3">
                        <?php foreach ($items as $item): ?>
                            <div class="d-flex justify-content-between align-items-start gap-2 small">
                                <div>
                                    <div class="fw-semibold"><?= e($item['nama_produk']) ?></div>
                                    <div class="text-secondary">
                                        <?= e(!empty($item['jenis']) ? $item['jenis'] : '-') ?> &bull; <?= (int) $item['jumlah'] ?> &times; <?= e(rupiah($item['harga_satuan'])) ?>
                                    </div>
                                </div>
                                <strong class="text-nowrap"><?= e(rupiah($item['subtotal_item'])) ?></strong>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="d-flex justify-content-between align-items-center pt-3 border-top mb-3">
                        <span class="fw-bold">Total Tagihan</span>
                        <strong class="fs-5"><?= e(rupiah($totalTagihan)) ?></strong>
                    </div>

                    <div class="pt-3 border-top small">
                        <div class="fw-semibold mb-1">Alamat Pengiriman</div>
                        <p class="text-secondary mb-0"><?= nl2br(e($pesanan['alamat_pengiriman'])) ?></p>
                    </div>
                </div>

                <?php if (count($riwayat) > 0): ?>
                    <div class="card p-4 kartu-mtl">
                        <h2 class="h6 fw-bold text-uppercase pb-2 mb-3 border-bottom">Riwayat Unggahan Bukti</h2>
                        <div class="d-flex flex-column gap-3">
                            <?php foreach ($riwayat as $idx => $b): ?>
                                <div class="d-flex justify-content-between align-items-start gap-2 small pb-2 <?= $idx < count($riwayat) - 1 ? 'border-bottom' : '' ?>">
                                    <div>
                                        <div class="fw-semibold">
                                            Unggahan #<?= count($riwayat) - $idx ?>
                                        </div>
                                        <div class="text-secondary">
                                            <?= e(tanggal_indonesia($b['tanggal_upload'])) ?>
                                        </div>
                                        <a href="<?= e(BASE_URL . ltrim($b['bukti_bayar'], '/')) ?>" target="_blank" rel="noopener noreferrer" class="text-decoration-none">
                                            Lihat file
                                        </a>
                                    </div>
                                    <span class="badge rounded-pill text-bg-<?= e(badge_status_pembayaran($b['status_pembayaran'])) ?>">
                                        <?= e($b['status_pembayaran']) ?>
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var btnSalin = document.getElementById('btn-salin-rekening');
    if (!btnSalin) return;

    btnSalin.addEventListener('click', function () {
        var nomor = btnSalin.getAttribute('data-rekening') || '';
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(nomor).then(function () {
                btnSalin.textContent = 'Tersalin';
                if (typeof tampilToast === 'function') {
                    tampilToast('Nomor rekening disalin: ' + nomor);
                }
                setTimeout(function () {
                    btnSalin.textContent = 'Salin';
                }, 1500);
            }).catch(function () {
                tampilToast('Nomor rekening: ' + nomor);
            });
        } else if (typeof tampilToast === 'function') {
            tampilToast('Nomor rekening: ' + nomor);
        }
    });
});
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
