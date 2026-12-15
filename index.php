<?php
// Halaman utama / landing page Mitra Talang (produk unggulan dari database)
$active_page = 'home';
$page_title = 'Mitra Talang - Pilihan Kebutuhan Dapur';
$page_desc = 'Jual beli beras pilihan, penggilingan padi (heler), dan bubuk kopi giling Mitra Talang.';
$page_css = ['assets/css/home.css'];
$page_js = ['assets/js/home.js'];

require_once __DIR__ . '/config/app.php';
$db = koneksi();
$site = info_site();

$queryKategori = mysqli_query($db, 'SELECT * FROM kategori ORDER BY id_kategori ASC');

$queryUnggulan = mysqli_query(
    $db,
    'SELECT p.*, k.nama_kategori, COALESCE(s.jumlah, 0) AS jumlah_stok
     FROM produk p
     JOIN kategori k ON k.id_kategori = p.id_kategori
     LEFT JOIN stok s ON s.id_produk = p.id_produk
     WHERE p.aktif = 1 AND p.unggulan = 1
     ORDER BY p.id_produk ASC
     LIMIT 4'
);

$deskripsiKategori = [
    'beras' => 'Pilih beras Solok, Sokan, atau Kuriak dari penggilingan Mitra Talang.',
    'bubuk kopi' => 'Bubuk kopi dari biji sangrai yang digiling segar di Mitra Talang.',
];

require_once __DIR__ . '/includes/head.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<main>
    <!-- bagian hero -->
    <section class="bg-white border-bottom py-5">
        <div class="container">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-5">
                    <p class="label-kecil">Beras &bull; Penggilingan Padi (Heler) &bull; Bubuk Kopi</p>
                    <h1 class="fw-bold display-6 mb-3">Pilihan Kebutuhan Dapur</h1>
                    <p class="text-secondary mb-4">
                        Pilih beras Solok, Sokan, atau Kuriak, serta bubuk kopi dari Mitra Talang. Pesan lewat website dan bayar via transfer bank.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="#produk-unggulan" class="btn btn-dark px-4 py-2 text-uppercase fw-bold tombol-hero-beli">BELI</a>
                        <a href="<?= e(BASE_URL) ?>katalog.php" class="btn btn-outline-dark px-4 py-2 text-uppercase fw-bold">LIHAT KATALOG</a>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="rounded-3 overflow-hidden border bg-light">
                        <img src="<?= e(BASE_URL . 'assets/img/hero-mitra-talang.png') ?>" alt="Beras dan bubuk kopi Mitra Talang" class="w-100 hero-img">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- bagian belanja kategori -->
    <section class="py-5">
        <div class="container">
            <h2 class="h4 fw-bold mb-4">Belanja Kategori</h2>
            <div class="row g-4">
                <?php if ($queryKategori): ?>
                    <?php while ($kat = mysqli_fetch_assoc($queryKategori)): ?>
                        <?php
                        $kunciKat = strtolower($kat['nama_kategori']);
                        $descKat = isset($deskripsiKategori[$kunciKat])
                            ? $deskripsiKategori[$kunciKat]
                            : 'Produk ' . $kat['nama_kategori'] . ' pilihan Mitra Talang.';
                        ?>
                        <div class="col-md-6">
                            <div class="card h-100 kartu-mtl overflow-hidden">
                                <img src="<?= e(kategori_gambar($kat['nama_kategori'])) ?>" alt="Kategori <?= e($kat['nama_kategori']) ?>" class="card-img-top kategori-img">
                                <div class="card-body d-flex flex-column p-4">
                                    <h3 class="h5 fw-bold mb-2"><?= e($kat['nama_kategori']) ?></h3>
                                    <p class="text-secondary small flex-grow-1 mb-3"><?= e($descKat) ?></p>
                                    <div>
                                        <a href="<?= e(BASE_URL) ?>katalog.php?kategori=<?= (int) $kat['id_kategori'] ?>" class="btn btn-outline-dark btn-sm px-3 text-uppercase fw-bold">DETAIL</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- bagian produk unggulan -->
    <section class="pb-5 pt-2" id="produk-unggulan">
        <div class="container">
            <h2 class="h4 fw-bold mb-4">Produk Unggulan</h2>

            <?php if (!$queryUnggulan || mysqli_num_rows($queryUnggulan) == 0): ?>
                <div class="card p-5 text-center kartu-mtl">
                    <h3 class="h5 fw-bold">Belum ada produk unggulan</h3>
                    <p class="text-secondary small mb-3">Admin belum menandai produk unggulan. Silakan lihat seluruh katalog produk.</p>
                    <div>
                        <a href="<?= e(BASE_URL) ?>katalog.php" class="btn btn-dark btn-sm text-uppercase fw-bold">LIHAT KATALOG</a>
                    </div>
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php while ($p = mysqli_fetch_assoc($queryUnggulan)): ?>
                        <?php
                        $stokProduk = stok_info($p['jumlah_stok']);
                        $gambarProduk = produk_foto($p['foto'], $p['nama_kategori']);
                        $satuan = !empty($p['jenis']) ? $p['jenis'] : '-';
                        ?>
                        <div class="col-md-6">
                            <div class="card h-100 p-3 kartu-mtl">
                                <div class="rounded overflow-hidden border mb-3 bg-light position-relative">
                                    <img src="<?= e($gambarProduk) ?>" alt="<?= e($p['nama_produk']) ?>" class="w-100 unggulan-img" loading="lazy">
                                </div>
                                <div class="card-body d-flex flex-column p-1">
                                    <p class="label-kecil"><?= e($p['nama_kategori']) ?></p>
                                    <h3 class="h5 fw-bold mb-2"><?= e($p['nama_produk']) ?></h3>
                                    <p class="text-secondary small flex-grow-1 mb-3"><?= e(ringkas($p['deskripsi'], 120)) ?></p>
                                    <div class="d-flex justify-content-between align-items-center border-top pt-3 mb-3">
                                        <strong class="fs-5"><?= e(rupiah($p['harga'])) ?></strong>
                                        <span class="small <?= e($stokProduk['kelas']) ?>"><?= e($satuan) ?> &bull; <?= e($stokProduk['label']) ?></span>
                                    </div>
                                    <button
                                        type="button"
                                        class="btn btn-dark w-100 text-uppercase fw-bold"
                                        data-id="<?= (int) $p['id_produk'] ?>"
                                        data-nama="<?= e($p['nama_produk']) ?>"
                                        data-harga="<?= (int) $p['harga'] ?>"
                                        data-satuan="<?= e($satuan) ?>"
                                        data-gambar="<?= e($gambarProduk) ?>"
                                        <?= $p['jumlah_stok'] > 0 ? 'onclick="beliProdukHome(this)"' : 'disabled' ?>
                                    >
                                        <?= $p['jumlah_stok'] > 0 ? 'BELI' : 'STOK HABIS' ?>
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- bagian profil singkat toko -->
    <section class="py-5 bg-white border-top border-bottom">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <p class="label-kecil">Tentang Mitra Talang</p>
                    <h2 class="h4 fw-bold mb-2">Beras dan kopi segar dari Sigando</h2>
                    <p class="text-secondary mb-0"><?= e($site['deskripsi']) ?></p>
                </div>
                <div class="col-lg-4 d-flex flex-column gap-2">
                    <a href="<?= e(BASE_URL) ?>profil.php" class="btn btn-outline-dark text-uppercase fw-bold">PROFIL USAHA</a>
                    <a href="<?= e(link_wa('Halo Mitra Talang, saya ingin bertanya tentang produk dan layanan toko.')) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-wa fw-bold">
                        Tanya via WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
