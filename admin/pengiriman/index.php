<?php
// Halaman kelola pengiriman & input kurir JNE/J&T, nomor resi, estimasi manual 2–7 hari (US10402)
require_once __DIR__ . '/../../config/app.php';
cek_role('Admin');

$db = koneksi();
cek_auto_selesai_pesanan($db);

$idInput = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$view = $idInput > 0 ? 'input' : (isset($_GET['view']) ? $_GET['view'] : 'list');

$panel_title = 'Kelola Pengiriman';
$panel_subtitle = 'Pilih kurir JNE atau J&T, input nomor resi, dan isi estimasi tiba manual (2–7 hari).';
$panel_active = 'pengiriman';

// Validasi data pesanan sebelum header HTML bila membuka form input/edit resi
$pesananInput = null;
$itemInput = [];
$kirimInput = null;

if ($view == 'input') {
    if ($idInput <= 0) {
        $_SESSION['pesan_error'] = 'Data pesanan tidak valid.';
        redirect_ke('admin/pengiriman/index.php');
    }

    $qPesanan = mysqli_query(
        $db,
        "SELECT p.id_pesanan, p.tanggal_pesanan, p.alamat_pengiriman, p.status_pesanan,
                u.nama_lengkap AS nama_pelanggan, u.email AS email_pelanggan, u.no_hp AS hp_pelanggan
         FROM pesanan p
         JOIN users u ON u.id_user = p.id_pelanggan
         WHERE p.id_pesanan = $idInput
         LIMIT 1"
    );
    $pesananInput = $qPesanan ? mysqli_fetch_assoc($qPesanan) : null;

    if (!$pesananInput) {
        $_SESSION['pesan_error'] = 'Data pesanan tidak ditemukan.';
        redirect_ke('admin/pengiriman/index.php');
    }

    $qIt = mysqli_query(
        $db,
        "SELECT dp.jumlah, pr.nama_produk, pr.jenis
         FROM detail_pesanan dp
         JOIN produk pr ON pr.id_produk = dp.id_produk
         WHERE dp.id_pesanan = $idInput
         ORDER BY dp.id_detail ASC"
    );
    if ($qIt) {
        while ($rowIt = mysqli_fetch_assoc($qIt)) {
            $itemInput[] = $rowIt;
        }
    }

    $qKirim = mysqli_query(
        $db,
        "SELECT id_pengiriman, kurir, no_resi, tanggal_kirim, estimasi_hari, tanggal_diterima
         FROM pengiriman
         WHERE id_pesanan = $idInput
         LIMIT 1"
    );
    $kirimInput = $qKirim ? mysqli_fetch_assoc($qKirim) : null;

    $kode = kode_pesanan($pesananInput['id_pesanan']);
    $panel_title = ($kirimInput ? 'Perbarui Resi ' : 'Input Pengiriman ') . $kode;
    $panel_subtitle = 'Input manual kurir JNE/J&T, nomor resi, dan estimasi hari (tanpa API kurir).';
    $panel_actions = '<a href="' . e(BASE_URL) . 'admin/pengiriman/index.php" class="btn btn-outline-dark btn-sm text-uppercase fw-bold">Kembali ke Daftar</a>';
}

require_once __DIR__ . '/../../includes/header_panel.php';

