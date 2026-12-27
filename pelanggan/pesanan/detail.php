<?php
// Halaman detail pesanan, lacak resi & konfirmasi terima pelanggan (US20301, US20302)
require_once __DIR__ . '/../../config/app.php';
cek_role('Pelanggan');

$db = koneksi();
cek_auto_selesai_pesanan($db);
$site = info_site();

$id_pesanan = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$id_user = (int) $_SESSION['id_user'];

if ($id_pesanan <= 0) {
    redirect_ke('pelanggan/pesanan/index.php');
}

$qPesanan = mysqli_query(
    $db,
    "SELECT id_pesanan, tanggal_pesanan, alamat_pengiriman, status_pesanan, tanggal_update
     FROM pesanan
     WHERE id_pesanan = $id_pesanan AND id_pelanggan = $id_user
     LIMIT 1"
);
$pesanan = $qPesanan ? mysqli_fetch_assoc($qPesanan) : null;

if (!$pesanan) {
    $_SESSION['pesan_error'] = 'Pesanan tidak ditemukan.';
    redirect_ke('pelanggan/pesanan/index.php');
}

$qDetail = mysqli_query(
    $db,
    "SELECT dp.jumlah, dp.harga_satuan, pr.nama_produk, pr.jenis, pr.foto, k.nama_kategori
     FROM detail_pesanan dp
     JOIN produk pr ON pr.id_produk = dp.id_produk
     JOIN kategori k ON k.id_kategori = pr.id_kategori
     WHERE dp.id_pesanan = $id_pesanan
     ORDER BY dp.id_detail ASC"
);
$items = [];
$totalTagihan = 0;
if ($qDetail) {
    while ($it = mysqli_fetch_assoc($qDetail)) {
        $it['subtotal_item'] = (int) $it['harga_satuan'] * (int) $it['jumlah'];
        $totalTagihan += $it['subtotal_item'];
        $items[] = $it;
    }
}

$qBayar = mysqli_query(
    $db,
    "SELECT status_pembayaran, tanggal_upload, tanggal_verifikasi
     FROM pembayaran
     WHERE id_pesanan = $id_pesanan
     ORDER BY id_pembayaran DESC
     LIMIT 1"
);
$bayarTerakhir = $qBayar ? mysqli_fetch_assoc($qBayar) : null;
$statusBayar = $bayarTerakhir ? $bayarTerakhir['status_pembayaran'] : 'Belum Unggah';

$qKirim = mysqli_query(
    $db,
    "SELECT kurir, no_resi, tanggal_kirim, estimasi_hari, tanggal_diterima
     FROM pengiriman
     WHERE id_pesanan = $id_pesanan
     LIMIT 1"
);
$pengiriman = $qKirim ? mysqli_fetch_assoc($qKirim) : null;

$qKomplain = mysqli_query(
    $db,
    "SELECT id_komplain FROM komplain WHERE id_pesanan = $id_pesanan LIMIT 1"
);
$adaKomplain = ($qKomplain && mysqli_num_rows($qKomplain) > 0);
$modulKomplainAda = is_file(__DIR__ . '/../komplain/index.php');

$kode = kode_pesanan($pesanan['id_pesanan']);
$active_page = 'pesanan';
$page_title = 'Detail Pesanan ' . $kode . ' - Mitra Talang';
$page_desc = 'Rincian pesanan, status pembayaran, resi pengiriman, dan konfirmasi terima pesanan ' . $kode . '.';

require_once __DIR__ . '/../../includes/head.php';
require_once __DIR__ . '/../../includes/navbar.php';
?>

