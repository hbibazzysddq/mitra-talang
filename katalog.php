<?php
// halaman katalog produk Mitra Talang
$active_page = 'katalog';
$page_title = 'Katalog Produk - Mitra Talang';
$page_desc = 'Katalog Beras Solok, Beras Sokan, Beras Kuriak, dan Bubuk Kopi Mitra Talang.';
$page_css = 'assets/css/katalog.css';
$page_js = 'assets/js/katalog.js';

require_once 'config/app.php';
require_once 'includes/head.php';
require_once 'includes/navbar.php';

// ambil parameter filter dari URL (GET)
$cari = isset($_GET['q']) ? trim($_GET['q']) : '';
$tab = isset($_GET['tab']) ? trim($_GET['tab']) : '';
$kategori_get = isset($_GET['kategori']) ? trim($_GET['kategori']) : '';

$kat_dipilih = [];
if (isset($_GET['kat']) && is_array($_GET['kat'])) {
    foreach ($_GET['kat'] as $item) {
        if (isset($categories[$item])) {
            $kat_dipilih[] = $item;
        }
    }
}
if ($kategori_get != '' && isset($categories[$kategori_get]) && empty($kat_dipilih)) {
    $kat_dipilih[] = $kategori_get;
}
if (($tab == 'beras' || $tab == 'kopi') && empty($kat_dipilih)) {
    $kat_dipilih[] = $tab;
}

$min_harga = (isset($_GET['min_harga']) && is_numeric($_GET['min_harga'])) ? (int) $_GET['min_harga'] : '';
$max_harga = (isset($_GET['max_harga']) && is_numeric($_GET['max_harga'])) ? (int) $_GET['max_harga'] : '';
$hanya_tersedia = (isset($_GET['tersedia']) && $_GET['tersedia'] == '1');
$hanya_terlaris = ((isset($_GET['terlaris']) && $_GET['terlaris'] == '1') || $tab == 'terlaris');

// proses penyaringan produk
$hasil = [];
foreach ($products as $p) {
    if ($cari != '') {
        $gabungan = strtolower($p['name'] . ' ' . $p['short_desc'] . ' ' . $p['description'] . ' ' . $p['category_label']);
        if (strpos($gabungan, strtolower($cari)) === false) {
            continue;
        }
    }

    if (!empty($kat_dipilih) && !in_array($p['category'], $kat_dipilih)) {
        continue;
    }

    if ($min_harga !== '' && $p['price'] < $min_harga) {
        continue;
    }

    if ($max_harga !== '' && $p['price'] > $max_harga) {
        continue;
    }

    if ($hanya_tersedia && $p['stock'] <= 0) {
        continue;
    }

    if ($hanya_terlaris && empty($p['terlaris'])) {
        continue;
    }

    $hasil[] = $p;
}

$jumlah_semua = count($products);
$jumlah_hasil = count($hasil);