switch ($view) {
    case 'input':
        $kode = kode_pesanan($pesananInput['id_pesanan']);
        $softPesanan = badge_soft_panel(badge_status_pesanan($pesananInput['status_pesanan']));
        $bisaEdit = in_array($pesananInput['status_pesanan'], ['Diproses', 'Dikirim']);
        $kurirTerpilih = $kirimInput ? $kirimInput['kurir'] : '';
        $resiTerisi = $kirimInput ? $kirimInput['no_resi'] : '';
        $estimasiTerpilih = $kirimInput ? (int) $kirimInput['estimasi_hari'] : 3;
        ?>

        <div class="row g-4 align-items-start">
            <div class="col-lg-6">
                <div class="panel-card mb-4">
                    <div class="panel-card-header">
                        <h2 class="h5 fw-bold mb-0">Ringkasan Pesanan <?= e($kode) ?></h2>
                        <span class="badge-soft badge-soft-<?= e($softPesanan) ?>"><?= e($pesananInput['status_pesanan']) ?></span>
                    </div>
                    <div class="panel-card-body">
                        <dl class="row small mb-3">
                            <dt class="col-sm-4 text-secondary fw-semibold">Pelanggan</dt>
                            <dd class="col-sm-8">
                                <div class="fw-semibold"><?= e($pesananInput['nama_pelanggan']) ?></div>
                                <div class="text-secondary">
                                    <?= e(!empty($pesananInput['hp_pelanggan']) ? $pesananInput['hp_pelanggan'] : $pesananInput['email_pelanggan']) ?>
                                </div>
                            </dd>

                            <dt class="col-sm-4 text-secondary fw-semibold">Tanggal Pesanan</dt>
                            <dd class="col-sm-8"><?= e(tanggal_indonesia($pesananInput['tanggal_pesanan'])) ?></dd>

                            <dt class="col-sm-4 text-secondary fw-semibold">Alamat Tujuan</dt>
                            <dd class="col-sm-8 mb-0"><?= nl2br(e($pesananInput['alamat_pengiriman'])) ?></dd>
                        </dl>

                        <div class="border-top pt-3 small">
                            <div class="fw-semibold mb-2">Daftar Produk yang Dikemas</div>
                            <?php if (count($itemInput) == 0): ?>
                                <p class="text-secondary mb-0">Tidak ada rincian produk.</p>
                            <?php else: ?>
                                <ul class="mb-0 ps-3">
                                    <?php foreach ($itemInput as $it): ?>
                                        <li>
                                            <strong><?= e($it['nama_produk']) ?></strong>
                                            <?= !empty($it['jenis']) ? ' (' . e($it['jenis']) . ')' : '' ?>
                                            &mdash; <?= (int) $it['jumlah'] ?> pcs
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <?php if ($kirimInput): ?>
                    <div class="panel-card">
                        <div class="panel-card-header">
                            <h2 class="h6 fw-bold mb-0">Data Pengiriman Tersimpan</h2>
                        </div>
                        <div class="panel-card-body small">
                            <div>Kurir: <strong><?= e($kirimInput['kurir']) ?></strong></div>
                            <div>No. Resi: <strong><?= e($kirimInput['no_resi']) ?></strong></div>
                            <div>Tanggal Kirim: <?= e(tanggal_indonesia($kirimInput['tanggal_kirim'])) ?> <?= e(date('H.i', strtotime($kirimInput['tanggal_kirim']))) ?> WIB</div>
                            <div>Estimasi Tiba: <strong><?= e(estimasi_tiba_teks($kirimInput['tanggal_kirim'], $kirimInput['estimasi_hari'])) ?></strong></div>
                            <?php if (!empty($kirimInput['tanggal_diterima'])): ?>
                                <div>Diterima pada: <?= e(tanggal_indonesia($kirimInput['tanggal_diterima'])) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <div class="col-lg-6">
                <div class="panel-card">
                    <div class="panel-card-header">
                        <h2 class="h5 fw-bold mb-0">Form Data Pengiriman</h2>
                    </div>
                    <div class="panel-card-body">
                        <?php if (!$bisaEdit): ?>
                            <div class="alert alert-warning small mb-3" role="alert">
                                Input atau perubahan resi hanya dapat dilakukan pada pesanan berstatus <strong>Diproses</strong> atau <strong>Dikirim</strong>. Status saat ini: <strong><?= e($pesananInput['status_pesanan']) ?></strong>.
                            </div>
                        <?php else: ?>
                            <p class="small text-secondary mb-3">
                                Setelah disimpan, status pesanan akan otomatis berubah menjadi <strong>Dikirim</strong> dan nomor resi langsung tampil di riwayat pesanan pelanggan.
                            </p>
                        <?php endif; ?>

                        <form method="post" action="proses.php?proses=simpan" class="panel-form">
                            <input type="hidden" name="id_pesanan" value="<?= (int) $pesananInput['id_pesanan'] ?>">

                            <div class="mb-3">
                                <label for="kurir" class="form-label">Jasa Pengiriman (Kurir) <span class="text-danger">*</span></label>
                                <select class="form-select" id="kurir" name="kurir" <?= $bisaEdit ? 'required' : 'disabled' ?>>
                                    <option value="">-- Pilih Kurir --</option>
                                    <option value="JNE" <?= $kurirTerpilih == 'JNE' ? 'selected' : '' ?>>JNE</option>
                                    <option value="J&T" <?= $kurirTerpilih == 'J&T' ? 'selected' : '' ?>>J&amp;T</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="no_resi" class="form-label">Nomor Resi <span class="text-danger">*</span></label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="no_resi"
                                    name="no_resi"
                                    value="<?= e($resiTerisi) ?>"
                                    minlength="5"
                                    maxlength="50"
                                    placeholder="Contoh: JNE1234567890"
                                    <?= $bisaEdit ? 'required' : 'disabled' ?>
                                >
                                <div class="form-text">Masukkan nomor resi sesuai bukti kirim ekspedisi (5–50 karakter).</div>
                            </div>

                            <div class="mb-4">
                                <label for="estimasi_hari" class="form-label">Estimasi Tiba Manual (2–7 Hari) <span class="text-danger">*</span></label>
                                <select class="form-select" id="estimasi_hari" name="estimasi_hari" <?= $bisaEdit ? 'required' : 'disabled' ?>>
                                    <?php for ($h = 2; $h <= 7; $h++): ?>
                                        <option value="<?= $h ?>" <?= $estimasiTerpilih == $h ? 'selected' : '' ?>>
                                            <?= $h ?> hari
                                        </option>
                                    <?php endfor; ?>
                                </select>
                                <div class="form-text">Digunakan untuk perkiraan tiba pelanggan dan batas auto-selesai bila tidak ada konfirmasi atau komplain.</div>
                            </div>

                            <div class="d-flex flex-wrap gap-2">
                                <button type="submit" class="btn btn-dark text-uppercase fw-bold" <?= $bisaEdit ? '' : 'disabled' ?>>
                                    <?= $kirimInput ? 'Perbarui Resi Pengiriman' : 'Simpan & Tandai Dikirim' ?>
                                </button>
                                <a href="<?= e(BASE_URL) ?>admin/pesanan/index.php?view=detail&id=<?= (int) $pesananInput['id_pesanan'] ?>" class="btn btn-outline-dark text-uppercase fw-bold">
                                    Detail Pesanan
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php
        break;

    case 'list':
    default:
        $filter = isset($_GET['filter']) ? $_GET['filter'] : 'siap';
        $petaFilter = [
            'siap' => "p.status_pesanan = 'Diproses'",
            'dikirim' => "p.status_pesanan = 'Dikirim'",
            'selesai' => "p.status_pesanan = 'Selesai'",
            'semua' => "p.status_pesanan IN ('Diproses', 'Dikirim', 'Selesai')",
        ];
        if (!isset($petaFilter[$filter])) {
            $filter = 'siap';
        }
        $whereSql = $petaFilter[$filter];

        $stat = ['siap' => 0, 'dikirim' => 0, 'selesai' => 0, 'semua' => 0];
        $qStat = mysqli_query(
            $db,
            "SELECT status_pesanan, COUNT(*) AS total
             FROM pesanan
             WHERE status_pesanan IN ('Diproses', 'Dikirim', 'Selesai')
             GROUP BY status_pesanan"
        );
        if ($qStat) {
            while ($rs = mysqli_fetch_assoc($qStat)) {
                $jml = (int) $rs['total'];
                $stat['semua'] += $jml;
                if ($rs['status_pesanan'] == 'Diproses') {
                    $stat['siap'] = $jml;
                } elseif ($rs['status_pesanan'] == 'Dikirim') {
                    $stat['dikirim'] = $jml;
                } elseif ($rs['status_pesanan'] == 'Selesai') {
                    $stat['selesai'] = $jml;
                }
            }
        }

        $qList = mysqli_query(
            $db,
            "SELECT p.id_pesanan, p.tanggal_pesanan, p.alamat_pengiriman, p.status_pesanan,
                    u.nama_lengkap AS nama_pelanggan, u.no_hp AS hp_pelanggan,
                    pg.id_pengiriman, pg.kurir, pg.no_resi, pg.tanggal_kirim, pg.estimasi_hari, pg.tanggal_diterima
             FROM pesanan p
             JOIN users u ON u.id_user = p.id_pelanggan
             LEFT JOIN pengiriman pg ON pg.id_pesanan = p.id_pesanan
             WHERE $whereSql
             GROUP BY p.id_pesanan, p.tanggal_pesanan, p.alamat_pengiriman, p.status_pesanan,
                      u.nama_lengkap, u.no_hp, pg.id_pengiriman, pg.kurir, pg.no_resi,
                      pg.tanggal_kirim, pg.estimasi_hari, pg.tanggal_diterima
             ORDER BY p.id_pesanan DESC"
        );
        $jumlahBaris = $qList ? mysqli_num_rows($qList) : 0;
        ?>

        <div class="row g-3 mb-4">
            <div class="col-sm-4">
                <div class="stat-card">
                    <p class="stat-label">Siap Dikirim (Diproses)</p>
                    <div class="stat-value <?= $stat['siap'] > 0 ? 'teks-warning' : 'teks-success' ?>"><?= $stat['siap'] ?></div>
                    <p class="stat-note">Menunggu input resi</p>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="stat-card">
                    <p class="stat-label">Sedang Dikirim</p>
                    <div class="stat-value"><?= $stat['dikirim'] ?></div>
                    <p class="stat-note">Dalam perjalanan kurir</p>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="stat-card">
                    <p class="stat-label">Selesai Diterima</p>
                    <div class="stat-value teks-success"><?= $stat['selesai'] ?></div>
                    <p class="stat-note">Konfirmasi / auto-selesai</p>
                </div>
            </div>
        </div>

        <div class="panel-card">
            <div class="panel-card-header">
                <ul class="nav nav-pills gap-1 small">
                    <li class="nav-item"><a class="nav-link py-1 px-3 <?= $filter == 'siap' ? 'active' : '' ?>" href="?filter=siap">Siap Dikirim (<?= $stat['siap'] ?>)</a></li>
                    <li class="nav-item"><a class="nav-link py-1 px-3 <?= $filter == 'dikirim' ? 'active' : '' ?>" href="?filter=dikirim">Dikirim (<?= $stat['dikirim'] ?>)</a></li>
                    <li class="nav-item"><a class="nav-link py-1 px-3 <?= $filter == 'selesai' ? 'active' : '' ?>" href="?filter=selesai">Selesai (<?= $stat['selesai'] ?>)</a></li>
                    <li class="nav-item"><a class="nav-link py-1 px-3 <?= $filter == 'semua' ? 'active' : '' ?>" href="?filter=semua">Semua (<?= $stat['semua'] ?>)</a></li>
                </ul>
                <span class="small text-secondary"><?= $jumlahBaris ?> pesanan</span>
            </div>

            <?php if ($jumlahBaris == 0): ?>
                <div class="panel-empty">
                    <p class="mb-0">
                        <?= $filter == 'siap' ? 'Tidak ada pesanan yang menunggu pengiriman saat ini.' : 'Belum ada data pengiriman pada filter ini.' ?>
                    </p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="tabel-panel">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Pelanggan &amp; Tujuan</th>
                                <th>Status</th>
                                <th>Kurir &amp; No. Resi</th>
                                <th>Estimasi Tiba</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($qList)): ?>
                                <?php
                                $softP = badge_soft_panel(badge_status_pesanan($row['status_pesanan']));
                                $bisaInput = in_array($row['status_pesanan'], ['Diproses', 'Dikirim']);
                                ?>
                                <tr>
                                    <td data-label="Kode" class="fw-bold"><?= e(kode_pesanan($row['id_pesanan'])) ?></td>
                                    <td data-label="Pelanggan & Tujuan">
                                        <div class="fw-semibold"><?= e($row['nama_pelanggan']) ?></div>
                                        <div class="small text-secondary"><?= e(ringkas($row['alamat_pengiriman'], 60)) ?></div>
                                    </td>
                                    <td data-label="Status">
                                        <span class="badge-soft badge-soft-<?= e($softP) ?>"><?= e($row['status_pesanan']) ?></span>
                                    </td>
                                    <td data-label="Kurir & No. Resi">
                                        <?php if (!empty($row['kurir'])): ?>
                                            <div class="fw-semibold"><?= e($row['kurir']) ?></div>
                                            <div class="small text-secondary"><?= e($row['no_resi']) ?></div>
                                        <?php else: ?>
                                            <span class="small text-secondary">Belum diinput</span>
                                        <?php endif; ?>
                                    </td>
                                    <td data-label="Estimasi Tiba">
                                        <?php if (!empty($row['tanggal_kirim'])): ?>
                                            <div><?= e(estimasi_tiba_teks($row['tanggal_kirim'], $row['estimasi_hari'])) ?></div>
                                            <div class="small text-secondary">Kirim: <?= e(tanggal_indonesia($row['tanggal_kirim'])) ?></div>
                                        <?php else: ?>
                                            <span class="small text-secondary">&mdash;</span>
                                        <?php endif; ?>
                                    </td>
                                    <td data-label="Aksi">
                                        <div class="panel-actions justify-content-end">
                                            <?php if ($bisaInput): ?>
                                                <a href="?id=<?= (int) $row['id_pesanan'] ?>" class="btn <?= empty($row['kurir']) ? 'btn-dark' : 'btn-outline-dark' ?> btn-sm fw-bold">
                                                    <?= empty($row['kurir']) ? 'Input Resi' : 'Ubah Resi' ?>
                                                </a>
                                            <?php endif; ?>
                                            <a href="<?= e(BASE_URL) ?>admin/pesanan/index.php?view=detail&id=<?= (int) $row['id_pesanan'] ?>" class="btn btn-outline-dark btn-sm">
                                                Detail
                                            </a>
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
}

require_once __DIR__ . '/../../includes/footer_panel.php';
