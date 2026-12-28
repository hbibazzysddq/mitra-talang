<?php
// Halaman checkout & konfirmasi pesanan berhasil (pelanggan)
require_once __DIR__ . '/../../config/app.php';
cek_role('Pelanggan');

$db = koneksi();
$site = info_site();
$view = isset($_GET['view']) ? $_GET['view'] : 'form';
$id_user = (int) $_SESSION['id_user'];

switch ($view) {
    case 'sukses':
        $id_pesanan = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        $queryPesanan = mysqli_query(
            $db,
            "SELECT id_pesanan, tanggal_pesanan, alamat_pengiriman, status_pesanan
             FROM pesanan
             WHERE id_pesanan = $id_pesanan AND id_pelanggan = $id_user
             LIMIT 1"
        );
        $pesanan = $queryPesanan ? mysqli_fetch_assoc($queryPesanan) : null;

        if (!$pesanan) {
            $_SESSION['pesan_error'] = 'Data pesanan tidak ditemukan.';
            redirect_ke('katalog.php');
        }

        $queryDetail = mysqli_query(
            $db,
            "SELECT dp.jumlah, dp.harga_satuan, p.nama_produk, p.jenis
             FROM detail_pesanan dp
             JOIN produk p ON p.id_produk = dp.id_produk
             WHERE dp.id_pesanan = $id_pesanan
             ORDER BY dp.id_detail ASC"
        );
        $items = [];
        $totalTagihan = 0;
        if ($queryDetail) {
            while ($row = mysqli_fetch_assoc($queryDetail)) {
                $row['subtotal'] = (int) $row['harga_satuan'] * (int) $row['jumlah'];
                $totalTagihan += $row['subtotal'];
                $items[] = $row;
            }
        }

        $modulPembayaranAda = is_file(__DIR__ . '/../pembayaran/index.php');

        $active_page = 'keranjang';
        $page_title = 'Pesanan Berhasil - Mitra Talang';
        $page_desc = 'Konfirmasi pesanan berhasil dibuat di Mitra Talang.';

        require_once __DIR__ . '/../../includes/head.php';
        require_once __DIR__ . '/../../includes/navbar.php';
        ?>

        <main class="py-4 pb-5">
            <div class="container">
                <div class="card p-4 p-lg-5 kartu-mtl mx-auto" style="max-width: 760px;">
                    <p class="label-kecil mb-1">Konfirmasi Pesanan</p>
                    <h1 class="h3 fw-bold mb-2">Pesanan Berhasil Dibuat</h1>
                    <p class="text-secondary mb-4">
                        Terima kasih telah memesan di <?= e($site['brand_name']) ?>. Silakan lakukan pembayaran sesuai total tagihan di bawah ini.
                    </p>

                    <div class="row g-3 bg-light rounded border p-3 mb-4 small">
                        <div class="col-sm-4">
                            <div class="text-secondary">Kode Pesanan</div>
                            <strong class="fs-6"><?= e(kode_pesanan($pesanan['id_pesanan'])) ?></strong>
                        </div>
                        <div class="col-sm-4">
                            <div class="text-secondary">Tanggal Pesanan</div>
                            <strong><?= e(tanggal_indonesia($pesanan['tanggal_pesanan'])) ?></strong>
                        </div>
                        <div class="col-sm-4">
                            <div class="text-secondary">Status Pesanan</div>
                            <span class="badge rounded-pill text-bg-warning"><?= e($pesanan['status_pesanan']) ?></span>
                        </div>
                    </div>

                    <div class="mb-4">
                        <h2 class="h6 fw-bold text-uppercase mb-2">Alamat Pengiriman</h2>
                        <p class="text-secondary mb-0"><?= nl2br(e($pesanan['alamat_pengiriman'])) ?></p>
                    </div>

                    <div class="mb-4">
                        <h2 class="h6 fw-bold text-uppercase mb-2">Rincian Pesanan</h2>
                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Produk</th>
                                        <th class="text-end">Harga</th>
                                        <th class="text-center">Qty</th>
                                        <th class="text-end">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($items as $item): ?>
                                        <tr>
                                            <td>
                                                <div class="fw-semibold"><?= e($item['nama_produk']) ?></div>
                                                <div class="small text-secondary"><?= e(!empty($item['jenis']) ? $item['jenis'] : '-') ?></div>
                                            </td>
                                            <td class="text-end"><?= e(rupiah($item['harga_satuan'])) ?></td>
                                            <td class="text-center"><?= (int) $item['jumlah'] ?></td>
                                            <td class="text-end fw-semibold"><?= e(rupiah($item['subtotal'])) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="3" class="text-end pt-3">Total Tagihan</th>
                                        <th class="text-end pt-3 fs-5"><?= e(rupiah($totalTagihan)) ?></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <?php if (!empty($site['nama_bank']) && !empty($site['no_rekening'])): ?>
                        <div class="alert alert-info mb-4">
                            <div class="fw-bold mb-1">Tujuan Transfer Bank Manual</div>
                            <div>Bank: <strong><?= e($site['nama_bank']) ?></strong></div>
                            <div>No. Rekening: <strong><?= e($site['no_rekening']) ?></strong></div>
                            <div>Atas Nama: <strong><?= e($site['atas_nama']) ?></strong></div>
                        </div>
                    <?php endif; ?>

                    <div class="d-flex flex-wrap gap-2">
                        <?php if ($modulPembayaranAda): ?>
                            <a href="<?= e(BASE_URL) ?>pelanggan/pembayaran/index.php?id=<?= (int) $pesanan['id_pesanan'] ?>" class="btn btn-dark px-4 text-uppercase fw-bold">
                                Unggah Bukti Transfer
                            </a>
                        <?php else: ?>
                            <p class="small text-secondary w-100 mb-2">
                                Langkah unggah bukti transfer tersedia melalui modul Pembayaran Pelanggan. Simpan kode pesanan <strong><?= e(kode_pesanan($pesanan['id_pesanan'])) ?></strong> untuk konfirmasi.
                            </p>
                        <?php endif; ?>
                        <a href="<?= e(BASE_URL) ?>katalog.php" class="btn btn-outline-dark px-4 text-uppercase fw-bold">
                            Kembali ke Katalog
                        </a>
                    </div>
                </div>
            </div>
        </main>

        <?php
        require_once __DIR__ . '/../../includes/footer.php';
        break;

    case 'form':
    default:
        $keranjang = ambil_keranjang_detail($db);

        if (count($keranjang['items']) == 0) {
            $_SESSION['pesan_error'] = 'Keranjang belanja masih kosong. Silakan pilih produk terlebih dahulu.';
            redirect_ke('pelanggan/keranjang/index.php');
        }

        if ($keranjang['ada_masalah']) {
            $_SESSION['pesan_error'] = 'Periksa kembali jumlah atau ketersediaan produk di keranjang sebelum checkout.';
            redirect_ke('pelanggan/keranjang/index.php');
        }

        $queryUser = mysqli_query(
            $db,
            "SELECT nama_lengkap, email, no_hp FROM users WHERE id_user = $id_user LIMIT 1"
        );
        $pelanggan = $queryUser ? mysqli_fetch_assoc($queryUser) : null;

        $alamatLama = isset($_SESSION['checkout_alamat_lama']) ? $_SESSION['checkout_alamat_lama'] : '';
        unset($_SESSION['checkout_alamat_lama']);

        $active_page = 'keranjang';
        $page_title = 'Checkout Pesanan - Mitra Talang';
        $page_desc = 'Isi alamat pengiriman dan konfirmasi pesanan Anda di Mitra Talang.';

        require_once __DIR__ . '/../../includes/head.php';
        require_once __DIR__ . '/../../includes/navbar.php';
        ?>

        <main class="py-4 pb-5">
            <div class="container">
                <nav aria-label="breadcrumb" class="mb-3">
                    <ol class="breadcrumb small mb-0">
                        <li class="breadcrumb-item"><a href="<?= e(BASE_URL) ?>index.php">Home</a></li>
                        <li class="breadcrumb-item"><a href="<?= e(BASE_URL) ?>pelanggan/keranjang/index.php">Keranjang</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Checkout</li>
                    </ol>
                </nav>

                <div class="mb-4">
                    <p class="label-kecil mb-1">Langkah Pemesanan</p>
                    <h1 class="h2 fw-bold mb-0">Checkout Pesanan</h1>
                </div>

                <form method="post" action="proses.php?proses=simpan">
                    <div class="row g-4 align-items-start">
                        <div class="col-lg-7">
                            <div class="card p-4 kartu-mtl mb-4">
                                <h2 class="h5 fw-bold pb-3 mb-3 border-bottom">Data Pemesan &amp; Alamat Pengiriman</h2>

                                <dl class="row small mb-3">
                                    <dt class="col-sm-4 text-secondary fw-semibold">Nama Lengkap</dt>
                                    <dd class="col-sm-8 fw-semibold"><?= e($pelanggan ? $pelanggan['nama_lengkap'] : $_SESSION['nama_lengkap']) ?></dd>

                                    <dt class="col-sm-4 text-secondary fw-semibold">Email</dt>
                                    <dd class="col-sm-8"><?= e($pelanggan ? $pelanggan['email'] : $_SESSION['email']) ?></dd>

                                    <dt class="col-sm-4 text-secondary fw-semibold">No. HP / WhatsApp</dt>
                                    <dd class="col-sm-8 mb-0"><?= e(($pelanggan && !empty($pelanggan['no_hp'])) ? $pelanggan['no_hp'] : '-') ?></dd>
                                </dl>

                                <div>
                                    <label for="alamat_pengiriman" class="form-label fw-semibold">
                                        Alamat Tujuan Pengiriman <span class="text-danger">*</span>
                                    </label>
                                    <textarea
                                        class="form-control"
                                        id="alamat_pengiriman"
                                        name="alamat_pengiriman"
                                        rows="4"
                                        minlength="10"
                                        maxlength="1000"
                                        placeholder="Contoh: Jl. Sudirman No. 12, RT 02/RW 01, Kec. Padang Panjang Barat, Kota Padang Panjang, Sumatera Barat 27111"
                                        required
                                    ><?= e($alamatLama) ?></textarea>
                                    <div class="form-text">Tuliskan jalan, nomor rumah, kelurahan, kecamatan, kota, dan kode pos agar pengiriman akurat.</div>
                                </div>
                            </div>

                            <div class="card p-4 kartu-mtl">
                                <h2 class="h5 fw-bold pb-3 mb-3 border-bottom">Metode Pembayaran</h2>
                                <p class="small text-secondary mb-2">
                                    Pembayaran dilakukan melalui <strong>Transfer Bank Manual</strong> setelah pesanan dibuat, lalu unggah bukti transfer untuk diverifikasi Admin.
                                </p>
                                <?php if (!empty($site['nama_bank']) && !empty($site['no_rekening'])): ?>
                                    <div class="bg-light rounded border p-3 small">
                                        <div>Bank: <strong><?= e($site['nama_bank']) ?></strong></div>
                                        <div>No. Rekening: <strong><?= e($site['no_rekening']) ?></strong></div>
                                        <div>Atas Nama: <strong><?= e($site['atas_nama']) ?></strong></div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="col-lg-5">
                            <div class="card p-4 kartu-mtl">
                                <h2 class="h5 fw-bold pb-3 mb-3 border-bottom">Ringkasan Pesanan</h2>

                                <div class="d-flex flex-column gap-3 mb-3">
                                    <?php foreach ($keranjang['items'] as $item): ?>
                                        <div class="d-flex justify-content-between align-items-start gap-2 small">
                                            <div>
                                                <div class="fw-semibold"><?= e($item['nama_produk']) ?></div>
                                                <div class="text-secondary">
                                                    <?= e($item['jenis']) ?> &bull; <?= (int) $item['qty'] ?> &times; <?= e(rupiah($item['harga'])) ?>
                                                </div>
                                            </div>
                                            <strong class="text-nowrap"><?= e(rupiah($item['subtotal'])) ?></strong>
                                        </div>
                                    <?php endforeach; ?>
                                </div>

                                <div class="d-flex justify-content-between align-items-center pt-3 border-top mb-2 small text-secondary">
                                    <span>Total Jumlah Barang</span>
                                    <strong class="text-dark"><?= (int) $keranjang['total_qty'] ?> item</strong>
                                </div>

                                <div class="d-flex justify-content-between align-items-center pt-2 border-top mb-4">
                                    <span class="fw-bold">Total Tagihan</span>
                                    <strong class="fs-4"><?= e(rupiah($keranjang['total_harga'])) ?></strong>
                                </div>

                                <div class="d-grid gap-2">
                                    <button type="submit" name="submit" class="btn btn-dark btn-lg text-uppercase fw-bold">
                                        Buat Pesanan
                                    </button>
                                    <a href="<?= e(BASE_URL) ?>pelanggan/keranjang/index.php" class="btn btn-outline-dark text-uppercase fw-bold">
                                        Kembali ke Keranjang
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </main>

        <?php
        require_once __DIR__ . '/../../includes/footer.php';
        break;
}