$tab_semua = empty($kat_dipilih) && !$hanya_terlaris;
$tab_beras = ($kat_dipilih == ['beras']) && !$hanya_terlaris;
$tab_kopi = ($kat_dipilih == ['kopi']) && !$hanya_terlaris;
$tab_terlaris = $hanya_terlaris && empty($kat_dipilih);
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
                <form method="GET" action="katalog.php" class="input-group">
                    <?php foreach ($kat_dipilih as $k): ?>
                        <input type="hidden" name="kat[]" value="<?= e($k) ?>">
                    <?php endforeach; ?>
                    <?php if ($min_harga !== ''): ?>
                        <input type="hidden" name="min_harga" value="<?= (int) $min_harga ?>">
                    <?php endif; ?>
                    <?php if ($max_harga !== ''): ?>
                        <input type="hidden" name="max_harga" value="<?= (int) $max_harga ?>">
                    <?php endif; ?>
                    <?php if ($hanya_tersedia): ?>
                        <input type="hidden" name="tersedia" value="1">
                    <?php endif; ?>
                    <?php if ($hanya_terlaris): ?>
                        <input type="hidden" name="terlaris" value="1">
                    <?php endif; ?>

                    <input type="search" name="q" class="form-control" value="<?= e($cari) ?>" placeholder="Cari beras atau bubuk kopi...">
                    <button type="submit" class="btn btn-outline-dark fw-bold px-4">CARI</button>
                </form>
            </div>

            <div class="col-lg-6">
                <div class="d-flex flex-wrap gap-2 justify-content-lg-end tab-cepat">
                    <a href="katalog.php" class="btn btn-sm <?= $tab_semua ? 'aktif' : '' ?>">Semua</a>
                    <a href="katalog.php?kategori=beras" class="btn btn-sm <?= $tab_beras ? 'aktif' : '' ?>">Beras</a>
                    <a href="katalog.php?kategori=kopi" class="btn btn-sm <?= $tab_kopi ? 'aktif' : '' ?>">Bubuk Kopi</a>
                    <a href="katalog.php?terlaris=1" class="btn btn-sm <?= $tab_terlaris ? 'aktif' : '' ?>">Terlaris</a>
                </div>
            </div>
        </div>

        <!-- tombol buka filter di HP -->
        <button
            type="button"
            class="btn btn-outline-dark w-100 d-lg-none mb-3 fw-bold"
            data-bs-toggle="collapse"
            data-bs-target="#filterCollapse"
        >
            Filter Produk
        </button>

        <!-- layout 2 kolom: filter + daftar produk -->
        <div class="row g-4">
            <aside class="col-lg-3">
                <div class="collapse d-lg-block" id="filterCollapse">
                    <div class="card p-3 kartu-mtl">
                        <form method="GET" action="katalog.php">
                            <?php if ($cari != ''): ?>
                                <input type="hidden" name="q" value="<?= e($cari) ?>">
                            <?php endif; ?>

                            <div class="d-flex justify-content-between align-items-center pb-2 mb-3 border-bottom">
                                <h2 class="h6 fw-bold mb-0">FILTER</h2>
                                <a href="katalog.php" class="small fw-semibold text-decoration-none link-reset">Reset</a>
                            </div>

                            <div class="pb-3 mb-3 border-bottom">
                                <p class="small fw-bold text-secondary mb-2">Kategori</p>
                                <?php foreach ($categories as $slug => $kat): ?>
                                    <div class="form-check mb-1">
                                        <input
                                            class="form-check-input"
                                            type="checkbox"
                                            name="kat[]"
                                            value="<?= e($slug) ?>"
                                            id="kat-<?= e($slug) ?>"
                                            <?= in_array($slug, $kat_dipilih) ? 'checked' : '' ?>
                                        >
                                        <label class="form-check-label small" for="kat-<?= e($slug) ?>">
                                            <?= e($kat['name']) ?>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <div class="pb-3 mb-3 border-bottom">
                                <p class="small fw-bold text-secondary mb-2">Rentang Harga (Rp)</p>
                                <input type="number" name="min_harga" min="0" step="5000" placeholder="Harga Min" value="<?= e($min_harga) ?>" class="form-control form-control-sm mb-2">
                                <input type="number" name="max_harga" min="0" step="5000" placeholder="Harga Max" value="<?= e($max_harga) ?>" class="form-control form-control-sm">
                            </div>

                            <div class="pb-3 mb-3 border-bottom">
                                <p class="small fw-bold text-secondary mb-2">Ketersediaan</p>
                                <div class="form-check mb-1">
                                    <input class="form-check-input" type="checkbox" name="tersedia" value="1" id="cek-tersedia" <?= $hanya_tersedia ? 'checked' : '' ?>>
                                    <label class="form-check-label small" for="cek-tersedia">Stok Tersedia</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="terlaris" value="1" id="cek-terlaris" <?= $hanya_terlaris ? 'checked' : '' ?>>
                                    <label class="form-check-label small" for="cek-terlaris">Produk Terlaris</label>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-outline-dark w-100 fw-bold text-uppercase">FILTER</button>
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
                            <a href="katalog.php" class="btn btn-dark btn-sm">Reset Filter</a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="row g-4">
                        <?php foreach ($hasil as $p): ?>
                            <div class="col-md-6">
                                <div class="card h-100 kartu-mtl overflow-hidden">
                                    <div class="position-relative bg-light border-bottom">
                                        <img src="<?= e($p['image']) ?>" alt="<?= e($p['name']) ?>" class="w-100 produk-img">
                                        <?php if ($p['stock'] <= 0): ?>
                                            <span class="badge text-bg-danger badge-produk">Stok Habis</span>
                                        <?php elseif (!empty($p['terlaris'])): ?>
                                            <span class="badge text-bg-dark badge-produk">Terlaris</span>
                                        <?php endif; ?>
                                    </div>

                                    <div class="card-body d-flex flex-column p-3">
                                        <p class="label-kecil"><?= e($p['category_label']) ?></p>
                                        <h3 class="h5 fw-bold mb-2"><?= e($p['name']) ?></h3>
                                        <p class="text-secondary small flex-grow-1 mb-3"><?= e($p['short_desc']) ?></p>

                                        <div class="d-flex justify-content-between align-items-center border-top pt-3 mb-3">
                                            <strong><?= e(rupiah($p['price'])) ?></strong>
                                            <span class="small text-secondary"><?= e($p['unit']) ?> &bull; <?= $p['stock'] > 0 ? 'Stok ' . (int) $p['stock'] : 'Habis' ?></span>
                                        </div>

                                        <button
                                            type="button"
                                            class="btn btn-outline-dark w-100 text-uppercase fw-bold"
                                            data-id="<?= (int) $p['id'] ?>"
                                            data-nama="<?= e($p['name']) ?>"
                                            data-kategori="<?= e($p['category_label']) ?>"
                                            data-harga="<?= (int) $p['price'] ?>"
                                            data-harga-text="<?= e(rupiah($p['price'])) ?>"
                                            data-satuan="<?= e($p['unit']) ?>"
                                            data-stok="<?= (int) $p['stock'] ?>"
                                            data-gambar="<?= e($p['image']) ?>"
                                            data-deskripsi="<?= e($p['description']) ?>"
                                            onclick="bukaDetailProduk(this)"
                                        >
                                            LIHAT
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </div>
</main>

