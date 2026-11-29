<?php
// bagian head HTML bersama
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
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/global.css">
    <?php if (!empty($page_css)): ?>
        <link rel="stylesheet" href="<?= e($page_css) ?>">
    <?php endif; ?>
</head>
<body class="d-flex flex-column min-vh-100">
