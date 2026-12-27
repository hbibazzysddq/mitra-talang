<?php
// Halaman riwayat belanja pelanggan (US20301 & trigger auto-selesai US20302)
require_once __DIR__ . '/../../config/app.php';
cek_role('Pelanggan');

$db = koneksi();
cek_auto_selesai_pesanan($db);

$id_user = (int) $_SESSION['id_user'];
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'semua';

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

$queryRiwayat = mysqli_query(
    $db,
    "SELECT p.id_pesanan, p.tanggal_pesanan, p.status_pesanan,
            COALESCE(SUM(dp.jumlah * dp.harga_satuan), 0) AS total_tagihan,
            pg.kurir, pg.no_resi, pg.tanggal_kirim, pg.estimasi_hari,
            (SELECT pb.status_pembayaran
             FROM pembayaran pb
             WHERE pb.id_pesanan = p.id_pesanan
             ORDER BY pb.id_pembayaran DESC
             LIMIT 1) AS status_pembayaran
     FROM pesanan p
     LEFT JOIN detail_pesanan dp ON dp.id_pesanan = p.id_pesanan
     LEFT JOIN pengiriman pg ON pg.id_pesanan = p.id_pesanan
     WHERE p.id_pelanggan = $id_user AND $whereSql
     GROUP BY p.id_pesanan, p.tanggal_pesanan, p.status_pesanan,
              pg.kurir, pg.no_resi, pg.tanggal_kirim, pg.estimasi_hari
     ORDER BY p.id_pesanan DESC"
);

$active_page = 'pesanan';
$page_title = 'Riwayat Pesanan - Mitra Talang';
$page_desc = 'Pantau status pesanan, pembayaran, kurir, nomor resi, dan estimasi tiba pesanan Anda.';

require_once __DIR__ . '/../../includes/head.php';
require_once __DIR__ . '/../../includes/navbar.php';
?>

<main class="py-4 pb-5">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="<?= e(BASE_URL) ?>index.php">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Pesanan Saya</li>
            </ol>
        </nav>

        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
            <div>
                <p class="label-kecil mb-1">Riwayat Belanja</p>
                <h1 class="h2 fw-bold mb-0">Pesanan Saya</h1>
            </div>
            <a href="<?= e(BASE_URL) ?>katalog.php" class="btn btn-outline-dark btn-sm text-uppercase fw-bold">Belanja Lagi</a>
        </div>

        <ul class="nav nav-pills gap-1 small mb-4">
            <li class="nav-item"><a class="nav-link py-1 px-3 <?= $filter == 'semua' ? 'active' : '' ?>" href="?filter=semua">Semua</a></li>
            <li class="nav-item"><a class="nav-link py-1 px-3 <?= $filter == 'menunggu' ? 'active' : '' ?>" href="?filter=menunggu">Menunggu Bayar</a></li>
            <li class="nav-item"><a class="nav-link py-1 px-3 <?= $filter == 'diproses' ? 'active' : '' ?>" href="?filter=diproses">Diproses</a></li>
            <li class="nav-item"><a class="nav-link py-1 px-3 <?= $filter == 'dikirim' ? 'active' : '' ?>" href="?filter=dikirim">Dikirim</a></li>
            <li class="nav-item"><a class="nav-link py-1 px-3 <?= $filter == 'selesai' ? 'active' : '' ?>" href="?filter=selesai">Selesai</a></li>
            <li class="nav-item"><a class="nav-link py-1 px-3 <?= $filter == 'dibatalkan' ? 'active' : '' ?>" href="?filter=dibatalkan">Dibatalkan</a></li>
        </ul>

        <?php if (!$queryRiwayat || mysqli_num_rows($queryRiwayat) == 0): ?>
            <div class="card p-5 text-center kartu-mtl">
                <p class="label-kecil">Belum Ada Pesanan</p>
                <h2 class="h4 fw-bold mb-2">Riwayat belanja masih kosong</h2>
                <p class="text-secondary mb-4">
                    <?= $filter == 'semua' ? 'Anda belum pernah membuat pesanan di Mitra Talang.' : 'Tidak ada pesanan pada status ini.' ?>
                </p>
                <div>
                    <a href="<?= e(BASE_URL) ?>katalog.php" class="btn btn-dark px-4 text-uppercase fw-bold">LIHAT KATALOG</a>
                </div>
            </div>
        <?php else: ?>
            <div class="d-flex flex-column gap-3">
                <?php while ($row = mysqli_fetch_assoc($queryRiwayat)): ?>
                    <?php
                    $kode = kode_pesanan($row['id_pesanan']);
                    $statusBayar = !empty($row['status_pembayaran']) ? $row['status_pembayaran'] : 'Belum Unggah';
                    $badgePesanan = badge_status_pesanan($row['status_pesanan']);
                    $badgeBayar = badge_status_pembayaran($statusBayar);
                    ?>
                    <div class="card p-4 kartu-mtl">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 pb-3 mb-3 border-bottom">
                            <div>
                                <div class="fw-bold fs-5"><?= e($kode) ?></div>
                                <div class="small text-secondary"><?= e(tanggal_indonesia($row['tanggal_pesanan'])) ?> <?= e(date('H.i', strtotime($row['tanggal_pesanan']))) ?> WIB</div>
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                <span class="badge rounded-pill text-bg-<?= e($badgeBayar) ?>">Bayar: <?= e($statusBayar) ?></span>
                                <span class="badge rounded-pill text-bg-<?= e($badgePesanan) ?>"><?= e($row['status_pesanan']) ?></span>
                            </div>
                        </div>

                        <div class="row g-3 align-items-center">
                            <div class="col-md-5 small">
                                <div class="text-secondary">Pengiriman</div>
                                <?php if (!empty($row['kurir'])): ?>
                                    <div class="fw-semibold"><?= e($row['kurir']) ?> &bull; Resi: <?= e($row['no_resi']) ?></div>
                                    <div class="text-secondary">Estimasi tiba: <?= e(estimasi_tiba_teks($row['tanggal_kirim'], $row['estimasi_hari'])) ?></div>
                                <?php else: ?>
                                    <div class="text-secondary">Belum dikirim</div>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-3 small">
                                <div class="text-secondary">Total Tagihan</div>
                                <strong class="fs-5 text-dark"><?= e(rupiah($row['total_tagihan'])) ?></strong>
                            </div>

                            <div class="col-md-4 d-flex flex-wrap justify-content-md-end gap-2">
                                <?php if ($row['status_pesanan'] == 'Menunggu Pembayaran' && in_array($statusBayar, ['Belum Unggah', 'Ditolak'])): ?>
                                    <a href="<?= e(BASE_URL) ?>pelanggan/pembayaran/index.php?id=<?= (int) $row['id_pesanan'] ?>" class="btn <?= $statusBayar == 'Ditolak' ? 'btn-danger' : 'btn-dark' ?> btn-sm text-uppercase fw-bold">
                                        <?= $statusBayar == 'Ditolak' ? 'Unggah Ulang' : 'Unggah Bukti' ?>
                                    </a>
                                <?php endif; ?>
                                <a href="<?= e(BASE_URL) ?>pelanggan/pesanan/detail.php?id=<?= (int) $row['id_pesanan'] ?>" class="btn btn-outline-dark btn-sm text-uppercase fw-bold">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
