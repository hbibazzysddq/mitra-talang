<?php
// halaman profil usaha Mitra Talang (MTL Pusat)
$active_page = 'profil';
$page_title = 'MTL Pusat - Profil Usaha Mitra Talang';
$page_desc = 'Profil usaha jual beli beras, penggilingan padi (heler), bubuk kopi, dan layanan pelanggan Mitra Talang.';
$page_css = ['assets/css/profil.css'];
$page_js = ['assets/js/profil.js'];

require_once __DIR__ . '/config/app.php';
$site = info_site();
require_once __DIR__ . '/includes/head.php';
require_once __DIR__ . '/includes/navbar.php';

$wa_retur = link_wa('Halo Mitra Talang, saya ingin mengajukan retur atau keluhan terkait pesanan.');
$wa_konsul = link_wa('Halo Mitra Talang, saya ingin bertanya tentang pemesanan beras, jasa heler, atau kopi giling.');
?>

<main class="py-4 pb-5">
    <div class="container">
        <div class="banner-profil rounded-3 overflow-hidden border bg-light mb-4">
            <img src="<?= e(BASE_URL . 'assets/img/banner-profil-mtl.png') ?>" alt="Penggilingan padi Mitra Talang" class="w-100">
        </div>

        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 pb-3 mb-4 border-bottom">
            <div>
                <p class="label-kecil">Profil Usaha</p>
                <h1 class="fw-bold mb-0">MTL Pusat</h1>
            </div>
            <img src="<?= e($site['logo']) ?>" alt="Logo <?= e($site['brand_name']) ?>" class="profil-brand-logo" height="60" style="height: 60px; width: auto; max-width: 100%; object-fit: contain;">
        </div>

        <div class="row g-4">
            <aside class="col-lg-3">
                <nav class="nav flex-lg-column gap-1 profil-sidebar">
                    <a href="#tentang-kami" class="nav-link profil-link aktif">Tentang Kami</a>
                    <a href="#misi-filosofi" class="nav-link profil-link">Misi &amp; Filosofi</a>
                    <a href="#keunggulan" class="nav-link profil-link">Keunggulan</a>
                    <a href="#lokasi-peta" class="nav-link profil-link">Lokasi &amp; Peta</a>
                    <a href="#layanan-pelanggan" class="nav-link profil-link">Layanan Pelanggan</a>
                </nav>
            </aside>

            <div class="col-lg-9 d-flex flex-column gap-5">
                <section id="tentang-kami" class="bagian-profil">
                    <h2 class="h4 fw-bold mb-3">Tentang Kami</h2>
                    <p class="text-secondary mb-0">
                        <?= nl2br(e($site['deskripsi'])) ?>
                    </p>
                </section>

                <section id="misi-filosofi" class="bagian-profil">
                    <h2 class="h4 fw-bold mb-3">Misi &amp; Filosofi</h2>
                    <p class="text-secondary mb-0">
                        Kami menjaga kejujuran takaran, kebersihan hasil gilingan beras tanpa bahan pemutih, dan kesegaran bubuk kopi sangrai. Setiap pesanan dicatat rapi agar transaksi, stok, dan pelayanan pelanggan lebih jelas.
                    </p>
                </section>

                <section id="keunggulan" class="bagian-profil">
                    <h2 class="h4 fw-bold mb-3">Keunggulan</h2>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="card h-100 p-3 kartu-mtl">
                                <span class="badge badge-nomor align-self-start mb-2">01</span>
                                <h3 class="h6 fw-bold mb-2">Penggilingan Padi Sendiri</h3>
                                <p class="small text-secondary mb-0">Kualitas beras dipantau langsung sejak proses penggilingan (heler) hingga siap dikemas.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card h-100 p-3 kartu-mtl">
                                <span class="badge badge-nomor align-self-start mb-2">02</span>
                                <h3 class="h6 fw-bold mb-2">Kopi Giling Segar</h3>
                                <p class="small text-secondary mb-0">Biji kopi disangrai dan digiling rutin supaya aromanya tetap kuat.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card h-100 p-3 kartu-mtl">
                                <span class="badge badge-nomor align-self-start mb-2">03</span>
                                <h3 class="h6 fw-bold mb-2">Stok &amp; Order Jelas</h3>
                                <p class="small text-secondary mb-0">Pelanggan dapat memantau stok dan memesan dengan pembayaran transfer bank yang mudah.</p>
                            </div>
                        </div>
                    </div>
                </section>

                <section id="lokasi-peta" class="bagian-profil">
                    <h2 class="h4 fw-bold mb-3">Lokasi &amp; Kontak</h2>
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <div class="card p-3 h-100 kartu-mtl">
                                <small class="text-uppercase text-secondary fw-bold mb-1">Alamat</small>
                                <strong class="small"><?= e($site['address']) ?></strong>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card p-3 h-100 kartu-mtl">
                                <small class="text-uppercase text-secondary fw-bold mb-1">Jam Operasional</small>
                                <strong class="small"><?= e($site['hours_days']) ?>, <?= e($site['hours_time']) ?></strong>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card p-3 h-100 kartu-mtl">
                                <small class="text-uppercase text-secondary fw-bold mb-1">Kontak</small>
                                <strong class="small"><?= e($site['whatsapp_display']) ?> / <?= e($site['email']) ?></strong>
                            </div>
                        </div>
                    </div>

                    <div class="ratio ratio-16x9 rounded overflow-hidden border bg-light mb-3">
                        <iframe src="<?= e($site['maps_embed_url']) ?>" title="Peta Lokasi Mitra Talang" loading="lazy"></iframe>
                    </div>
                    <a href="<?= e($site['maps_direct_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-dark btn-sm text-uppercase fw-bold">
                        Buka di Google Maps
                    </a>
                </section>

                <section id="layanan-pelanggan" class="bagian-profil">
                    <h2 class="h4 fw-bold mb-3">Layanan Pelanggan</h2>
                    <div class="card p-4 kartu-mtl">
                        <p class="label-kecil">Bantuan Pesanan &amp; Pengajuan Retur</p>
                        <h3 class="h5 fw-bold mb-2">Ada Kendala Pesanan atau Ingin Mengajukan Retur?</h3>
                        <p class="small text-secondary mb-3">
                            Untuk pengajuan retur produk maupun keluhan terkait pesanan yang diterima, pelanggan dapat langsung menghubungi admin Mitra Talang lewat WhatsApp resmi kami agar bisa segera dicek dan ditindaklanjuti.
                        </p>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="<?= e($wa_retur) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-wa fw-bold">
                                Ajukan Retur via WhatsApp
                            </a>
                            <a href="<?= e($wa_konsul) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-dark fw-bold">
                                Tanya Stok &amp; Jasa Heler
                            </a>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>