<?php
// Bagian head HTML bersama
$site = info_site();
$judul = isset($page_title) ? $page_title : $site['brand_name'];
$deskripsi = isset($page_desc) ? $page_desc : $site['tagline'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judul) ?></title>
    <meta name="description" content="<?= e($deskripsi) ?>">
    <link rel="icon" type="image/png" href="<?= e($site['logo_icon']) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset_url('assets/css/global.css')) ?>">
    <?php if (!empty($page_css)): ?>
        <?php foreach ((array) $page_css as $file): ?>
            <?php if ($file != ''): ?>
                <link rel="stylesheet" href="<?= e(asset_url($file)) ?>">
            <?php endif; ?>
        <?php endforeach; ?>
    <?php endif; ?>
    <script>
        window.MTL_BASE = '<?= BASE_URL ?>';
    </script>
</head>
<body class="d-flex flex-column min-vh-100">
