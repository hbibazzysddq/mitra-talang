<?php
$site = info_site();
$rolePanel = isset($_SESSION['role']) ? $_SESSION['role'] : '';
?>
    </main>
</div>

<footer class="panel-footer d-flex flex-wrap justify-content-between gap-2">
    <span>&copy; 2026 <?= e($site['brand_name']) ?> - Kelompok 2 SIDDIIQ GROUP</span>
    <span><?= e($rolePanel) ?> &bull; <?= e($site['brand_short']) ?></span>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
