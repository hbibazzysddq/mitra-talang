<?php
// footer dan pemanggilan script bootstrap + js lokal
$wa_retur = link_wa('Halo Mitra Talang, saya ingin bertanya soal pesanan atau pengajuan retur produk.');
?>
<footer class="footer-mtl pt-5 pb-4 mt-auto">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <h6 class="text-uppercase fw-bold text-white mb-2"><?= e($site['brand_short']) ?> &mdash; <?= e($site['brand_name']) ?></h6>
                <p class="small mb-3"><?= e($site['tagline']) ?></p>
                <div class="d-flex gap-3 small">
                    <a href="index.php">Home</a>
                    <a href="katalog.php">Katalog</a>
                    <a href="profil.php">Profil</a>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <h6 class="text-uppercase fw-bold text-white mb-2">Kontak</h6>
                <p class="small mb-1">Email: <a href="mailto:<?= e($site['email']) ?>"><?= e($site['email']) ?></a></p>
                <p class="small mb-2">WhatsApp: <a href="<?= e($wa_retur) ?>" target="_blank" rel="noopener noreferrer"><?= e($site['whatsapp_display']) ?></a></p>
                <p class="small footer-catatan mb-0">Pengajuan retur atau keluhan barang dilayani langsung lewat WhatsApp Mitra Talang.</p>
            </div>

            <div class="col-md-6 col-lg-3">
                <h6 class="text-uppercase fw-bold text-white mb-2">Jam Operasional</h6>
                <p class="small mb-1"><?= e($site['hours_days']) ?></p>
                <p class="small mb-2"><?= e($site['hours_time']) ?></p>
                <p class="small footer-catatan mb-0"><?= e($site['address']) ?></p>
            </div>
        </div>

        <div class="footer-bawah d-flex flex-wrap justify-content-between gap-2 pt-3 mt-4 small">
            <span>&copy; 2026 <?= e($site['brand_name']) ?> - Kelompok 2 SIDDIQ GROUP</span>
            <span>Transfer Bank Manual &bull; Retur via WhatsApp</span>
        </div>
    </div>
</footer>

<div class="toast-mtl d-none" id="toast-notif"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/global.js"></script>
<?php if (!empty($page_js)): ?>
    <script src="<?= e($page_js) ?>"></script>
<?php endif; ?>
</body>
</html>
