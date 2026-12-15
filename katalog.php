<?php
// Halaman katalog produk Mitra Talang (pencarian & filter dari database)
$active_page = 'katalog';
$page_title = 'Katalog Produk - Mitra Talang';
$page_desc = 'Katalog Beras Solok, Beras Sokan, Beras Kuriak, dan Bubuk Kopi Mitra Talang.';
$page_css = ['assets/css/katalog.css'];
$page_js = [];

require_once __DIR__ . '/config/app.php';
$db = koneksi();
$site = info_site();

$kategoriList = [];
$queryKategori = mysqli_query(
    $db,
    'SELECT k.*, COUNT(p.id_produk) AS jumlah_produk
     FROM kategori k
     LEFT JOIN produk p ON p.id_kategori = k.id_kategori AND p.aktif = 1
     GROUP BY k.id_kategori, k.nama_kategori
     ORDER BY k.id_kategori ASC'
);
if ($queryKategori) {
    while ($rowKat = mysqli_fetch_assoc($queryKategori)) {
        $kategoriList[] = $rowKat;
    }
}

$cari = isset($_GET['q']) ? trim($_GET['q']) : '';
$kategori = isset($_GET['kategori']) ? (int) $_GET['kategori'] : 0;
$unggulan = isset($_GET['unggulan']) && $_GET['unggulan'] == '1';

$min_harga = (isset($_GET['min_harga']) && $_GET['min_harga'] !== '' && is_numeric($_GET['min_harga']))
    ? max(0, (int) $_GET['min_harga'])
    : '';
$max_harga = (isset($_GET['max_harga']) && $_GET['max_harga'] !== '' && is_numeric($_GET['max_harga']))
    ? max(0, (int) $_GET['max_harga'])
    : '';
$hanya_tersedia = isset($_GET['tersedia']) && $_GET['tersedia'] == '1';

$sql = 'SELECT p.*, k.nama_kategori, COALESCE(s.jumlah, 0) AS jumlah_stok
        FROM produk p
        JOIN kategori k ON k.id_kategori = p.id_kategori
        LEFT JOIN stok s ON s.id_produk = p.id_produk
        WHERE p.aktif = 1';

if ($cari != '') {
    $cari_esc = mysqli_real_escape_string($db, $cari);
    $sql .= " AND (p.nama_produk LIKE '%$cari_esc%' OR p.deskripsi LIKE '%$cari_esc%' OR p.jenis LIKE '%$cari_esc%' OR k.nama_kategori LIKE '%$cari_esc%')";
}

if ($kategori > 0) {
    $sql .= " AND p.id_kategori = $kategori";
}

if ($min_harga !== '') {
    $sql .= ' AND p.harga >= ' . (int) $min_harga;
}

if ($max_harga !== '') {
    $sql .= ' AND p.harga <= ' . (int) $max_harga;
}

if ($hanya_tersedia) {
    $sql .= ' AND COALESCE(s.jumlah, 0) > 0';
}

if ($unggulan) {
    $sql .= ' AND p.unggulan = 1';
}

$sql .= ' ORDER BY p.unggulan DESC, p.nama_produk ASC';

$hasil = mysqli_query($db, $sql);
$jumlah_hasil = $hasil ? mysqli_num_rows($hasil) : 0;

$qTotal = mysqli_query($db, 'SELECT COUNT(*) AS total FROM produk WHERE aktif = 1');
$rowTotal = $qTotal ? mysqli_fetch_assoc($qTotal) : null;
$jumlah_semua = $rowTotal ? (int) $rowTotal['total'] : 0;

$tab_semua = ($kategori == 0 && !$unggulan && $cari == '');
$tab_unggulan = ($unggulan && $kategori == 0);
$tab_kategori = !$unggulan ? $kategori : 0;

