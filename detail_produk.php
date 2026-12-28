<?php
// Halaman detail produk Mitra Talang
$active_page = 'katalog';
$page_css = ['assets/css/katalog.css'];
$page_js = ['assets/js/katalog.js'];

require_once __DIR__ . '/config/app.php';
$db = koneksi();
$site = info_site();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$query = mysqli_query(
    $db,
    "SELECT p.*, k.nama_kategori, COALESCE(s.jumlah, 0) AS jumlah_stok, s.tanggal_update
     FROM produk p
     JOIN kategori k ON k.id_kategori = p.id_kategori
     LEFT JOIN stok s ON s.id_produk = p.id_produk
     WHERE p.id_produk = $id AND p.aktif = 1
     LIMIT 1"
);
$produk = $query ? mysqli_fetch_assoc($query) : null;

if (!$produk) {
    http_response_code(404);
    $page_title = 'Produk Tidak Ditemukan - Mitra Talang';
    require_once __DIR__ . '/includes/head.php';
    require_once __DIR__ . '/includes/navbar.php';
    ?>
    <main class="py-5">
        <div class="container">
            <div class="card p-5 text-center kartu-mtl">
                <p class="label-kecil">Katalog Produk</p>
                <h1 class="h3 fw-bold">Produk tidak ditemukan</h1>
                <p class="text-secondary mb-3">Produk yang Anda cari tidak tersedia atau sudah tidak dijual.</p>
                <div>
                    <a href="<?= e(BASE_URL) ?>katalog.php" class="btn btn-dark text-uppercase fw-bold">KEMBALI KE KATALOG</a>
                </div>
            </div>
        </div>
    </main>
    <?php
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$page_title = $produk['nama_produk'] . ' - Mitra Talang';
$page_desc = ringkas($produk['deskripsi'], 150);

$stokProduk = stok_info($produk['jumlah_stok']);
$gambarProduk = produk_foto($produk['foto'], $produk['nama_kategori']);
$satuan = !empty($produk['jenis']) ? $produk['jenis'] : '-';
$kelasBadgeStok = 'text-bg-' . $stokProduk['badge'];

require_once __DIR__ . '/includes/head.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<main class="py-4 pb-5">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="<?= e(BASE_URL) ?>index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="<?= e(BASE_URL) ?>katalog.php">Katalog</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= e($produk['nama_produk']) ?></li>
            </ol>
        </nav>

        <div class="row g-4 g-lg-5 align-items-start">
            <div class="col-md-6">
                <div class="rounded-3 overflow-hidden border bg-light detail-galeri">
                    <img src="<?= e($gambarProduk) ?>" alt="<?= e($produk['nama_produk']) ?>" class="w-100">
                </div>
            </div>

            <div class="col-md-6">
                <p class="label-kecil"><?= e($produk['nama_kategori']) ?></p>
                <h1 class="h2 fw-bold mb-3"><?= e($produk['nama_produk']) ?></h1>

                <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
                    <strong class="fs-3"><?= e(rupiah($produk['harga'])) ?></strong>
                    <span class="badge rounded-pill <?= e($kelasBadgeStok) ?>"><?= e($stokProduk['label']) ?></span>
                </div>

                <dl class="row small text-secondary mb-4">
                    <dt class="col-sm-4 fw-semibold">Kategori</dt>
                    <dd class="col-sm-8"><?= e($produk['nama_kategori']) ?></dd>

                    <dt class="col-sm-4 fw-semibold">Jenis / Kemasan</dt>
                    <dd class="col-sm-8"><?= e($satuan) ?></dd>

                    <?php if (!empty($produk['tanggal_update'])): ?>
                        <dt class="col-sm-4 fw-semibold">Stok Diperbarui</dt>
                        <dd class="col-sm-8 mb-0"><?= e(tanggal_indonesia($produk['tanggal_update'])) ?></dd>
                    <?php endif; ?>
                </dl>

                <p class="text-secondary mb-4"><?= nl2br(e(isset($produk['deskripsi']) ? $produk['deskripsi'] : '')) ?></p>

                <div
                    id="detail-produk-data"
                    data-id="<?= (int) $produk['id_produk'] ?>"
                    data-nama="<?= e($produk['nama_produk']) ?>"
                    data-harga="<?= (int) $produk['harga'] ?>"
                    data-satuan="<?= e($satuan) ?>"
                    data-stok="<?= (int) $produk['jumlah_stok'] ?>"
                    data-gambar="<?= e($gambarProduk) ?>"
                ></div>

                <form method="post" action="<?= e(BASE_URL) ?>pelanggan/keranjang/proses.php?proses=tambah">
                    <input type="hidden" name="id_produk" value="<?= (int) $produk['id_produk'] ?>">
                    <input type="hidden" name="jumlah" id="detail-qty-input" value="1">

                    <?php if ((int) $produk['jumlah_stok'] > 0): ?>
                        <div class="d-flex justify-content-between align-items-center border-top border-bottom py-3 mb-4">
                            <span class="fw-semibold">Jumlah</span>
                            <div class="qty-box">
                                <button type="button" onclick="ubahQtyKatalog(-1)" aria-label="Kurangi jumlah">-</button>
                                <span id="detail-qty">1</span>
                                <button type="button" onclick="ubahQtyKatalog(1)" aria-label="Tambah jumlah">+</button>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="d-grid gap-2">
                        <button
                            type="submit"
                            class="btn btn-dark btn-lg text-uppercase fw-bold"
                            <?= (int) $produk['jumlah_stok'] > 0 ? '' : 'disabled' ?>
                        >
                            <?= (int) $produk['jumlah_stok'] > 0 ? 'BELI' : 'STOK HABIS' ?>
                        </button>
                        <a
                            href="<?= e(link_wa('Halo Mitra Talang, saya ingin bertanya tentang produk ' . $produk['nama_produk'] . '.')) ?>"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="btn btn-wa fw-bold"
                        >
                            Tanya via WhatsApp
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
