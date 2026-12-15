<?php
// Kelola stok produk (panel Admin) - pola switch ($view)
require_once __DIR__ . '/../../config/app.php';
cek_role('Admin');

$db = koneksi();
$view = isset($_GET['view']) ? $_GET['view'] : 'list';

$panel_title = 'Kelola Stok';
$panel_subtitle = 'Perbarui jumlah stok per produk. Tanggal pembaruan tercatat otomatis.';
$panel_active = 'stok';

require_once __DIR__ . '/../../includes/header_panel.php';

switch ($view) {
    case 'list':
        $queryStok = mysqli_query(
            $db,
            'SELECT p.id_produk, p.nama_produk, p.jenis, p.foto, k.nama_kategori,
                    COALESCE(s.jumlah, 0) AS jumlah_stok, s.tanggal_update
             FROM produk p
             JOIN kategori k ON k.id_kategori = p.id_kategori
             LEFT JOIN stok s ON s.id_produk = p.id_produk
             WHERE p.aktif = 1
             ORDER BY jumlah_stok ASC, p.nama_produk ASC'
        );
        $jumlahProduk = $queryStok ? mysqli_num_rows($queryStok) : 0;
        ?>

        <?php if (isset($_GET['status'])): ?>
            <?php if ($_GET['status'] == 'sukses'): ?>
                <div class="alert alert-success">Jumlah stok berhasil diperbarui.</div>
            <?php elseif (empty($pesanError)): ?>
                <div class="alert alert-danger">Jumlah stok gagal diperbarui. Pastikan angka 0 atau lebih.</div>
            <?php endif; ?>
        <?php endif; ?>

        <div class="panel-card">
            <div class="panel-card-header">
                <h2 class="h5 fw-bold mb-0">Daftar Stok Produk</h2>
                <span class="small text-secondary"><?= $jumlahProduk ?> produk aktif</span>
            </div>

            <?php if ($jumlahProduk == 0): ?>
                <div class="panel-empty">
                    <p class="mb-3">Belum ada produk aktif untuk dikelola stoknya.</p>
                    <a href="<?= e(BASE_URL) ?>admin/produk/index.php?view=input" class="btn btn-dark btn-sm text-uppercase fw-bold">Tambah Produk</a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="tabel-panel">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Kategori</th>
                                <th>Stok Saat Ini</th>
                                <th>Status</th>
                                <th>Terakhir Diperbarui</th>
                                <th class="text-end">Perbarui Stok</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($p = mysqli_fetch_assoc($queryStok)): ?>
                                <?php $stokProduk = stok_info($p['jumlah_stok']); ?>
                                <tr>
                                    <td data-label="Produk">
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="<?= e(produk_foto($p['foto'], $p['nama_kategori'])) ?>" alt="<?= e($p['nama_produk']) ?>" class="thumb-produk">
                                            <div>
                                                <div class="fw-semibold"><?= e($p['nama_produk']) ?></div>
                                                <div class="small text-secondary"><?= e(!empty($p['jenis']) ? $p['jenis'] : '-') ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td data-label="Kategori"><?= e($p['nama_kategori']) ?></td>
                                    <td data-label="Stok Saat Ini" class="fw-bold"><?= (int) $p['jumlah_stok'] ?></td>
                                    <td data-label="Status">
                                        <span class="badge-soft badge-soft-<?= e($stokProduk['badge']) ?>"><?= e($stokProduk['label']) ?></span>
                                    </td>
                                    <td data-label="Terakhir Diperbarui">
                                        <?php if (!empty($p['tanggal_update'])): ?>
                                            <?= e(tanggal_indonesia($p['tanggal_update'])) ?>
                                            <span class="text-secondary small"><?= e(date('H.i', strtotime($p['tanggal_update']))) ?> WIB</span>
                                        <?php else: ?>
                                            <span class="text-secondary">&mdash;</span>
                                        <?php endif; ?>
                                    </td>
                                    <td data-label="Perbarui Stok">
                                        <form method="post" action="proses.php?proses=update&id=<?= (int) $p['id_produk'] ?>" class="d-flex justify-content-end gap-2">
                                            <input
                                                type="number"
                                                name="jumlah"
                                                class="form-control form-control-sm"
                                                style="max-width:100px"
                                                value="<?= (int) $p['jumlah_stok'] ?>"
                                                min="0"
                                                step="1"
                                                aria-label="Jumlah stok <?= e($p['nama_produk']) ?>"
                                                required
                                            >
                                            <button type="submit" name="submit" class="btn btn-dark btn-sm text-uppercase fw-bold">SIMPAN</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
        <?php
        break;

    default:
        echo '<div class="alert alert-warning">Halaman tidak ditemukan.</div>';
        break;
}

require_once __DIR__ . '/../../includes/footer_panel.php';
?>