require_once __DIR__ . '/includes/head.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<main class="py-5">
    <div class="container">
        <div class="mb-3">
            <p class="label-kecil">Belanja Produk</p>
            <h1 class="fw-bold">Katalog Produk</h1>
        </div>

        <!-- bar pencarian dan tab cepat -->
        <div class="row g-3 align-items-center mb-4">
            <div class="col-lg-6">
                <form method="GET" action="<?= e(BASE_URL) ?>katalog.php" class="input-group">
                    <?php if ($kategori > 0): ?>
                        <input type="hidden" name="kategori" value="<?= $kategori ?>">
                    <?php endif; ?>
                    <?php if ($min_harga !== ''): ?>
                        <input type="hidden" name="min_harga" value="<?= (int) $min_harga ?>">
                    <?php endif; ?>
                    <?php if ($max_harga !== ''): ?>
                        <input type="hidden" name="max_harga" value="<?= (int) $max_harga ?>">
                    <?php endif; ?>
                    <?php if ($hanya_tersedia): ?>
                        <input type="hidden" name="tersedia" value="1">
                    <?php endif; ?>
                    <?php if ($unggulan): ?>
                        <input type="hidden" name="unggulan" value="1">
                    <?php endif; ?>

                    <input type="search" name="q" class="form-control" value="<?= e($cari) ?>" placeholder="Cari beras atau bubuk kopi..." aria-label="Cari produk">
                    <button type="submit" class="btn btn-outline-dark fw-bold px-4">CARI</button>
                </form>
            </div>

            <div class="col-lg-6">
                <div class="d-flex flex-wrap gap-2 justify-content-lg-end tab-cepat">
                    <a href="<?= e(BASE_URL) ?>katalog.php" class="btn btn-sm <?= $tab_semua ? 'aktif' : '' ?>">Semua</a>
                    <?php foreach ($kategoriList as $kat): ?>
                        <a href="<?= e(BASE_URL) ?>katalog.php?kategori=<?= (int) $kat['id_kategori'] ?>" class="btn btn-sm <?= $tab_kategori == (int) $kat['id_kategori'] ? 'aktif' : '' ?>">
                            <?= e($kat['nama_kategori']) ?>
                        </a>
                    <?php endforeach; ?>
                    <a href="<?= e(BASE_URL) ?>katalog.php?unggulan=1" class="btn btn-sm <?= $tab_unggulan ? 'aktif' : '' ?>">Unggulan</a>
                </div>
            </div>
        </div>

        <!-- tombol buka filter di HP -->
        <button
            type="button"
            class="btn btn-outline-dark w-100 d-lg-none mb-3 fw-bold"
            data-bs-toggle="collapse"
            data-bs-target="#filterCollapse"
            aria-controls="filterCollapse"
            aria-expanded="false"
        >
            FILTER PRODUK
        </button>

        <!-- layout 2 kolom: filter + daftar produk -->
        <div class="row g-4">
            <aside class="col-lg-3">
                <div class="collapse d-lg-block" id="filterCollapse">
                    <div class="card p-3 kartu-mtl">
                        <form method="GET" action="<?= e(BASE_URL) ?>katalog.php">
                            <?php if ($cari != ''): ?>
                                <input type="hidden" name="q" value="<?= e($cari) ?>">
                            <?php endif; ?>

                            <div class="d-flex justify-content-between align-items-center pb-2 mb-3 border-bottom">
                                <h2 class="h6 fw-bold mb-0">FILTER</h2>
                                <a href="<?= e(BASE_URL) ?>katalog.php" class="small fw-semibold text-decoration-none link-reset">Reset</a>
                            </div>

                            <div class="pb-3 mb-3 border-bottom">
                                <label for="filter-kategori" class="small fw-bold text-secondary mb-2 d-block">Kategori</label>
                                <select name="kategori" id="filter-kategori" class="form-select form-select-sm">
                                    <option value="">Semua Kategori</option>
                                    <?php foreach ($kategoriList as $kat): ?>
                                        <?php $idKat = (int) $kat['id_kategori']; ?>
                                        <option value="<?= $idKat ?>" <?= $kategori == $idKat ? 'selected' : '' ?>>
                                            <?= e($kat['nama_kategori']) ?> (<?= (int) $kat['jumlah_produk'] ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="pb-3 mb-3 border-bottom">
                                <p class="small fw-bold text-secondary mb-2">Rentang Harga (Rp)</p>
                                <input type="number" name="min_harga" min="0" step="5000" placeholder="Harga Min" value="<?= e($min_harga) ?>" class="form-control form-control-sm mb-2" aria-label="Harga minimal">
                                <input type="number" name="max_harga" min="0" step="5000" placeholder="Harga Max" value="<?= e($max_harga) ?>" class="form-control form-control-sm" aria-label="Harga maksimal">
                            </div>

                            <div class="pb-3 mb-3 border-bottom">
                                <p class="small fw-bold text-secondary mb-2">Ketersediaan</p>
                                <div class="form-check mb-1">
                                    <input class="form-check-input" type="checkbox" name="tersedia" value="1" id="cek-tersedia" <?= $hanya_tersedia ? 'checked' : '' ?>>
                                    <label class="form-check-label small" for="cek-tersedia">Stok Tersedia</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="unggulan" value="1" id="cek-unggulan" <?= $unggulan ? 'checked' : '' ?>>
                                    <label class="form-check-label small" for="cek-unggulan">Produk Unggulan</label>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-dark w-100 fw-bold text-uppercase">FILTER</button>
                        </form>
                    </div>
                </div>
            </aside>

            <section class="col-lg-9">
                <p class="small text-secondary mb-3">
                    Menampilkan <strong><?= $jumlah_hasil ?></strong> dari <strong><?= $jumlah_semua ?></strong> produk
                    <?php if ($cari != ''): ?>
                        untuk pencarian "<strong><?= e($cari) ?></strong>"
                    <?php endif; ?>
                </p>

                <?php if ($jumlah_hasil == 0): ?>
                    <div class="card p-5 text-center kartu-mtl">
                        <h3 class="h5 fw-bold">Produk tidak ditemukan</h3>
                        <p class="text-secondary small mb-3">Coba ubah kata kunci atau reset pilihan filter di samping.</p>
                        <div>
                            <a href="<?= e(BASE_URL) ?>katalog.php" class="btn btn-dark btn-sm text-uppercase fw-bold">RESET FILTER</a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="row g-4">
                        <?php while ($p = mysqli_fetch_assoc($hasil)): ?>
                            <?php
                            $stokProduk = stok_info($p['jumlah_stok']);
                            $gambarProduk = produk_foto($p['foto'], $p['nama_kategori']);
                            $satuan = !empty($p['jenis']) ? $p['jenis'] : '-';
                            ?>
                            <div class="col-md-6">
                                <div class="card h-100 kartu-mtl overflow-hidden">
                                    <div class="position-relative bg-light border-bottom">
                                        <img src="<?= e($gambarProduk) ?>" alt="<?= e($p['nama_produk']) ?>" class="w-100 produk-img" loading="lazy">
                                        <?php if ((int) $p['jumlah_stok'] <= 0): ?>
                                            <span class="badge text-bg-danger badge-produk">Stok Habis</span>
                                        <?php elseif (!empty($p['unggulan'])): ?>
                                            <span class="badge text-bg-dark badge-produk">Unggulan</span>
                                        <?php endif; ?>
                                    </div>

                                    <div class="card-body d-flex flex-column p-3">
                                        <p class="label-kecil"><?= e($p['nama_kategori']) ?></p>
                                        <h3 class="h5 fw-bold mb-2"><?= e($p['nama_produk']) ?></h3>
                                        <p class="text-secondary small flex-grow-1 mb-3"><?= e(ringkas($p['deskripsi'], 100)) ?></p>

                                        <div class="d-flex justify-content-between align-items-center border-top pt-3 mb-3">
                                            <strong><?= e(rupiah($p['harga'])) ?></strong>
                                            <span class="small <?= e($stokProduk['kelas']) ?>"><?= e($satuan) ?> &bull; <?= e($stokProduk['label']) ?></span>
                                        </div>

                                        <a href="<?= e(BASE_URL) ?>detail_produk.php?id=<?= (int) $p['id_produk'] ?>" class="btn btn-outline-dark w-100 text-uppercase fw-bold">
                                            LIHAT
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