<!-- modal detail produk -->
<div class="modal fade" id="modal-detail" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="detail-nama">Detail Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-4 align-items-start">
                    <div class="col-md-5">
                        <img id="detail-gambar" src="assets/img/produk-beras-ramos.png" alt="Foto produk" class="w-100 rounded border detail-img">
                    </div>
                    <div class="col-md-7">
                        <p class="label-kecil" id="detail-kategori">Kategori</p>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <strong class="fs-4" id="detail-harga">Rp 0</strong>
                            <span id="detail-stok" class="badge rounded-pill text-bg-success">Tersedia</span>
                        </div>
                        <p class="small text-secondary mb-2" id="detail-satuan">Kemasan: -</p>
                        <p class="small text-secondary mb-3" id="detail-deskripsi">Deskripsi produk.</p>

                        <div class="d-flex justify-content-between align-items-center border-top pt-3 mb-3 fw-semibold">
                            <span>Jumlah</span>
                            <div class="qty-box">
                                <button type="button" onclick="ubahQtyDetail(-1)">-</button>
                                <span id="detail-qty">1</span>
                                <button type="button" onclick="ubahQtyDetail(1)">+</button>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-dark text-uppercase fw-bold" id="detail-btn-tambah" onclick="tambahDariDetail()">
                                Tambah ke Keranjang
                            </button>
                            <a
                                href="<?= e(link_wa()) ?>"
                                data-wa-base="<?= e(link_wa()) ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn btn-wa fw-bold"
                                id="detail-wa"
                            >
                                Tanya via WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?><?php
