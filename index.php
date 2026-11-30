<?php
// halaman utama / landing page Mitra Talang
$active_page = 'home';
$page_title = 'Mitra Talang - Pilihan Kebutuhan Dapur';
$page_desc = 'Jual beli beras pilihan, penggilingan padi (heler), dan bubuk kopi giling Mitra Talang.';
$page_css = 'assets/css/home.css';
$page_js = 'assets/js/home.js';

require_once 'config/app.php';
require_once 'includes/head.php';
require_once 'includes/navbar.php';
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
                        <a href="katalog.php" class="btn btn-outline-dark px-4 py-2 text-uppercase fw-bold">LIHAT KATALOG</a>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="rounded-3 overflow-hidden border bg-light">
                        <img src="assets/img/hero-mitra-talang.png" alt="Beras dan bubuk kopi Mitra Talang" class="w-100 hero-img">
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
                <?php foreach ($categories as $kat): ?>
                    <?php if (!empty($kat['tampil_home'])): ?>
                        <div class="col-md-6">
                            <div class="card h-100 kartu-mtl overflow-hidden">
                                <img src="<?= e($kat['image']) ?>" alt="Kategori <?= e($kat['name']) ?>" class="card-img-top kategori-img">
                                <div class="card-body d-flex flex-column p-4">
                                    <h3 class="h5 fw-bold mb-2"><?= e($kat['name']) ?></h3>
                                    <p class="text-secondary small flex-grow-1 mb-3"><?= e($kat['description']) ?></p>
                                    <div>
                                        <a href="katalog.php?kategori=<?= e($kat['slug']) ?>" class="btn btn-outline-dark btn-sm px-3 text-uppercase fw-bold">DETAIL</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- bagian produk unggulan -->
    <section class="pb-5 pt-2" id="produk-unggulan">
        <div class="container">
            <h2 class="h4 fw-bold mb-4">Produk Unggulan</h2>
            <div class="row g-4">
                <?php foreach ($products as $p): ?>
                    <?php if (!empty($p['unggulan'])): ?>
                        <div class="col-md-6">
                            <div class="card h-100 p-3 kartu-mtl">
                                <div class="rounded overflow-hidden border mb-3 bg-light">
                                    <img src="<?= e($p['image']) ?>" alt="<?= e($p['name']) ?>" class="w-100 unggulan-img">
                                </div>
                                <div class="card-body d-flex flex-column p-1">
                                    <p class="label-kecil"><?= e($p['category_label']) ?></p>
                                    <h3 class="h5 fw-bold mb-2"><?= e($p['name']) ?></h3>
                                    <p class="text-secondary small flex-grow-1 mb-3"><?= e($p['short_desc']) ?></p>
                                    <div class="d-flex justify-content-between align-items-center border-top pt-3 mb-3">
                                        <strong class="fs-5"><?= e(rupiah($p['price'])) ?></strong>
                                        <span class="small text-secondary"><?= e($p['unit']) ?> &bull; Stok <?= (int) $p['stock'] ?></span>
                                    </div>
                                    <button
                                        type="button"
                                        class="btn btn-dark w-100 text-uppercase fw-bold"
                                        data-id="<?= (int) $p['id'] ?>"
                                        data-nama="<?= e($p['name']) ?>"
                                        data-harga="<?= (int) $p['price'] ?>"
                                        data-satuan="<?= e($p['unit']) ?>"
                                        data-gambar="<?= e($p['image']) ?>"
                                        onclick="beliProdukHome(this)"
                                    >
                                        BELI
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<?php require_once 'includes/footer.php'; ?>