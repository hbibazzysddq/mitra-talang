<?php
// Dashboard Owner Mitra Talang
require_once __DIR__ . '/../config/app.php';
cek_role('Owner');

$db = koneksi();

$qProduk = mysqli_query($db, 'SELECT COUNT(*) AS total FROM produk WHERE aktif = 1');
$rProduk = $qProduk ? mysqli_fetch_assoc($qProduk) : null;
$totalProduk = $rProduk ? (int) $rProduk['total'] : 0;

$qKategori = mysqli_query($db, 'SELECT COUNT(*) AS total FROM kategori');
$rKategori = $qKategori ? mysqli_fetch_assoc($qKategori) : null;
$totalKategori = $rKategori ? (int) $rKategori['total'] : 0;

$qNilai = mysqli_query(
    $db,
    'SELECT COALESCE(SUM(COALESCE(s.jumlah, 0) * p.harga), 0) AS total
     FROM produk p
     LEFT JOIN stok s ON s.id_produk = p.id_produk
     WHERE p.aktif = 1'
);
$rNilai = $qNilai ? mysqli_fetch_assoc($qNilai) : null;
$nilaiPersediaan = $rNilai ? (int) $rNilai['total'] : 0;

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

$qAdmin = mysqli_query($db, "SELECT COUNT(*) AS total FROM users WHERE role = 'Admin'");
$rAdmin = $qAdmin ? mysqli_fetch_assoc($qAdmin) : null;
$totalAdmin = $rAdmin ? (int) $rAdmin['total'] : 0;

$qPelanggan = mysqli_query($db, "SELECT COUNT(*) AS total FROM users WHERE role = 'Pelanggan'");
$rPelanggan = $qPelanggan ? mysqli_fetch_assoc($qPelanggan) : null;
$totalPelanggan = $rPelanggan ? (int) $rPelanggan['total'] : 0;

$queryProduk = mysqli_query(
    $db,
    'SELECT p.id_produk, p.nama_produk, p.jenis, p.foto, p.harga, k.nama_kategori,
            COALESCE(s.jumlah, 0) AS jumlah_stok, s.tanggal_update
     FROM produk p
     JOIN kategori k ON k.id_kategori = p.id_kategori
     LEFT JOIN stok s ON s.id_produk = p.id_produk
     WHERE p.aktif = 1
     ORDER BY jumlah_stok ASC, p.nama_produk ASC'
);

$panel_title = 'Dashboard Owner';
$panel_subtitle = 'Pantau kondisi inventaris dan akun pengelola toko.';
$panel_active = 'dashboard';

require_once __DIR__ . '/../includes/header_panel.php';
?>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <p class="stat-label">Produk Aktif</p>
            <div class="stat-value"><?= $totalProduk ?></div>
            <p class="stat-note"><?= $totalKategori ?> kategori</p>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <p class="stat-label">Nilai Persediaan</p>
            <div class="stat-value"><?= e(rupiah($nilaiPersediaan)) ?></div>
            <p class="stat-note">Harga jual &times; stok aktif</p>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <p class="stat-label">Stok Menipis / Habis</p>
            <div class="stat-value">
                <span class="<?= $stokMenipis > 0 ? 'teks-warning' : '' ?>"><?= $stokMenipis ?></span>
                <span class="text-secondary fw-normal">/</span>
                <span class="<?= $stokHabis > 0 ? 'teks-danger' : '' ?>"><?= $stokHabis ?></span>
            </div>
            <p class="stat-note">Stok 1&ndash;10 dan stok 0</p>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <p class="stat-label">Akun Pengelola</p>
            <div class="stat-value"><?= $totalAdmin ?></div>
            <p class="stat-note"><?= $totalPelanggan ?> akun pelanggan terdaftar</p>
        </div>
    </div>
</div>

<div class="panel-card">
    <div class="panel-card-header">
        <h2 class="h5 fw-bold mb-0">Kondisi Stok Produk</h2>
        <a href="<?= e(BASE_URL) ?>katalog.php" class="small fw-semibold text-decoration-none" target="_blank" rel="noopener">Lihat katalog publik</a>
    </div>

    <?php if (!$queryProduk || mysqli_num_rows($queryProduk) == 0): ?>
        <div class="panel-empty">Belum ada produk aktif.</div>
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
                        <th>Terakhir Diperbarui</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($p = mysqli_fetch_assoc($queryProduk)): ?>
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
                            <td data-label="Stok" class="fw-bold"><?= (int) $p['jumlah_stok'] ?></td>
                            <td data-label="Status">
                                <span class="badge-soft badge-soft-<?= e($stokProduk['badge']) ?>"><?= e($stokProduk['label']) ?></span>
                            </td>
                            <td data-label="Terakhir Diperbarui">
                                <?php if (!empty($p['tanggal_update'])): ?>
                                    <?= e(tanggal_indonesia($p['tanggal_update'])) ?>
                                    <span class="text-secondary small"><?= e(date('H.i', strtotime($p['tanggal_update']))) ?> WIB</span>
                                <?php else: ?>
                                    <span class="text-secondary">&mdash;</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer_panel.php'; ?>