// halaman katalog produk Mitra Talang
$active_page = 'katalog';
$page_title = 'Katalog Produk - Mitra Talang';
$page_desc = 'Katalog Beras Solok, Beras Sokan, Beras Kuriak, dan Bubuk Kopi Mitra Talang.';
$page_css = 'assets/css/katalog.css';
$page_js = 'assets/js/katalog.js';

require_once 'config/app.php';
require_once 'includes/head.php';
require_once 'includes/navbar.php';

// ambil parameter filter dari URL (GET)
$cari = isset($_GET['q']) ? trim($_GET['q']) : '';
$tab = isset($_GET['tab']) ? trim($_GET['tab']) : '';
$kategori_get = isset($_GET['kategori']) ? trim($_GET['kategori']) : '';

$kat_dipilih = [];
if (isset($_GET['kat']) && is_array($_GET['kat'])) {
    foreach ($_GET['kat'] as $item) {
        if (isset($categories[$item])) {
            $kat_dipilih[] = $item;
        }
    }
}
if ($kategori_get != '' && isset($categories[$kategori_get]) && empty($kat_dipilih)) {
    $kat_dipilih[] = $kategori_get;
}
if (($tab == 'beras' || $tab == 'kopi') && empty($kat_dipilih)) {
    $kat_dipilih[] = $tab;
}

$min_harga = (isset($_GET['min_harga']) && is_numeric($_GET['min_harga'])) ? (int) $_GET['min_harga'] : '';
$max_harga = (isset($_GET['max_harga']) && is_numeric($_GET['max_harga'])) ? (int) $_GET['max_harga'] : '';
$hanya_tersedia = (isset($_GET['tersedia']) && $_GET['tersedia'] == '1');
$hanya_terlaris = ((isset($_GET['terlaris']) && $_GET['terlaris'] == '1') || $tab == 'terlaris');

// proses penyaringan produk
$hasil = [];
foreach ($products as $p) {
    if ($cari != '') {
        $gabungan = strtolower($p['name'] . ' ' . $p['short_desc'] . ' ' . $p['description'] . ' ' . $p['category_label']);
        if (strpos($gabungan, strtolower($cari)) === false) {
            continue;
        }
    }

    if (!empty($kat_dipilih) && !in_array($p['category'], $kat_dipilih)) {
        continue;
    }

    if ($min_harga !== '' && $p['price'] < $min_harga) {
        continue;
    }

    if ($max_harga !== '' && $p['price'] > $max_harga) {
        continue;
    }

    if ($hanya_tersedia && $p['stock'] <= 0) {
        continue;
    }

    if ($hanya_terlaris && empty($p['terlaris'])) {
        continue;
    }

    $hasil[] = $p;
}

$jumlah_semua = count($products);
$jumlah_hasil = count($hasil);

