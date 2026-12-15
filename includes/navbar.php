<?php
// navbar publik, menu akun multi-role, dan modal keranjang
$site = info_site();
$halaman = isset($active_page) ? $active_page : 'home';
$wa_pesan = link_wa('Halo Mitra Talang, saya ingin konfirmasi pesanan dari website:');
$sudahLogin = isset($_SESSION['id_user']);
$pesanSukses = isset($_SESSION['pesan_sukses']) ? $_SESSION['pesan_sukses'] : '';
$pesanError = isset($_SESSION['pesan_error']) ? $_SESSION['pesan_error'] : '';
unset($_SESSION['pesan_sukses'], $_SESSION['pesan_error']);
?>
<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top py-3">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 m-0" href="<?= e(BASE_URL) ?>index.php">
            <span class="fw-bolder fs-4 text-dark"><?= e($site['brand_short']) ?></span>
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
                <button
                    type="button"
                    class="btn btn-link text-decoration-none text-secondary fw-semibold px-2"
                    data-bs-toggle="modal"
                    data-bs-target="#modal-keranjang"
                    onclick="renderKeranjang()"
                >
                    Keranjang (<span id="jumlah-keranjang">0</span>)
                </button>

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

<!-- modal keranjang -->
<div class="modal fade" id="modal-keranjang" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Keranjang Belanja</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body" id="isi-keranjang"></div>
            <div class="modal-footer flex-column align-items-stretch gap-2 d-none" id="footer-keranjang">
                <div class="d-flex justify-content-between align-items-center w-100">
                    <span>Total Sementara</span>
                    <strong class="fs-5" id="total-keranjang">Rp 0</strong>
                </div>
                <p class="small text-secondary mb-1">
                    Pembayaran utama memakai transfer bank manual dan unggah bukti transfer setelah checkout.
                </p>
                <a href="<?= e($wa_pesan) ?>" data-wa-phone="<?= e($site['whatsapp_number']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-dark w-100 text-uppercase fw-bold" id="link-wa-keranjang">
                    Pesan via WhatsApp
                </a>
                <button type="button" class="btn btn-outline-secondary btn-sm w-100" onclick="kosongkanKeranjang()">
                    Kosongkan Keranjang
                </button>
            </div>
        </div>
    </div>
</div>