<main class="py-4 pb-5">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="<?= e(BASE_URL) ?>index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="<?= e(BASE_URL) ?>pelanggan/pesanan/index.php">Pesanan Saya</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= e($kode) ?></li>
            </ol>
        </nav>

        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <p class="label-kecil mb-1">Detail Pesanan</p>
                <h1 class="h2 fw-bold mb-1">Pesanan <?= e($kode) ?></h1>
                <p class="small text-secondary mb-0">Dipesan pada <?= e(tanggal_indonesia($pesanan['tanggal_pesanan'])) ?> <?= e(date('H.i', strtotime($pesanan['tanggal_pesanan']))) ?> WIB</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <span class="badge rounded-pill text-bg-<?= e(badge_status_pembayaran($statusBayar)) ?> px-3 py-2">
                    Pembayaran: <?= e($statusBayar) ?>
                </span>
                <span class="badge rounded-pill text-bg-<?= e(badge_status_pesanan($pesanan['status_pesanan'])) ?> px-3 py-2">
                    Status: <?= e($pesanan['status_pesanan']) ?>
                </span>
            </div>
        </div>

        <div class="row g-4 align-items-start">
            <div class="col-lg-7">
                <!-- Info Pengiriman & Resi -->
                <div class="card p-4 kartu-mtl mb-4">
                    <h2 class="h5 fw-bold pb-3 mb-3 border-bottom">Informasi Pengiriman</h2>

                    <?php if ($pengiriman): ?>
                        <dl class="row small mb-0">
                            <dt class="col-sm-4 text-secondary fw-semibold">Kurir</dt>
                            <dd class="col-sm-8 fw-semibold"><?= e($pengiriman['kurir']) ?></dd>

                            <dt class="col-sm-4 text-secondary fw-semibold">Nomor Resi</dt>
                            <dd class="col-sm-8 d-flex flex-wrap align-items-center gap-2">
                                <strong class="fs-6"><?= e($pengiriman['no_resi']) ?></strong>
                                <button
                                    type="button"
                                    class="btn btn-outline-dark btn-sm py-0 px-2"
                                    id="btn-salin-resi"
                                    data-resi="<?= e($pengiriman['no_resi']) ?>"
                                >
                                    Salin
                                </button>
                            </dd>

                            <dt class="col-sm-4 text-secondary fw-semibold">Tanggal Kirim</dt>
                            <dd class="col-sm-8"><?= e(tanggal_indonesia($pengiriman['tanggal_kirim'])) ?> <?= e(date('H.i', strtotime($pengiriman['tanggal_kirim']))) ?> WIB</dd>

                            <dt class="col-sm-4 text-secondary fw-semibold">Estimasi Tiba</dt>
                            <dd class="col-sm-8 fw-semibold"><?= e(estimasi_tiba_teks($pengiriman['tanggal_kirim'], $pengiriman['estimasi_hari'])) ?></dd>

                            <?php if (!empty($pengiriman['tanggal_diterima'])): ?>
                                <dt class="col-sm-4 text-secondary fw-semibold">Tanggal Diterima</dt>
                                <dd class="col-sm-8 mb-0"><?= e(tanggal_indonesia($pengiriman['tanggal_diterima'])) ?></dd>
                            <?php else: ?>
                                <dt class="col-sm-4 text-secondary fw-semibold">Alamat Tujuan</dt>
                                <dd class="col-sm-8 mb-0"><?= nl2br(e($pesanan['alamat_pengiriman'])) ?></dd>
                            <?php endif; ?>
                        </dl>
                    <?php else: ?>
                        <p class="small text-secondary mb-3">
                            Nomor resi pengiriman belum diinput oleh Admin. Setelah pembayaran valid dan paket dikirim via JNE atau J&amp;T, nomor resi dan estimasi tiba akan tampil di sini.
                        </p>
                        <div class="border-top pt-3 small">
                            <div class="fw-semibold mb-1">Alamat Tujuan Pengiriman</div>
                            <p class="text-secondary mb-0"><?= nl2br(e($pesanan['alamat_pengiriman'])) ?></p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Rincian Produk -->
                <div class="card p-4 kartu-mtl">
                    <h2 class="h5 fw-bold pb-3 mb-3 border-bottom">Rincian Produk</h2>

                    <div class="d-flex flex-column gap-3 mb-3">
                        <?php foreach ($items as $item): ?>
                            <div class="d-flex gap-3 align-items-center small">
                                <img
                                    src="<?= e(produk_foto($item['foto'], $item['nama_kategori'])) ?>"
                                    alt="<?= e($item['nama_produk']) ?>"
                                    class="rounded border bg-light flex-shrink-0"
                                    style="width: 64px; height: 64px; object-fit: cover;"
                                >
                                <div class="flex-grow-1">
                                    <div class="fw-semibold"><?= e($item['nama_produk']) ?></div>
                                    <div class="text-secondary">
                                        <?= e(!empty($item['jenis']) ? $item['jenis'] : '-') ?> &bull; <?= (int) $item['jumlah'] ?> &times; <?= e(rupiah($item['harga_satuan'])) ?>
                                    </div>
                                </div>
                                <strong class="text-nowrap"><?= e(rupiah($item['subtotal_item'])) ?></strong>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                        <span class="fw-bold">Total Tagihan</span>
                        <strong class="fs-4"><?= e(rupiah($totalTagihan)) ?></strong>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card p-4 kartu-mtl mb-4">
                    <h2 class="h5 fw-bold pb-3 mb-3 border-bottom">Status &amp; Tindak Lanjut</h2>

                    <?php if ($pesanan['status_pesanan'] == 'Menunggu Pembayaran'): ?>
                        <?php if ($statusBayar == 'Ditolak'): ?>
                            <div class="alert alert-danger small mb-3" role="alert">
                                Bukti pembayaran sebelumnya ditolak Admin. Silakan unggah ulang bukti transfer yang benar agar pesanan dapat diproses.
                            </div>
                        <?php elseif ($statusBayar == 'Menunggu Verifikasi'): ?>
                            <div class="alert alert-info small mb-3" role="alert">
                                Bukti transfer sudah diunggah dan sedang menunggu verifikasi dari Admin.
                            </div>
                        <?php else: ?>
                            <div class="alert alert-warning small mb-3" role="alert">
                                Pesanan belum dibayar. Silakan transfer ke rekening toko dan unggah bukti pembayaran.
                            </div>
                        <?php endif; ?>
                        <div class="d-grid gap-2">
                            <a href="<?= e(BASE_URL) ?>pelanggan/pembayaran/index.php?id=<?= (int) $pesanan['id_pesanan'] ?>" class="btn btn-dark text-uppercase fw-bold">
                                <?= $statusBayar == 'Ditolak' ? 'Unggah Ulang Bukti Bayar' : 'Lihat Halaman Pembayaran' ?>
                            </a>
                        </div>
                    <?php elseif ($pesanan['status_pesanan'] == 'Diproses'): ?>
                        <div class="alert alert-info small mb-0" role="alert">
                            Pembayaran sudah diverifikasi <strong>Valid</strong>. Pesanan Anda sedang disiapkan dan dikemas oleh Mitra Talang.
                        </div>
                    <?php elseif ($pesanan['status_pesanan'] == 'Dikirim'): ?>
                        <p class="small text-secondary mb-3">
                            Paket sedang dalam perjalanan. Jika barang sudah tiba dengan baik, tekan tombol di bawah ini. Bila tidak ada konfirmasi atau komplain setelah melewati estimasi tiba (<strong><?= e($pengiriman ? estimasi_tiba_teks($pengiriman['tanggal_kirim'], $pengiriman['estimasi_hari']) : '2–7 hari') ?></strong>), pesanan akan selesai otomatis.
                        </p>
                        <form method="post" action="konfirmasi.php" onsubmit="return confirm('Konfirmasi bahwa pesanan <?= e($kode) ?> sudah Anda terima?');">
                            <input type="hidden" name="id_pesanan" value="<?= (int) $pesanan['id_pesanan'] ?>">
                            <button type="submit" class="btn btn-dark w-100 btn-lg text-uppercase fw-bold">
                                Pesanan Diterima
                            </button>
                        </form>
                    <?php elseif ($pesanan['status_pesanan'] == 'Selesai'): ?>
                        <div class="alert alert-success small mb-3" role="alert">
                            Pesanan ini telah <strong>Selesai</strong><?= ($pengiriman && !empty($pengiriman['tanggal_diterima'])) ? ' pada ' . e(tanggal_indonesia($pengiriman['tanggal_diterima'])) : '' ?>. Terima kasih telah berbelanja di Mitra Talang!
                        </div>
                        <div class="d-grid gap-2">
                            <?php if ($modulKomplainAda): ?>
                                <a href="<?= e(BASE_URL) ?>pelanggan/komplain/index.php?id=<?= (int) $pesanan['id_pesanan'] ?>" class="btn btn-outline-dark text-uppercase fw-bold">
                                    <?= $adaKomplain ? 'Lihat Status Komplain' : 'Ajukan Komplain' ?>
                                </a>
                            <?php endif; ?>
                            <a
                                href="<?= e(link_wa('Halo Mitra Talang, saya ingin bertanya atau mengajukan retur untuk pesanan ' . $kode . '.')) ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn btn-wa fw-bold"
                            >
                                Hubungi WhatsApp Retur
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-danger small mb-0" role="alert">
                            Pesanan ini telah dibatalkan.
                        </div>
                    <?php endif; ?>
                </div>

                <div class="d-grid">
                    <a href="<?= e(BASE_URL) ?>pelanggan/pesanan/index.php" class="btn btn-outline-dark text-uppercase fw-bold">
                        Kembali ke Riwayat Pesanan
                    </a>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var btnSalin = document.getElementById('btn-salin-resi');
    if (!btnSalin) return;

    btnSalin.addEventListener('click', function () {
        var resi = btnSalin.getAttribute('data-resi') || '';
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(resi).then(function () {
                btnSalin.textContent = 'Tersalin';
                if (typeof tampilToast === 'function') {
                    tampilToast('Nomor resi disalin: ' + resi);
                }
                setTimeout(function () {
                    btnSalin.textContent = 'Salin';
                }, 1500);
            }).catch(function () {
                if (typeof tampilToast === 'function') {
                    tampilToast('Nomor resi: ' + resi);
                }
            });
        } else if (typeof tampilToast === 'function') {
            tampilToast('Nomor resi: ' + resi);
        }
    });
});
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
