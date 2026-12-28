<?php
// Dashboard Admin Mitra Talang
require_once __DIR__ . '/../config/app.php';
cek_role('Admin');

$db = koneksi();

$qProduk = mysqli_query($db, 'SELECT COUNT(*) AS total FROM produk WHERE aktif = 1');
$rProduk = $qProduk ? mysqli_fetch_assoc($qProduk) : null;
$totalProduk = $rProduk ? (int) $rProduk['total'] : 0;

$qKategori = mysqli_query($db, 'SELECT COUNT(*) AS total FROM kategori');
$rKategori = $qKategori ? mysqli_fetch_assoc($qKategori) : null;
$totalKategori = $rKategori ? (int) $rKategori['total'] : 0;

$qHabis = mysqli_query(
    $db,
    'SELECT COUNT(*) AS total FROM produk p
     LEFT JOIN stok s ON s.id_produk = p.id_produk
     WHERE p.aktif = 1 AND COALESCE(s.jumlah, 0) = 0'
);
$rHabis = $qHabis ? mysqli_fetch_assoc($qHabis) : null;
$stokHabis = $rHabis ? (int) $rHabis['total'] : 0;

$qMenipis = mysqli_query(
    $db,
    'SELECT COUNT(*) AS total FROM produk p
     LEFT JOIN stok s ON s.id_produk = p.id_produk
     WHERE p.aktif = 1 AND COALESCE(s.jumlah, 0) BETWEEN 1 AND 10'
);
$rMenipis = $qMenipis ? mysqli_fetch_assoc($qMenipis) : null;
$stokMenipis = $rMenipis ? (int) $rMenipis['total'] : 0;

$qPelanggan = mysqli_query($db, "SELECT COUNT(*) AS total FROM users WHERE role = 'Pelanggan'");
$rPelanggan = $qPelanggan ? mysqli_fetch_assoc($qPelanggan) : null;
$totalPelanggan = $rPelanggan ? (int) $rPelanggan['total'] : 0;

$qBayarMenunggu = mysqli_query($db, "SELECT COUNT(*) AS total FROM pembayaran WHERE status_pembayaran = 'Menunggu Verifikasi'");
$rBayarMenunggu = $qBayarMenunggu ? mysqli_fetch_assoc($qBayarMenunggu) : null;
$bayarMenunggu = $rBayarMenunggu ? (int) $rBayarMenunggu['total'] : 0;

$qPesananAktif = mysqli_query($db, "SELECT COUNT(*) AS total FROM pesanan WHERE status_pesanan IN ('Menunggu Pembayaran', 'Diproses', 'Dikirim')");
$rPesananAktif = $qPesananAktif ? mysqli_fetch_assoc($qPesananAktif) : null;
$pesananAktif = $rPesananAktif ? (int) $rPesananAktif['total'] : 0;

$qPesananDiproses = mysqli_query($db, "SELECT COUNT(*) AS total FROM pesanan WHERE status_pesanan = 'Diproses'");
$rPesananDiproses = $qPesananDiproses ? mysqli_fetch_assoc($qPesananDiproses) : null;
$pesananDiproses = $rPesananDiproses ? (int) $rPesananDiproses['total'] : 0;

$queryTerbaru = mysqli_query(
    $db,
    'SELECT p.*, k.nama_kategori, COALESCE(s.jumlah, 0) AS jumlah_stok
     FROM produk p
     JOIN kategori k ON k.id_kategori = p.id_kategori
     LEFT JOIN stok s ON s.id_produk = p.id_produk
     WHERE p.aktif = 1
     ORDER BY p.id_produk DESC
     LIMIT 8'
);

$queryPerhatian = mysqli_query(
    $db,
    'SELECT p.id_produk, p.nama_produk, p.jenis, COALESCE(s.jumlah, 0) AS jumlah_stok
     FROM produk p
     LEFT JOIN stok s ON s.id_produk = p.id_produk
     WHERE p.aktif = 1 AND COALESCE(s.jumlah, 0) <= 10
     ORDER BY jumlah_stok ASC, p.nama_produk ASC
     LIMIT 5'
);

$panel_title = 'Dashboard Admin';
$panel_subtitle = 'Ringkasan inventaris dan aktivitas operasional toko.';
$panel_active = 'dashboard';
$panel_actions = '<a href="' . e(BASE_URL) . 'admin/produk/index.php?view=input" class="btn btn-dark btn-sm text-uppercase fw-bold">Tambah Produk</a>'
    . '<a href="' . e(BASE_URL) . 'admin/stok/index.php" class="btn btn-outline-dark btn-sm text-uppercase fw-bold">Kelola Stok</a>';

require_once __DIR__ . '/../includes/header_panel.php';
?>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <p class="stat-label">Produk Aktif</p>
            <div class="stat-value"><?= $totalProduk ?></div>
            <p class="stat-note"><?= $totalKategori ?> kategori terdaftar</p>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <p class="stat-label">Stok Menipis</p>
            <div class="stat-value <?= $stokMenipis > 0 ? 'teks-warning' : 'teks-success' ?>"><?= $stokMenipis ?></div>
            <p class="stat-note">Produk dengan stok 1&ndash;10</p>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <p class="stat-label">Stok Habis</p>
            <div class="stat-value <?= $stokHabis > 0 ? 'teks-danger' : 'teks-success' ?>"><?= $stokHabis ?></div>
            <p class="stat-note">Perlu segera ditambah</p>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <p class="stat-label">Pelanggan Terdaftar</p>
            <div class="stat-value"><?= $totalPelanggan ?></div>
            <p class="stat-note">Akun dengan role Pelanggan</p>
        </div>
    </div>
