<?php
// Sidebar navigasi panel Owner
$panel_active = isset($panel_active) ? $panel_active : '';
?>
<aside class="panel-sidebar">
    <p class="panel-nav-heading">Menu Owner</p>
    <nav class="panel-nav d-flex flex-column gap-1" aria-label="Navigasi panel owner">
        <a class="panel-nav-link <?= $panel_active == 'dashboard' ? 'active' : '' ?>" href="<?= e(BASE_URL) ?>owner/index.php">Dashboard</a>
        <a class="panel-nav-link" href="<?= e(BASE_URL) ?>index.php">Lihat Situs</a>
    </nav>
</aside>
