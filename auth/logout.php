<?php
// Proses keluar dari akun
require_once __DIR__ . '/../config/app.php';

session_unset();
session_destroy();

redirect_ke('auth/login.php?status=logout');
