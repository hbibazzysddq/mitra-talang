<?php
// CRUD produk beras dan kopi (panel Admin) - pola switch ($view)
require_once __DIR__ . '/../../config/app.php';
cek_role('Admin');

$db = koneksi();
$view = isset($_GET['view']) ? $_GET['view'] : 'list';

$kategoriList = [];
$queryKategori = mysqli_query($db, 'SELECT * FROM kategori ORDER BY nama_kategori ASC');
if ($queryKategori) {
    while ($rowKat = mysqli_fetch_assoc($queryKategori)) {
        $kategoriList[] = $rowKat;
    }
}

$panel_title = 'Kelola Produk';
$panel_subtitle = 'Tambah, ubah, dan hapus produk beras serta bubuk kopi.';
$panel_active = 'produk';
if ($view == 'list') {
    $panel_actions = '<a href="' . e(BASE_URL) . 'admin/produk/index.php?view=input" class="btn btn-dark btn-sm text-uppercase fw-bold">Tambah Produk</a>';
} else {
    $panel_actions = '<a href="' . e(BASE_URL) . 'admin/produk/index.php" class="btn btn-outline-dark btn-sm text-uppercase fw-bold">Kembali</a>';
}

require_once __DIR__ . '/../../includes/header_panel.php';

switch ($view) {
    case 'list':
        $cari = isset($_GET['q']) ? trim($_GET['q']) : '';
        $filterKategori = isset($_GET['kategori']) ? (int) $_GET['kategori'] : 0;

        $sql = 'SELECT p.*, k.nama_kategori, COALESCE(s.jumlah, 0) AS jumlah_stok, s.tanggal_update
                FROM produk p
                JOIN kategori k ON k.id_kategori = p.id_kategori
                LEFT JOIN stok s ON s.id_produk = p.id_produk
                WHERE p.aktif = 1';

        if ($cari != '') {
            $cari_esc = mysqli_real_escape_string($db, $cari);
            $sql .= " AND (p.nama_produk LIKE '%$cari_esc%' OR p.jenis LIKE '%$cari_esc%' OR p.deskripsi LIKE '%$cari_esc%')";
        }
        if ($filterKategori > 0) {
            $sql .= " AND p.id_kategori = $filterKategori";
        }
        $sql .= ' ORDER BY p.unggulan DESC, p.id_produk DESC';

        $queryProduk = mysqli_query($db, $sql);
        $jumlahProduk = $queryProduk ? mysqli_num_rows($queryProduk) : 0;
        ?>

        <?php if (isset($_GET['status'])): ?>
            <?php if ($_GET['status'] == 'sukses'): ?>
                <div class="alert alert-success">Data produk berhasil disimpan.</div>
            <?php elseif ($_GET['status'] == 'hapus'): ?>
                <div class="alert alert-success">Data produk berhasil dihapus dari katalog.</div>
            <?php elseif (empty($pesanError)): ?>
                <div class="alert alert-danger">Data produk gagal diproses.</div>
            <?php endif; ?>
        <?php endif; ?>

        <div class="panel-card mb-4">
            <div class="panel-card-body">
                <form method="GET" action="index.php" class="row g-2 align-items-end panel-form">
                    <div class="col-md-5">
                        <label for="q" class="form-label">Cari Produk</label>
                        <input type="search" id="q" name="q" class="form-control" value="<?= e($cari) ?>" placeholder="Nama produk atau jenis...">
                    </div>
                    <div class="col-md-4">
                        <label for="kategori" class="form-label">Kategori</label>
                        <select id="kategori" name="kategori" class="form-select">
                            <option value="">Semua kategori</option>
                            <?php foreach ($kategoriList as $kat): ?>
                                <option value="<?= (int) $kat['id_kategori'] ?>" <?= $filterKategori == (int) $kat['id_kategori'] ? 'selected' : '' ?>>
                                    <?= e($kat['nama_kategori']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-dark text-uppercase fw-bold flex-grow-1">CARI</button>
                        <a href="index.php" class="btn btn-outline-dark text-uppercase fw-bold">RESET</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="panel-card">
            <div class="panel-card-header">
                <h2 class="h5 fw-bold mb-0">Daftar Produk Aktif</h2>
                <span class="small text-secondary"><?= $jumlahProduk ?> produk ditampilkan</span>
            </div>

            <?php if ($jumlahProduk == 0): ?>
                <div class="panel-empty">
                    <p class="mb-3">Tidak ada produk yang cocok dengan pencarian.</p>
                    <a href="index.php?view=input" class="btn btn-dark btn-sm text-uppercase fw-bold">Tambah Produk</a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="tabel-panel">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Penanda</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($p = mysqli_fetch_assoc($queryProduk)): ?>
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
                                    <td data-label="Harga"><?= e(rupiah($p['harga'])) ?></td>
                                    <td data-label="Stok">
                                        <span class="badge-soft badge-soft-<?= e($stokProduk['badge']) ?>"><?= e($stokProduk['label']) ?></span>
                                    </td>
                                    <td data-label="Penanda">
                                        <?php if (!empty($p['unggulan'])): ?>
                                            <span class="badge-soft badge-soft-info">Unggulan</span>
                                        <?php else: ?>
                                            <span class="badge-soft badge-soft-muted">Reguler</span>
                                        <?php endif; ?>
                                    </td>
                                    <td data-label="Aksi">
                                        <div class="panel-actions justify-content-end">
                                            <a href="index.php?view=edit&id=<?= (int) $p['id_produk'] ?>" class="btn btn-outline-dark btn-sm">Edit</a>
                                            <a href="proses.php?proses=delete&id=<?= (int) $p['id_produk'] ?>" class="btn btn-outline-danger btn-sm"
                                               onclick="return confirm('Yakin akan menghapus produk ini?')">Hapus</a>
                                        </div>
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

    case 'input':
        ?>
        <form method="post" action="proses.php?proses=insert" enctype="multipart/form-data" class="panel-form">
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="panel-card">
                        <div class="panel-card-header">
                            <h2 class="h5 fw-bold mb-0">Tambah Produk</h2>
                        </div>
                        <div class="panel-card-body">
                            <div class="mb-3">
                                <label for="nama_produk" class="form-label">Nama Produk <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nama_produk" name="nama_produk" placeholder="Contoh: Beras Solok" maxlength="100" required>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="id_kategori" class="form-label">Kategori <span class="text-danger">*</span></label>
                                    <select id="id_kategori" name="id_kategori" class="form-select" required>
                                        <option value="">Pilih kategori</option>
                                        <?php foreach ($kategoriList as $kat): ?>
                                            <option value="<?= (int) $kat['id_kategori'] ?>"><?= e($kat['nama_kategori']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="jenis" class="form-label">Jenis / Kemasan</label>
                                    <input type="text" class="form-control" id="jenis" name="jenis" placeholder="Contoh: 5 kg" maxlength="50">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="deskripsi" class="form-label">Deskripsi</label>
                                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="5" placeholder="Jelaskan keunggulan dan isi produk..."></textarea>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="harga" class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="harga" name="harga" min="0" step="1" placeholder="75000" required>
                                    <div class="form-text">Harga tidak boleh kosong atau negatif.</div>
                                </div>
                                <div class="col-md-6">
                                    <label for="stok" class="form-label">Stok Awal <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="stok" name="stok" value="0" min="0" step="1" required>
                                    <div class="form-text">Jumlah stok awal produk.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="panel-card">
                        <div class="panel-card-header">
                            <h2 class="h5 fw-bold mb-0">Foto &amp; Penanda</h2>
                        </div>
                        <div class="panel-card-body">
                            <div class="mb-3">
                                <label for="foto" class="form-label">Foto Produk</label>
                                <input type="file" class="form-control" id="foto" name="foto" accept="image/jpeg,image/png,image/webp">
                                <div class="form-text">JPG, PNG, atau WEBP. Maksimal 2 MB.</div>
                            </div>

                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" id="unggulan" name="unggulan" value="1">
                                <label class="form-check-label" for="unggulan">Tampilkan sebagai produk unggulan di beranda</label>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" name="submit" class="btn btn-dark text-uppercase fw-bold">SIMPAN PRODUK</button>
                                <a href="index.php" class="btn btn-outline-dark text-uppercase fw-bold">BATAL</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        <?php
        break;

    case 'edit':
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        $query = mysqli_query(
            $db,
            "SELECT p.*, k.nama_kategori, COALESCE(s.jumlah, 0) AS jumlah_stok
             FROM produk p
             JOIN kategori k ON k.id_kategori = p.id_kategori
             LEFT JOIN stok s ON s.id_produk = p.id_produk
             WHERE p.id_produk = $id AND p.aktif = 1
             LIMIT 1"
        );
        $data = $query ? mysqli_fetch_assoc($query) : null;

        if (!$data) {
            echo '<div class="alert alert-danger">Produk tidak ditemukan atau sudah dihapus.</div>';
            echo '<a href="index.php" class="btn btn-outline-dark btn-sm text-uppercase fw-bold">Kembali</a>';
            break;
        }
        ?>
        <form method="post" action="proses.php?proses=update&id=<?= (int) $data['id_produk'] ?>" enctype="multipart/form-data" class="panel-form">
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="panel-card">
                        <div class="panel-card-header">
                            <h2 class="h5 fw-bold mb-0">Edit Produk</h2>
                        </div>
                        <div class="panel-card-body">
                            <div class="mb-3">
                                <label for="nama_produk" class="form-label">Nama Produk <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nama_produk" name="nama_produk" value="<?= e($data['nama_produk']) ?>" maxlength="100" required>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="id_kategori" class="form-label">Kategori <span class="text-danger">*</span></label>
                                    <select id="id_kategori" name="id_kategori" class="form-select" required>
                                        <option value="">Pilih kategori</option>
                                        <?php foreach ($kategoriList as $kat): ?>
                                            <option value="<?= (int) $kat['id_kategori'] ?>" <?= (int) $data['id_kategori'] == (int) $kat['id_kategori'] ? 'selected' : '' ?>>
                                                <?= e($kat['nama_kategori']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="jenis" class="form-label">Jenis / Kemasan</label>
                                    <input type="text" class="form-control" id="jenis" name="jenis" value="<?= e(isset($data['jenis']) ? $data['jenis'] : '') ?>" maxlength="50">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="deskripsi" class="form-label">Deskripsi</label>
                                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="5"><?= e(isset($data['deskripsi']) ? $data['deskripsi'] : '') ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="harga" class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="harga" name="harga" value="<?= (int) $data['harga'] ?>" min="0" step="1" required>
                                <div class="form-text">Harga tidak boleh kosong atau negatif.</div>
                            </div>

                            <div class="alert alert-info mb-0">
                                Stok saat ini: <strong><?= (int) $data['jumlah_stok'] ?></strong>.
                                <a href="<?= e(BASE_URL) ?>admin/stok/index.php" class="alert-link">Ubah stok melalui menu Stok</a>.
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="panel-card">
                        <div class="panel-card-header">
                            <h2 class="h5 fw-bold mb-0">Foto &amp; Penanda</h2>
                        </div>
                        <div class="panel-card-body">
                            <div class="mb-3">
                                <p class="form-label mb-2">Foto Saat Ini</p>
                                <img src="<?= e(produk_foto($data['foto'], $data['nama_kategori'])) ?>" alt="Foto <?= e($data['nama_produk']) ?>" class="img-fluid rounded border mb-3" style="max-height:160px;object-fit:cover">
                                <label for="foto" class="form-label">Ganti Foto (opsional)</label>
                                <input type="file" class="form-control" id="foto" name="foto" accept="image/jpeg,image/png,image/webp">
                                <div class="form-text">JPG, PNG, atau WEBP. Maksimal 2 MB.</div>
                            </div>

                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" id="unggulan" name="unggulan" value="1" <?= !empty($data['unggulan']) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="unggulan">Tampilkan sebagai produk unggulan di beranda</label>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" name="submit" class="btn btn-dark text-uppercase fw-bold">SIMPAN PERUBAHAN</button>
                                <a href="index.php" class="btn btn-outline-dark text-uppercase fw-bold">BATAL</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        <?php
        break;

    default:
        echo '<div class="alert alert-warning">Halaman tidak ditemukan.</div>';
        break;
}

require_once __DIR__ . '/../../includes/footer_panel.php';
?>
