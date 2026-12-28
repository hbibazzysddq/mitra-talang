<?php
// navbar publik, menu akun multi-role, dan tautan keranjang session
$site = info_site();
$halaman = isset($active_page) ? $active_page : 'home';
$sudahLogin = isset($_SESSION['id_user']);
$pesanSukses = isset($_SESSION['pesan_sukses']) ? $_SESSION['pesan_sukses'] : '';
$pesanError = isset($_SESSION['pesan_error']) ? $_SESSION['pesan_error'] : '';
unset($_SESSION['pesan_sukses'], $_SESSION['pesan_error']);
?>
<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top py-3">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 m-0" href="<?= e(BASE_URL) ?>index.php">
            <img src="<?= e($site['logo_icon']) ?>" alt="Logo <?= e($site['brand_name']) ?>" class="brand-logo-nav" width="36" height="36" style="width: 36px; height: 36px; object-fit: contain;">
            <span class="fw-bolder fs-5 text-dark"><?= e($site['brand_short']) ?></span>
            <span class="text-secondary fw-light d-none d-sm-inline">|</span>
            <span class="small text-secondary d-none d-sm-inline"><?= e($site['brand_name']) ?></span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarUtama" aria-controls="navbarUtama" aria-expanded="false" aria-label="Buka menu navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarUtama">
            <ul class="navbar-nav mx-auto gap-lg-3 my-2 my-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= $halaman == 'home' ? 'active fw-bold' : '' ?>" href="<?= e(BASE_URL) ?>index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $halaman == 'katalog' ? 'active fw-bold' : '' ?>" href="<?= e(BASE_URL) ?>katalog.php">Katalog</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $halaman == 'profil' ? 'active fw-bold' : '' ?>" href="<?= e(BASE_URL) ?>profil.php">Profil</a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-2 pt-2 pt-lg-0">
                <?php if (!$sudahLogin || $_SESSION['role'] == 'Pelanggan'): ?>
                    <a
                        class="btn btn-link text-decoration-none text-secondary fw-semibold px-2 <?= $halaman == 'keranjang' ? 'text-dark fw-bold' : '' ?>"
                        href="<?= e(BASE_URL) ?>pelanggan/keranjang/index.php"
                    >
                        Keranjang (<span><?= (int) jumlah_item_keranjang() ?></span>)
                    </a>
                <?php endif; ?>

                <?php if ($sudahLogin): ?>
                    <div class="dropdown">
                        <button class="btn btn-outline-dark btn-sm px-3 dropdown-toggle text-uppercase fw-bold" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <?= e($_SESSION['nama_lengkap']) ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <span class="dropdown-item-text small text-secondary">
                                    <?= e($_SESSION['email']) ?><br>
                                    <span class="text-uppercase fw-semibold"><?= e($_SESSION['role']) ?></span>
                                </span>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <?php if ($_SESSION['role'] == 'Admin'): ?>
                                <li><a class="dropdown-item fw-semibold" href="<?= e(BASE_URL) ?>admin/index.php">Panel Admin</a></li>
                            <?php elseif ($_SESSION['role'] == 'Owner'): ?>
                                <li><a class="dropdown-item fw-semibold" href="<?= e(BASE_URL) ?>owner/index.php">Dashboard Owner</a></li>
                            <?php else: ?>
                                <li><a class="dropdown-item fw-semibold" href="<?= e(BASE_URL) ?>katalog.php">Belanja Katalog</a></li>
                                <li><a class="dropdown-item" href="<?= e(BASE_URL) ?>pelanggan/keranjang/index.php">Keranjang Belanja</a></li>
                                <li><a class="dropdown-item" href="<?= e(BASE_URL) ?>pelanggan/pembayaran/index.php">Pembayaran</a></li>
                                <li><a class="dropdown-item" href="<?= e(BASE_URL) ?>pelanggan/pesanan/index.php">Pesanan Saya</a></li>
                            <?php endif; ?>
                            <li>
                                <a class="dropdown-item text-danger" href="<?= e(BASE_URL) ?>auth/logout.php">Keluar</a>
                            </li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a class="btn btn-dark btn-sm px-3 text-uppercase fw-bold" href="<?= e(BASE_URL) ?>auth/login.php">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<?php if ($pesanSukses != '' || $pesanError != ''): ?>
    <div class="container mt-3">
        <?php if ($pesanSukses != ''): ?>
            <div class="alert alert-success mb-0" role="alert"><?= e($pesanSukses) ?></div>
        <?php endif; ?>
        <?php if ($pesanError != ''): ?>
            <div class="alert alert-danger mb-0" role="alert"><?= e($pesanError) ?></div>
        <?php endif; ?>
    </div>
<?php endif; ?>