$tab_semua = empty($kat_dipilih) && !$hanya_terlaris;
$tab_beras = ($kat_dipilih == ['beras']) && !$hanya_terlaris;
$tab_kopi = ($kat_dipilih == ['kopi']) && !$hanya_terlaris;
$tab_terlaris = $hanya_terlaris && empty($kat_dipilih);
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
                <form method="GET" action="katalog.php" class="input-group">
                    <?php foreach ($kat_dipilih as $k): ?>
                        <input type="hidden" name="kat[]" value="<?= e($k) ?>">
                    <?php endforeach; ?>
                    <?php if ($min_harga !== ''): ?>
                        <input type="hidden" name="min_harga" value="<?= (int) $min_harga ?>">
                    <?php endif; ?>
                    <?php if ($max_harga !== ''): ?>
                        <input type="hidden" name="max_harga" value="<?= (int) $max_harga ?>">
                    <?php endif; ?>
                    <?php if ($hanya_tersedia): ?>
                        <input type="hidden" name="tersedia" value="1">
                    <?php endif; ?>
                    <?php if ($hanya_terlaris): ?>
                        <input type="hidden" name="terlaris" value="1">
                    <?php endif; ?>

                    <input type="search" name="q" class="form-control" value="<?= e($cari) ?>" placeholder="Cari beras atau bubuk kopi...">
                    <button type="submit" class="btn btn-outline-dark fw-bold px-4">CARI</button>
                </form>
            </div>

            <div class="col-lg-6">
                <div class="d-flex flex-wrap gap-2 justify-content-lg-end tab-cepat">
                    <a href="katalog.php" class="btn btn-sm <?= $tab_semua ? 'aktif' : '' ?>">Semua</a>
                    <a href="katalog.php?kategori=beras" class="btn btn-sm <?= $tab_beras ? 'aktif' : '' ?>">Beras</a>
                    <a href="katalog.php?kategori=kopi" class="btn btn-sm <?= $tab_kopi ? 'aktif' : '' ?>">Bubuk Kopi</a>
                    <a href="katalog.php?terlaris=1" class="btn btn-sm <?= $tab_terlaris ? 'aktif' : '' ?>">Terlaris</a>
                </div>
            </div>
        </div>

        <!-- tombol buka filter di HP -->
        <button
            type="button"
            class="btn btn-outline-dark w-100 d-lg-none mb-3 fw-bold"
            data-bs-toggle="collapse"
            data-bs-target="#filterCollapse"
        >
            Filter Produk
        </button>

        <!-- layout 2 kolom: filter + daftar produk -->
        <div class="row g-4">
            <aside class="col-lg-3">
                <div class="collapse d-lg-block" id="filterCollapse">
                    <div class="card p-3 kartu-mtl">
                        <form method="GET" action="katalog.php">
                            <?php if ($cari != ''): ?>
                                <input type="hidden" name="q" value="<?= e($cari) ?>">
                            <?php endif; ?>

                            <div class="d-flex justify-content-between align-items-center pb-2 mb-3 border-bottom">
                                <h2 class="h6 fw-bold mb-0">FILTER</h2>
                                <a href="katalog.php" class="small fw-semibold text-decoration-none link-reset">Reset</a>
                            </div>

                            <div class="pb-3 mb-3 border-bottom">
                                <p class="small fw-bold text-secondary mb-2">Kategori</p>
                                <?php foreach ($categories as $slug => $kat): ?>
                                    <div class="form-check mb-1">
                                        <input
                                            class="form-check-input"
                                            type="checkbox"
                                            name="kat[]"
                                            value="<?= e($slug) ?>"
                                            id="kat-<?= e($slug) ?>"
                                            <?= in_array($slug, $kat_dipilih) ? 'checked' : '' ?>
                                        >
                                        <label class="form-check-label small" for="kat-<?= e($slug) ?>">
                                            <?= e($kat['name']) ?>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <div class="pb-3 mb-3 border-bottom">
                                <p class="small fw-bold text-secondary mb-2">Rentang Harga (Rp)</p>
                                <input type="number" name="min_harga" min="0" step="5000" placeholder="Harga Min" value="<?= e($min_harga) ?>" class="form-control form-control-sm mb-2">
                                <input type="number" name="max_harga" min="0" step="5000" placeholder="Harga Max" value="<?= e($max_harga) ?>" class="form-control form-control-sm">
                            </div>

                            <div class="pb-3 mb-3 border-bottom">
                                <p class="small fw-bold text-secondary mb-2">Ketersediaan</p>
                                <div class="form-check mb-1">
                                    <input class="form-check-input" type="checkbox" name="tersedia" value="1" id="cek-tersedia" <?= $hanya_tersedia ? 'checked' : '' ?>>
                                    <label class="form-check-label small" for="cek-tersedia">Stok Tersedia</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="terlaris" value="1" id="cek-terlaris" <?= $hanya_terlaris ? 'checked' : '' ?>>
                                    <label class="form-check-label small" for="cek-terlaris">Produk Terlaris</label>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-outline-dark w-100 fw-bold text-uppercase">FILTER</button>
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
                            <a href="katalog.php" class="btn btn-dark btn-sm">Reset Filter</a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="row g-4">
                        <?php foreach ($hasil as $p): ?>
                            <div class="col-md-6">
                                <div class="card h-100 kartu-mtl overflow-hidden">
                                    <div class="position-relative bg-light border-bottom">
                                        <img src="<?= e($p['image']) ?>" alt="<?= e($p['name']) ?>" class="w-100 produk-img">
                                        <?php if ($p['stock'] <= 0): ?>
                                            <span class="badge text-bg-danger badge-produk">Stok Habis</span>
                                        <?php elseif (!empty($p['terlaris'])): ?>
                                            <span class="badge text-bg-dark badge-produk">Terlaris</span>
                                        <?php endif; ?>
                                    </div>

                                    <div class="card-body d-flex flex-column p-3">
                                        <p class="label-kecil"><?= e($p['category_label']) ?></p>
                                        <h3 class="h5 fw-bold mb-2"><?= e($p['name']) ?></h3>
                                        <p class="text-secondary small flex-grow-1 mb-3"><?= e($p['short_desc']) ?></p>

                                        <div class="d-flex justify-content-between align-items-center border-top pt-3 mb-3">
                                            <strong><?= e(rupiah($p['price'])) ?></strong>
                                            <span class="small text-secondary"><?= e($p['unit']) ?> &bull; <?= $p['stock'] > 0 ? 'Stok ' . (int) $p['stock'] : 'Habis' ?></span>
                                        </div>

                                        <button
                                            type="button"
                                            class="btn btn-outline-dark w-100 text-uppercase fw-bold"
                                            data-id="<?= (int) $p['id'] ?>"
                                            data-nama="<?= e($p['name']) ?>"
                                            data-kategori="<?= e($p['category_label']) ?>"
                                            data-harga="<?= (int) $p['price'] ?>"
                                            data-harga-text="<?= e(rupiah($p['price'])) ?>"
                                            data-satuan="<?= e($p['unit']) ?>"
                                            data-stok="<?= (int) $p['stock'] ?>"
                                            data-gambar="<?= e($p['image']) ?>"
                                            data-deskripsi="<?= e($p['description']) ?>"
                                            onclick="bukaDetailProduk(this)"
                                        >
                                            LIHAT
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </div>
</main>

