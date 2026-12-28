<?php
// Sidebar navigasi panel Admin
$panel_active = isset($panel_active) ? $panel_active : '';
?>
<aside class="panel-sidebar">
    <p class="panel-nav-heading">Menu Admin</p>
    <nav class="panel-nav d-flex flex-column gap-1" aria-label="Navigasi panel admin">
        <a class="panel-nav-link <?= $panel_active == 'dashboard' ? 'active' : '' ?>" href="<?= e(BASE_URL) ?>admin/index.php">Dashboard</a>
        <a class="panel-nav-link <?= $panel_active == 'kategori' ? 'active' : '' ?>" href="<?= e(BASE_URL) ?>admin/kategori/index.php">Kategori</a>
        <a class="panel-nav-link <?= $panel_active == 'produk' ? 'active' : '' ?>" href="<?= e(BASE_URL) ?>admin/produk/index.php">Produk</a>
        <a class="panel-nav-link <?= $panel_active == 'stok' ? 'active' : '' ?>" href="<?= e(BASE_URL) ?>admin/stok/index.php">Stok</a>
        <a class="panel-nav-link <?= $panel_active == 'pembayaran' ? 'active' : '' ?>" href="<?= e(BASE_URL) ?>admin/pembayaran/index.php">Pembayaran</a>
        <a class="panel-nav-link <?= $panel_active == 'pesanan' ? 'active' : '' ?>" href="<?= e(BASE_URL) ?>admin/pesanan/index.php">Pesanan</a>
        <a class="panel-nav-link <?= $panel_active == 'pengiriman' ? 'active' : '' ?>" href="<?= e(BASE_URL) ?>admin/pengiriman/index.php">Pengiriman</a>
    </nav>
</aside>
