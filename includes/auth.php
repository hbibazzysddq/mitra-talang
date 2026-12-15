<?php
// Session guard dan cek role untuk Pelanggan, Admin, dan Owner

function halaman_role($role)
{
    if ($role == 'Admin') {
        return 'admin/index.php';
    }
    if ($role == 'Owner') {
        return 'owner/index.php';
    }
    return 'index.php';
}

function cek_login()
{
    if (!isset($_SESSION['id_user'])) {
        $_SESSION['pesan_error'] = 'Silakan masuk terlebih dahulu untuk membuka halaman tersebut.';
        redirect_ke('auth/login.php');
    }
}

function cek_role($role)
{
    cek_login();
    if ($_SESSION['role'] != $role) {
        $_SESSION['pesan_error'] = 'Anda tidak memiliki akses ke halaman tersebut.';
        redirect_ke(halaman_role($_SESSION['role']));
    }
}