<!-- modal detail produk -->
<div class="modal fade" id="modal-detail" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="detail-nama">Detail Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-4 align-items-start">
                    <div class="col-md-5">
                        <img id="detail-gambar" src="assets/img/produk-beras-ramos.png" alt="Foto produk" class="w-100 rounded border detail-img">
                    </div>
                    <div class="col-md-7">
                        <p class="label-kecil" id="detail-kategori">Kategori</p>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <strong class="fs-4" id="detail-harga">Rp 0</strong>
                            <span id="detail-stok" class="badge rounded-pill text-bg-success">Tersedia</span>
                        </div>
                        <p class="small text-secondary mb-2" id="detail-satuan">Kemasan: -</p>
                        <p class="small text-secondary mb-3" id="detail-deskripsi">Deskripsi produk.</p>

                        <div class="d-flex justify-content-between align-items-center border-top pt-3 mb-3 fw-semibold">
                            <span>Jumlah</span>
                            <div class="qty-box">
                                <button type="button" onclick="ubahQtyDetail(-1)">-</button>
                                <span id="detail-qty">1</span>
                                <button type="button" onclick="ubahQtyDetail(1)">+</button>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-dark text-uppercase fw-bold" id="detail-btn-tambah" onclick="tambahDariDetail()">
                                Tambah ke Keranjang
                            </button>
                            <a
                                href="<?= e(link_wa()) ?>"
                                data-wa-base="<?= e(link_wa()) ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn btn-wa fw-bold"
                                id="detail-wa"
                            >
                                Tanya via WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>