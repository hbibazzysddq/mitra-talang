<?php
// Header bersama halaman panel Admin & Owner
$site = info_site();
$namaPanel = isset($_SESSION['nama_lengkap']) ? $_SESSION['nama_lengkap'] : '';
$emailPanel = isset($_SESSION['email']) ? $_SESSION['email'] : '';
$rolePanel = isset($_SESSION['role']) ? $_SESSION['role'] : '';
$judul = (isset($panel_title) ? $panel_title : 'Panel') . ' - ' . $site['brand_name'];
$panel_active = isset($panel_active) ? $panel_active : '';
$panel_eyebrow = isset($panel_eyebrow) ? $panel_eyebrow : ($rolePanel == 'Owner' ? 'Panel Owner' : 'Panel Admin');
$sidebarFile = $rolePanel == 'Owner'
    ? __DIR__ . '/sidebar_owner.php'
    : __DIR__ . '/sidebar_admin.php';
$pesanSukses = isset($_SESSION['pesan_sukses']) ? $_SESSION['pesan_sukses'] : '';
$pesanError = isset($_SESSION['pesan_error']) ? $_SESSION['pesan_error'] : '';
unset($_SESSION['pesan_sukses'], $_SESSION['pesan_error']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judul) ?></title>
    <link rel="icon" type="image/png" href="<?= e($site['logo_icon']) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset_url('assets/css/global.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset_url('assets/css/panel.css')) ?>">
</head>
<body class="panel-body d-flex flex-column min-vh-100">
<header class="panel-topbar">
    <div class="panel-topbar-inner">
        <a class="panel-brand" href="<?= e(BASE_URL) ?>index.php">
            <img src="<?= e($site['logo_icon']) ?>" alt="Logo <?= e($site['brand_name']) ?>" class="panel-brand-logo" width="32" height="32" style="width: 32px; height: 32px; object-fit: contain;">
            <span class="panel-brand-short"><?= e($site['brand_short']) ?></span>
            <span class="panel-brand-sep d-none d-sm-inline">|</span>
            <span class="panel-brand-name d-none d-sm-inline"><?= e($site['brand_name']) ?></span>
        </a>

        <div class="d-flex align-items-center gap-3">
            <a href="<?= e(BASE_URL) ?>index.php" class="small text-decoration-none d-none d-md-inline" target="_blank" rel="noopener">Lihat Situs</a>
            <div class="dropdown">
                <button class="btn btn-outline-dark btn-sm px-3 dropdown-toggle text-uppercase fw-bold" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <?= e($namaPanel) ?>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <span class="dropdown-item-text small text-secondary">
                            <?= e($emailPanel) ?><br>
                            <span class="text-uppercase fw-semibold"><?= e($rolePanel) ?></span>
                        </span>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item text-danger" href="<?= e(BASE_URL) ?>auth/logout.php">Keluar</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</header>

<div class="panel-layout">
    <?php require $sidebarFile; ?>

    <main class="panel-main">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <p class="eyebrow mb-1"><?= e($panel_eyebrow) ?></p>
                <h1 class="panel-heading"><?= e(isset($panel_title) ? $panel_title : 'Panel') ?></h1>
                <?php if (!empty($panel_subtitle)): ?>
                    <p class="panel-subheading"><?= e($panel_subtitle) ?></p>
                <?php endif; ?>
            </div>
            <?php if (!empty($panel_actions)): ?>
                <div class="d-flex flex-wrap gap-2"><?= $panel_actions ?></div>
            <?php endif; ?>
        </div>

        <?php if ($pesanSukses != ''): ?>
            <div class="alert alert-success mb-3" role="alert"><?= e($pesanSukses) ?></div>
        <?php endif; ?>
        <?php if ($pesanError != ''): ?>
            <div class="alert alert-danger mb-3" role="alert"><?= e($pesanError) ?></div>
        <?php endif; ?>
