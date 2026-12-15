<?php
// CRUD kategori produk (panel Admin) - pola switch ($view)
require_once __DIR__ . '/../../config/app.php';
cek_role('Admin');

$db = koneksi();
$view = isset($_GET['view']) ? $_GET['view'] : 'list';

$panel_title = 'Kelola Kategori';
$panel_subtitle = 'Tambah, ubah, dan hapus kategori produk beras dan bubuk kopi.';
$panel_active = 'kategori';
if ($view == 'list') {
    $panel_actions = '<a href="' . e(BASE_URL) . 'admin/kategori/index.php?view=input" class="btn btn-dark btn-sm text-uppercase fw-bold">Tambah Kategori</a>';
} else {
    $panel_actions = '<a href="' . e(BASE_URL) . 'admin/kategori/index.php" class="btn btn-outline-dark btn-sm text-uppercase fw-bold">Kembali</a>';
}

require_once __DIR__ . '/../../includes/header_panel.php';

switch ($view) {
    case 'list':
        ?>
        <?php if (isset($_GET['status'])): ?>
            <?php if ($_GET['status'] == 'sukses'): ?>
                <div class="alert alert-success">Data kategori berhasil disimpan.</div>
            <?php elseif ($_GET['status'] == 'hapus'): ?>
                <div class="alert alert-success">Data kategori berhasil dihapus.</div>
            <?php elseif ($_GET['status'] == 'duplikat'): ?>
                <div class="alert alert-danger">Nama kategori sudah terdaftar. Gunakan nama lain.</div>
            <?php elseif ($_GET['status'] == 'dipakai'): ?>
                <div class="alert alert-danger">Kategori tidak dapat dihapus karena masih digunakan oleh produk.</div>
            <?php else: ?>
                <div class="alert alert-danger">Data kategori gagal disimpan.</div>
            <?php endif; ?>
        <?php endif; ?>

        <?php
        $queryKategori = mysqli_query(
            $db,
            'SELECT k.*, COUNT(p.id_produk) AS jumlah_produk
             FROM kategori k
             LEFT JOIN produk p ON p.id_kategori = k.id_kategori
             GROUP BY k.id_kategori, k.nama_kategori
             ORDER BY k.nama_kategori ASC'
        );
        $jumlahKategori = $queryKategori ? mysqli_num_rows($queryKategori) : 0;
        ?>

        <div class="panel-card">
            <div class="panel-card-header">
                <h2 class="h5 fw-bold mb-0">Daftar Kategori</h2>
                <span class="small text-secondary"><?= $jumlahKategori ?> kategori</span>
            </div>

            <?php if ($jumlahKategori == 0): ?>
                <div class="panel-empty">
                    <p class="mb-3">Belum ada kategori.</p>
                    <a href="index.php?view=input" class="btn btn-dark btn-sm text-uppercase fw-bold">Tambah Kategori</a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="tabel-panel">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Kategori</th>
                                <th>Jumlah Produk</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; ?>
                            <?php while ($kat = mysqli_fetch_assoc($queryKategori)): ?>
                                <tr>
                                    <td data-label="No"><?= $no ?></td>
                                    <td data-label="Kategori" class="fw-semibold"><?= e($kat['nama_kategori']) ?></td>
                                    <td data-label="Jumlah Produk"><?= (int) $kat['jumlah_produk'] ?> produk</td>
                                    <td data-label="Aksi">
                                        <div class="panel-actions justify-content-end">
                                            <a href="index.php?view=edit&id=<?= (int) $kat['id_kategori'] ?>" class="btn btn-outline-dark btn-sm">Edit</a>
                                            <a href="proses.php?proses=delete&id=<?= (int) $kat['id_kategori'] ?>" class="btn btn-outline-danger btn-sm"
                                               onclick="return confirm('Yakin akan menghapus kategori ini?')">Hapus</a>
                                        </div>
                                    </td>
                                </tr>
                                <?php $no++; ?>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
        <?php
        break;

    case 'input':
        ?>
        <div class="panel-card" style="max-width:560px">
            <div class="panel-card-header">
                <h2 class="h5 fw-bold mb-0">Tambah Kategori</h2>
            </div>
            <div class="panel-card-body">
                <form method="post" action="proses.php?proses=insert" class="panel-form">
                    <div class="mb-3">
                        <label for="nama_kategori" class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama_kategori" name="nama_kategori" placeholder="Contoh: Beras" maxlength="50" required>
                        <div class="form-text">Nama kategori harus unik, maksimal 50 karakter.</div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" name="submit" class="btn btn-dark text-uppercase fw-bold">SIMPAN</button>
                        <a href="index.php" class="btn btn-outline-dark text-uppercase fw-bold">KEMBALI</a>
                    </div>
                </form>
            </div>
        </div>
        <?php
        break;

    case 'edit':
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        $query = mysqli_query($db, "SELECT * FROM kategori WHERE id_kategori = $id LIMIT 1");
        $data = $query ? mysqli_fetch_assoc($query) : null;

        if (!$data) {
            echo '<div class="alert alert-danger">Data kategori tidak ditemukan.</div>';
            echo '<a href="index.php" class="btn btn-outline-dark btn-sm text-uppercase fw-bold">Kembali</a>';
            break;
        }
        ?>
        <div class="panel-card" style="max-width:560px">
            <div class="panel-card-header">
                <h2 class="h5 fw-bold mb-0">Edit Kategori</h2>
            </div>
            <div class="panel-card-body">
                <form method="post" action="proses.php?proses=update&id=<?= (int) $data['id_kategori'] ?>" class="panel-form">
                    <div class="mb-3">
                        <label for="nama_kategori" class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama_kategori" name="nama_kategori" value="<?= e($data['nama_kategori']) ?>" maxlength="50" required>
                        <div class="form-text">Nama kategori harus unik, maksimal 50 karakter.</div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" name="submit" class="btn btn-dark text-uppercase fw-bold">SIMPAN</button>
                        <a href="index.php" class="btn btn-outline-dark text-uppercase fw-bold">KEMBALI</a>
                    </div>
                </form>
            </div>
        </div>
        <?php
        break;

    default:
        echo '<div class="alert alert-warning">Halaman tidak ditemukan.</div>';
        break;
}

require_once __DIR__ . '/../../includes/footer_panel.php';
?>
