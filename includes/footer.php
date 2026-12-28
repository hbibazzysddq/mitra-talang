<?php
// Footer publik dan pemuatan script bersama
$site = info_site();
$wa_retur = link_wa('Halo Mitra Talang, saya ingin bertanya soal pesanan atau pengajuan retur produk.');
?>
<footer class="footer-mtl pt-5 pb-4 mt-auto">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <img src="<?= e($site['logo_icon']) ?>" alt="Logo <?= e($site['brand_name']) ?>" class="brand-logo-footer" width="32" height="32" style="width: 32px; height: 32px; object-fit: contain;">
                    <h6 class="footer-judul text-uppercase fw-bold mb-0"><?= e($site['brand_short']) ?> &mdash; <?= e($site['brand_name']) ?></h6>
                </div>
                <p class="small mb-3"><?= e($site['tagline']) ?></p>
                <div class="d-flex gap-3 small footer-tautan">
                    <a href="<?= e(BASE_URL) ?>index.php">Home</a>
                    <a href="<?= e(BASE_URL) ?>katalog.php">Katalog</a>
                    <a href="<?= e(BASE_URL) ?>profil.php">Profil</a>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <h6 class="footer-judul text-uppercase fw-bold mb-2">Kontak &amp; Retur</h6>
                <p class="small mb-1">Email: <a href="mailto:<?= e($site['email']) ?>"><?= e($site['email']) ?></a></p>
                <p class="small mb-2">WhatsApp: <a href="<?= e($wa_retur) ?>" target="_blank" rel="noopener noreferrer"><?= e($site['whatsapp_display']) ?></a></p>
                <p class="small footer-catatan mb-0">Pengajuan retur atau keluhan barang dilayani langsung lewat WhatsApp Mitra Talang.</p>
            </div>

            <div class="col-md-6 col-lg-3">
                <h6 class="footer-judul text-uppercase fw-bold mb-2">Jam &amp; Alamat</h6>
                <p class="small mb-1"><?= e($site['hours_days']) ?></p>
                <p class="small mb-2"><?= e($site['hours_time']) ?></p>
                <p class="small footer-catatan mb-0"><?= e($site['address']) ?></p>
            </div>
        </div>

        <div class="footer-bawah d-flex flex-wrap justify-content-between gap-2 pt-3 mt-4 small">
            <span>&copy; 2026 <?= e($site['brand_name']) ?> </span>
            <span>Transfer Bank Manual &bull; Retur via WhatsApp</span>
        </div>
    </div>
</footer>

<div class="toast-mtl d-none" id="toast-notif"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(asset_url('assets/js/global.js')) ?>"></script>
<?php if (!empty($page_js)): ?>
    <?php foreach ((array) $page_js as $file): ?>
        <?php if ($file != ''): ?>
            <script src="<?= e(asset_url($file)) ?>"></script>
        <?php endif; ?>
    <?php endforeach; ?>
<?php endif; ?>
</body>
</html>
