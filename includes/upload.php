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