</div>

<div class="panel-card">
    <div class="panel-card-header">
        <h2 class="h5 fw-bold mb-0">Produk Terbaru</h2>
        <a href="<?= e(BASE_URL) ?>admin/produk/index.php" class="small fw-semibold text-decoration-none">Lihat semua produk</a>
    </div>

    <?php if (!$queryTerbaru || mysqli_num_rows($queryTerbaru) == 0): ?>
        <div class="panel-empty">
            <p class="mb-3">Belum ada produk aktif.</p>
            <a href="<?= e(BASE_URL) ?>admin/produk/index.php?view=input" class="btn btn-dark btn-sm text-uppercase fw-bold">Tambah Produk</a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="tabel-panel">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($p = mysqli_fetch_assoc($queryTerbaru)): ?>
                        <?php $stokProduk = stok_info($p['jumlah_stok']); ?>
                        <tr>
                            <td data-label="Produk">
                                <div class="d-flex align-items-center gap-2">
                                    <img src="<?= e(produk_foto($p['foto'], $p['nama_kategori'])) ?>" alt="<?= e($p['nama_produk']) ?>" class="thumb-produk">
                                    <div>
                                        <div class="fw-semibold"><?= e($p['nama_produk']) ?></div>
                                        <div class="small text-secondary"><?= e(!empty($p['jenis']) ? $p['jenis'] : '-') ?></div>
                                    </div>
                                </div>
                            </td>
                            <td data-label="Kategori"><?= e($p['nama_kategori']) ?></td>
                            <td data-label="Harga"><?= e(rupiah($p['harga'])) ?></td>
                            <td data-label="Stok"><?= (int) $p['jumlah_stok'] ?></td>
                            <td data-label="Status">
                                <span class="badge-soft badge-soft-<?= e($stokProduk['badge']) ?>"><?= e($stokProduk['label']) ?></span>
                            </td>
                            <td data-label="Aksi">
                                <div class="panel-actions justify-content-end">
                                    <a href="<?= e(BASE_URL) ?>admin/produk/index.php?view=edit&id=<?= (int) $p['id_produk'] ?>" class="btn btn-outline-dark btn-sm">Edit</a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<div class="row g-3 mt-1">
    <div class="col-md-6">
        <div class="panel-card h-100">
            <div class="panel-card-header">
                <h2 class="h5 fw-bold mb-0">Pintasan</h2>
            </div>
            <div class="panel-card-body d-flex flex-column gap-2">
                <a href="<?= e(BASE_URL) ?>admin/kategori/index.php" class="btn btn-outline-dark text-start">Kelola kategori produk</a>
                <a href="<?= e(BASE_URL) ?>admin/produk/index.php" class="btn btn-outline-dark text-start">Kelola data produk</a>
                <a href="<?= e(BASE_URL) ?>admin/stok/index.php" class="btn btn-outline-dark text-start">Perbarui jumlah stok</a>
                <a href="<?= e(BASE_URL) ?>admin/pembayaran/index.php" class="btn btn-outline-dark d-flex justify-content-between align-items-center text-start">
                    <span>Verifikasi pembayaran masuk</span>
                    <?php if ($bayarMenunggu > 0): ?>
                        <span class="badge-soft badge-soft-warning"><?= $bayarMenunggu ?></span>
                    <?php endif; ?>
                </a>
                <a href="<?= e(BASE_URL) ?>admin/pesanan/index.php" class="btn btn-outline-dark d-flex justify-content-between align-items-center text-start">
                    <span>Kelola &amp; cetak pesanan</span>
                    <?php if ($pesananAktif > 0): ?>
                        <span class="badge-soft badge-soft-info"><?= $pesananAktif ?></span>
                    <?php endif; ?>
                </a>
                <a href="<?= e(BASE_URL) ?>admin/pengiriman/index.php" class="btn btn-outline-dark d-flex justify-content-between align-items-center text-start">
                    <span>Input resi pengiriman</span>
                    <?php if ($pesananDiproses > 0): ?>
                        <span class="badge-soft badge-soft-warning"><?= $pesananDiproses ?></span>
                    <?php endif; ?>
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="panel-card h-100">
            <div class="panel-card-header">
                <h2 class="h5 fw-bold mb-0">Stok Perlu Perhatian</h2>
                <a href="<?= e(BASE_URL) ?>admin/stok/index.php" class="small fw-semibold text-decoration-none">Kelola stok</a>
            </div>
            <div class="panel-card-body">
                <?php if (!$queryPerhatian || mysqli_num_rows($queryPerhatian) == 0): ?>
                    <p class="small text-secondary mb-0">Semua stok produk berada di atas 10 unit.</p>
                <?php else: ?>
                    <div class="d-flex flex-column gap-3">
                        <?php while ($sp = mysqli_fetch_assoc($queryPerhatian)): ?>
                            <?php $infoStok = stok_info($sp['jumlah_stok']); ?>
                            <div class="d-flex align-items-center justify-content-between gap-3">
                                <div>
                                    <div class="fw-semibold"><?= e($sp['nama_produk']) ?></div>
                                    <div class="small text-secondary"><?= e(!empty($sp['jenis']) ? $sp['jenis'] : '-') ?></div>
                                </div>
                                <span class="badge-soft badge-soft-<?= e($infoStok['badge']) ?>"><?= e($infoStok['label']) ?></span>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer_panel.php'; ?>
