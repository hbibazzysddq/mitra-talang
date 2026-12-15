<?php
// Halaman login multi-role Mitra Talang
require_once __DIR__ . '/../config/app.php';

if (isset($_SESSION['id_user'])) {
    redirect_ke(halaman_role($_SESSION['role']));
}

$db = koneksi();
$site = info_site();
$error = '';
$email = '';

if (isset($_POST['submit'])) {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if ($email == '' || $password == '') {
        $error = 'Email dan password wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } else {
        $email_esc = mysqli_real_escape_string($db, $email);
        $query = mysqli_query($db, "SELECT * FROM users WHERE email = '$email_esc' LIMIT 1");
        $row = $query ? mysqli_fetch_assoc($query) : null;

        if ($row && password_verify($password, $row['password'])) {
            $_SESSION['id_user'] = (int) $row['id_user'];
            $_SESSION['nama_lengkap'] = $row['nama_lengkap'];
            $_SESSION['email'] = $row['email'];
            $_SESSION['role'] = $row['role'];
            $_SESSION['pesan_sukses'] = 'Selamat datang, ' . $row['nama_lengkap'] . '.';
            redirect_ke(halaman_role($row['role']));
        }

        $error = 'Email atau password salah. Periksa kembali data Anda.';
    }
}

$page_title = 'Masuk - Mitra Talang';
$page_desc = 'Masuk ke akun Mitra Talang untuk pelanggan, admin, dan owner.';
$page_css = ['assets/css/auth.css'];
$page_js = ['assets/js/auth.js'];
$active_page = 'auth';
$status = isset($_GET['status']) ? $_GET['status'] : '';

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

        <p class="eyebrow mb-1">Akun Mitra Talang</p>
        <h1 class="auth-title">Masuk</h1>
        <p class="auth-subtitle">Masuk sesuai peran Anda: Pelanggan, Admin, atau Owner.</p>

        <?php if ($status == 'logout'): ?>
            <div class="alert alert-success auth-alert" role="alert">Anda telah keluar dari akun.</div>
        <?php elseif ($status == 'daftar'): ?>
            <div class="alert alert-success auth-alert" role="alert">Akun berhasil dibuat. Silakan masuk dengan email dan password Anda.</div>
        <?php endif; ?>

        <?php if ($error != ''): ?>
            <div class="alert alert-danger auth-alert" role="alert"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post" action="" class="auth-form">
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
                    autofocus
                    required
                >
            </div>

            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <div class="password-wrap">
                    <input
                        type="password"
                        class="form-control"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >
                    <button type="button" class="toggle-password" data-toggle-password data-target="password">Lihat</button>
                </div>
            </div>

            <button type="submit" name="submit" class="btn btn-dark w-100 btn-auth">MASUK</button>
        </form>

        <p class="auth-footer">Belum punya akun? <a href="<?= e(BASE_URL) ?>auth/register.php">Daftar sekarang</a></p>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
