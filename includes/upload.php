<?php
// Helper unggah foto produk (JPG/PNG/WEBP, maks. 2 MB)

function upload_foto_produk($file)
{
    if (!$file || !isset($file['error']) || $file['error'] == UPLOAD_ERR_NO_FILE) {
        return ['path' => null, 'error' => null];
    }

    if ($file['error'] != UPLOAD_ERR_OK) {
        return ['path' => null, 'error' => 'Foto gagal diunggah. Silakan coba lagi.'];
    }

    if ((int) $file['size'] > 2 * 1024 * 1024) {
        return ['path' => null, 'error' => 'Ukuran foto maksimal 2 MB.'];
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $izin = ['jpg', 'jpeg', 'png', 'webp'];
    if (!in_array($ext, $izin)) {
        return ['path' => null, 'error' => 'Format foto harus JPG, PNG, atau WEBP.'];
    }

    if (@getimagesize($file['tmp_name']) === false) {
        return ['path' => null, 'error' => 'File yang diunggah bukan gambar yang valid.'];
    }

    $folder = dirname(__DIR__) . '/uploads/produk';
    if (!is_dir($folder)) {
        mkdir($folder, 0775, true);
    }

    $nama = 'produk_' . date('Ymd_His') . '_' . uniqid() . '.' . $ext;
    $tujuan = $folder . '/' . $nama;

    if (!move_uploaded_file($file['tmp_name'], $tujuan)) {
        return ['path' => null, 'error' => 'Foto gagal disimpan ke folder unggahan.'];
    }

    return ['path' => 'uploads/produk/' . $nama, 'error' => null];
}

// Helper unggah bukti transfer pembayaran (JPG/PNG/PDF, maks. 2 MB)
function upload_bukti_bayar($file)
{
    if (!$file || !isset($file['error']) || $file['error'] == UPLOAD_ERR_NO_FILE) {
        return ['path' => null, 'error' => 'File bukti transfer wajib dipilih.'];
    }

    if ($file['error'] != UPLOAD_ERR_OK) {
        return ['path' => null, 'error' => 'File bukti transfer gagal diunggah. Silakan coba lagi.'];
    }

    if ((int) $file['size'] > 2 * 1024 * 1024) {
        return ['path' => null, 'error' => 'Ukuran file bukti transfer maksimal 2 MB.'];
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $izin = ['jpg', 'jpeg', 'png', 'pdf'];
    if (!in_array($ext, $izin)) {
        return ['path' => null, 'error' => 'Format bukti transfer harus JPG, PNG, atau PDF.'];
    }

    if ($ext == 'pdf') {
        $headerPdf = @file_get_contents($file['tmp_name'], false, null, 0, 5);
        if ($headerPdf !== '%PDF-') {
            return ['path' => null, 'error' => 'File PDF yang diunggah tidak valid.'];
        }
    } else {
        if (@getimagesize($file['tmp_name']) === false) {
            return ['path' => null, 'error' => 'File gambar yang diunggah tidak valid.'];
        }
    }

    $folder = dirname(__DIR__) . '/uploads/bukti_bayar';
    if (!is_dir($folder)) {
        mkdir($folder, 0775, true);
    }

    $nama = 'bukti_' . date('Ymd_His') . '_' . uniqid() . '.' . $ext;
    $tujuan = $folder . '/' . $nama;

    if (!move_uploaded_file($file['tmp_name'], $tujuan)) {
        return ['path' => null, 'error' => 'File bukti transfer gagal disimpan ke folder unggahan.'];
    }

    return ['path' => 'uploads/bukti_bayar/' . $nama, 'error' => null];
}
