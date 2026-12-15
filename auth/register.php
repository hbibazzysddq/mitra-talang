<?php
// Halaman registrasi pelanggan Mitra Talang
require_once __DIR__ . '/../config/app.php';

if (isset($_SESSION['id_user'])) {
    redirect_ke(halaman_role($_SESSION['role']));
}

$db = koneksi();
$site = info_site();

$error = '';
$nama_lengkap = '';
$email = '';
$no_hp = '';

if (isset($_POST['submit'])) {
    $nama_lengkap = isset($_POST['nama_lengkap']) ? trim($_POST['nama_lengkap']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $no_hp = isset($_POST['no_hp']) ? trim($_POST['no_hp']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $konfirmasi = isset($_POST['konfirmasi_password']) ? $_POST['konfirmasi_password'] : '';
    $hp_angka = preg_replace('/[^0-9]/', '', $no_hp);

    if ($nama_lengkap == '') {
        $error = 'Nama lengkap wajib diisi.';
    } elseif (strlen($nama_lengkap) > 100) {
        $error = 'Nama lengkap maksimal 100 karakter.';
    } elseif ($email == '') {
        $error = 'Email wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid. Gunakan format nama@email.com.';
    } elseif (strlen($email) > 100) {
        $error = 'Email maksimal 100 karakter.';
    } elseif ($no_hp == '') {
        $error = 'Nomor HP/WA wajib diisi.';
    } elseif ((substr($hp_angka, 0, 2) != '08' && substr($hp_angka, 0, 3) != '628') || strlen($hp_angka) < 10 || strlen($hp_angka) > 15) {
        $error = 'Nomor HP tidak valid. Gunakan format 08xx atau +62.';
    } elseif (strlen($password) < 8) {
        $error = 'Password minimal 8 karakter.';
    } elseif ($konfirmasi != $password) {
        $error = 'Konfirmasi password tidak cocok.';
    } else {
        $email_esc = mysqli_real_escape_string($db, $email);
        $cek = mysqli_query($db, "SELECT id_user FROM users WHERE email = '$email_esc' LIMIT 1");

        if ($cek && mysqli_num_rows($cek) > 0) {
            $error = 'Email sudah terdaftar. Silakan masuk atau gunakan email lain.';
        } else {
            $nama_esc = mysqli_real_escape_string($db, $nama_lengkap);
            $hp_esc = mysqli_real_escape_string($db, $no_hp);
            $hash = mysqli_real_escape_string($db, password_hash($password, PASSWORD_BCRYPT));

            $sql = "INSERT INTO users (nama_lengkap, email, no_hp, password, role, tgl_daftar)
                    VALUES ('$nama_esc', '$email_esc', '$hp_esc', '$hash', 'Pelanggan', NOW())";

            if (mysqli_query($db, $sql)) {
                redirect_ke('auth/login.php?status=daftar');
            } else {
                $error = 'Registrasi gagal disimpan. Silakan coba lagi.';
            }
        }
    }
}

$page_title = 'Daftar Akun - Mitra Talang';
$page_desc = 'Buat akun pelanggan Mitra Talang untuk memesan beras dan bubuk kopi secara daring.';
$page_css = ['assets/css/auth.css'];
$page_js = ['assets/js/auth.js'];
$active_page = 'auth';

require_once __DIR__ . '/../includes/head.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<main class="auth-wrap">
    <div class="auth-card">
        <div class="auth-brand">
            <span class="auth-brand-short"><?= e($site['brand_short']) ?></span>
            <span class="auth-brand-sep">|</span>
            <span class="auth-brand-name"><?= e($site['brand_name']) ?></span>
        </div>

        <p class="eyebrow mb-1">Akun Pelanggan</p>
        <h1 class="auth-title">Daftar Akun</h1>
        <p class="auth-subtitle">Buat akun untuk memesan beras dan bubuk kopi langsung dari Mitra Talang.</p>

        <?php if ($error != ''): ?>
            <div class="alert alert-danger auth-alert" role="alert"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post" action="" class="auth-form">
            <div class="mb-3">
                <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                <input
                    type="text"
                    class="form-control"
                    id="nama_lengkap"
                    name="nama_lengkap"
                    value="<?= e($nama_lengkap) ?>"
                    placeholder="Nama lengkap Anda"
                    maxlength="100"
                    autocomplete="name"
                    required
                >
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input
                    type="email"
                    class="form-control"
                    id="email"
                    name="email"
                    value="<?= e($email) ?>"
                    placeholder="nama@email.com"
                    maxlength="100"
                    autocomplete="email"
                    required
                >
            </div>

            <div class="mb-3">
                <label for="no_hp" class="form-label">Nomor HP / WhatsApp</label>
                <input
                    type="tel"
                    class="form-control"
                    id="no_hp"
                    name="no_hp"
                    value="<?= e($no_hp) ?>"
                    placeholder="08xx atau +62"
                    maxlength="20"
                    autocomplete="tel"
                    required
                >
                <div class="form-text">Contoh: 081234567890 atau +6281234567890.</div>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <div class="password-wrap">
                    <input
                        type="password"
                        class="form-control"
                        id="password"
                        name="password"
                        placeholder="Minimal 8 karakter"
                        minlength="8"
                        autocomplete="new-password"
                        required
                    >
                    <button type="button" class="toggle-password" data-toggle-password data-target="password">Lihat</button>
                </div>
            </div>

            <div class="mb-4">
                <label for="konfirmasi_password" class="form-label">Konfirmasi Password</label>
                <div class="password-wrap">
                    <input
                        type="password"
                        class="form-control"
                        id="konfirmasi_password"
                        name="konfirmasi_password"
                        placeholder="Ulangi password"
                        minlength="8"
                        autocomplete="new-password"
                        required
                    >
                    <button type="button" class="toggle-password" data-toggle-password data-target="konfirmasi_password">Lihat</button>
                </div>
            </div>

            <button type="submit" name="submit" class="btn btn-dark w-100 btn-auth">DAFTAR AKUN</button>
        </form>

        <p class="auth-footer">Sudah punya akun? <a href="<?= e(BASE_URL) ?>auth/login.php">Masuk di sini</a></p>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
