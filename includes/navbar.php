<?php
// navbar bootstrap, modal keranjang, dan modal login
$halaman = isset($active_page) ? $active_page : 'home';
$wa_pesan = link_wa('Halo Mitra Talang, saya ingin konfirmasi pesanan dari website:');
?>
<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top py-3">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 m-0" href="index.php">
            <span class="fw-bolder fs-4 text-dark"><?= e($site['brand_short']) ?></span>
            <span class="text-secondary fw-light d-none d-sm-inline">|</span>
            <span class="small text-secondary d-none d-sm-inline"><?= e($site['brand_name']) ?></span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarUtama">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarUtama">
            <ul class="navbar-nav mx-auto gap-lg-3 my-2 my-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= $halaman == 'home' ? 'active fw-bold' : '' ?>" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $halaman == 'katalog' ? 'active fw-bold' : '' ?>" href="katalog.php">Katalog</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $halaman == 'profil' ? 'active fw-bold' : '' ?>" href="profil.php">Profil</a>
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
                <button
                    type="button"
                    class="btn btn-dark btn-sm px-3 text-uppercase fw-bold"
                    data-bs-toggle="modal"
                    data-bs-target="#modal-login"
                >
                    Login
                </button>
            </div>
        </div>
    </div>
</nav>

<!-- modal keranjang -->
<div class="modal fade" id="modal-keranjang" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Keranjang Belanja</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="isi-keranjang"></div>
            <div class="modal-footer flex-column align-items-stretch gap-2 d-none" id="footer-keranjang">
                <div class="d-flex justify-content-between align-items-center w-100">
                    <span>Total Sementara</span>
                    <strong class="fs-5" id="total-keranjang">Rp 0</strong>
                </div>
                <p class="small text-secondary mb-1">
                    Pembayaran utama memakai transfer bank manual dan upload bukti transfer setelah checkout.
                </p>
                <a href="<?= e($wa_pesan) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-dark w-100 text-uppercase fw-bold" id="link-wa-keranjang">
                    Pesan via WhatsApp
                </a>
                <button type="button" class="btn btn-outline-secondary btn-sm w-100" onclick="kosongkanKeranjang()">
                    Kosongkan Keranjang
                </button>
            </div>
        </div>
    </div>
</div>

<!-- modal login -->
<div class="modal fade" id="modal-login" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Akun Mitra Talang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <ul class="nav nav-pills nav-fill bg-light p-1 rounded mb-3">
                    <li class="nav-item">
                        <button class="nav-link active btn-sm fw-semibold" data-bs-toggle="tab" data-bs-target="#tab-login" type="button">Masuk</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link btn-sm fw-semibold" data-bs-toggle="tab" data-bs-target="#tab-daftar" type="button">Daftar</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link btn-sm fw-semibold" data-bs-toggle="tab" data-bs-target="#tab-reset" type="button">Lupa Password</button>
                    </li>
                </ul>

                <div class="tab-content">
                    <div class="tab-pane fade show active" id="tab-login">
                        <form onsubmit="submitAuthDemo(event, 'login')">
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Email</label>
                                <input type="email" class="form-control" placeholder="nama@email.com" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Password</label>
                                <input type="password" class="form-control" placeholder="Masukkan password" required>
                            </div>
                            <button type="submit" class="btn btn-dark w-100 text-uppercase fw-bold">Masuk</button>
                        </form>
                    </div>

                    <div class="tab-pane fade" id="tab-daftar">
                        <form onsubmit="submitAuthDemo(event, 'daftar')">
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Nama Lengkap</label>
                                <input type="text" class="form-control" placeholder="Nama lengkap" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Email</label>
                                <input type="email" class="form-control" placeholder="nama@email.com" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Password</label>
                                <input type="password" class="form-control" placeholder="Minimal 8 karakter" required>
                            </div>
                            <button type="submit" class="btn btn-dark w-100 text-uppercase fw-bold">Daftar Akun</button>
                        </form>
                    </div>

                    <div class="tab-pane fade" id="tab-reset">
                        <form onsubmit="submitAuthDemo(event, 'reset')">
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Email Terdaftar</label>
                                <input type="email" class="form-control" placeholder="Masukkan email akun Anda" required>
                            </div>
                            <button type="submit" class="btn btn-dark w-100 text-uppercase fw-bold">Kirim Link Reset Password</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
