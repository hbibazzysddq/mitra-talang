<?php
// Halaman keranjang belanja pelanggan (cek stok real-time & hitung Rupiah otomatis)
require_once __DIR__ . '/../../config/app.php';
cek_role('Pelanggan');

$db = koneksi();
$site = info_site();
$keranjang = ambil_keranjang_detail($db);

$active_page = 'keranjang';
$page_title = 'Keranjang Belanja - Mitra Talang';
$page_desc = 'Kelola item belanja, periksa ketersediaan stok, dan lanjutkan ke checkout.';

require_once __DIR__ . '/../../includes/head.php';
require_once __DIR__ . '/../../includes/navbar.php';
?>

<main class="py-4 pb-5">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="<?= e(BASE_URL) ?>index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="<?= e(BASE_URL) ?>katalog.php">Katalog</a></li>
                <li class="breadcrumb-item active" aria-current="page">Keranjang</li>
            </ol>
        </nav>

        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
            <div>
                <p class="label-kecil mb-1">Belanja Pelanggan</p>
                <h1 class="h2 fw-bold mb-0">Keranjang Belanja</h1>
            </div>
            <?php if (count($keranjang['items']) > 0): ?>
                <a href="<?= e(BASE_URL) ?>katalog.php" class="btn btn-outline-dark btn-sm text-uppercase fw-bold">Tambah Produk Lain</a>
            <?php endif; ?>
        </div>

        <?php if (count($keranjang['items']) == 0): ?>
            <div class="card p-5 text-center kartu-mtl">
                <p class="label-kecil">Keranjang Kosong</p>
                <h2 class="h4 fw-bold mb-2">Belum ada produk di keranjang</h2>
                <p class="text-secondary mb-4">Silakan pilih beras atau bubuk kopi pilihan Mitra Talang dari katalog.</p>
                <div>
                    <a href="<?= e(BASE_URL) ?>katalog.php" class="btn btn-dark px-4 text-uppercase fw-bold">LIHAT KATALOG</a>
                </div>
            </div>
        <?php else: ?>
            <?php if ($keranjang['ada_masalah']): ?>
                <div class="alert alert-danger" role="alert">
                    Beberapa produk di keranjang perlu disesuaikan atau dihapus karena stok berubah atau produk sudah tidak tersedia. Silakan perbaiki sebelum melanjutkan ke checkout.
                </div>
            <?php endif; ?>

            <div class="row g-4 align-items-start">
                <div class="col-lg-8">
                    <form method="post" action="proses.php?proses=update" id="form-keranjang">
                        <div class="d-flex flex-column gap-3">
                            <?php foreach ($keranjang['items'] as $item): ?>
                                <?php
                                $stokInfo = stok_info($item['stok']);
                                $gambar = produk_foto($item['foto'], $item['nama_kategori']);
                                $adaMasalahItem = (!$item['tersedia'] || $item['melebihi_stok']);
                                $maxInput = $item['tersedia'] && $item['stok'] > 0 ? $item['stok'] : 1;
                                ?>
                                <div
                                    class="card p-3 kartu-mtl item-baris-keranjang <?= $adaMasalahItem ? 'border-danger' : '' ?>"
                                    data-id="<?= (int) $item['id_produk'] ?>"
                                    data-harga="<?= (int) $item['harga'] ?>"
                                    data-stok="<?= (int) $item['stok'] ?>"
                                    data-tersedia="<?= $item['tersedia'] ? '1' : '0' ?>"
                                >
                                    <div class="d-flex flex-column flex-sm-row gap-3">
                                        <div class="flex-shrink-0">
                                            <img
                                                src="<?= e($gambar) ?>"
                                                alt="<?= e($item['nama_produk']) ?>"
                                                class="rounded border bg-light"
                                                style="width: 96px; height: 96px; object-fit: cover;"
                                            >
                                        </div>

                                        <div class="flex-grow-1">
                                            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-1">
                                                <div>
                                                    <p class="label-kecil mb-0"><?= e($item['nama_kategori']) ?></p>
                                                    <?php if ($item['tersedia']): ?>
                                                        <a href="<?= e(BASE_URL) ?>detail_produk.php?id=<?= (int) $item['id_produk'] ?>" class="text-decoration-none text-dark">
                                                            <h2 class="h5 fw-bold mb-0"><?= e($item['nama_produk']) ?></h2>
                                                        </a>
                                                    <?php else: ?>
                                                        <h2 class="h5 fw-bold mb-0 text-secondary"><?= e($item['nama_produk']) ?></h2>
                                                    <?php endif; ?>
                                                    <p class="small text-secondary mb-0">
                                                        Kemasan: <?= e($item['jenis']) ?> &bull; Harga: <?= e(rupiah($item['harga'])) ?>
                                                    </p>
                                                </div>

                                                <span class="badge rounded-pill text-bg-<?= e($stokInfo['badge']) ?>">
                                                    <?= e($stokInfo['label']) ?>
                                                </span>
                                            </div>

                                            <?php if ($adaMasalahItem): ?>
                                                <p class="small text-danger fw-semibold mb-2 item-peringatan">
                                                    <?= e($item['pesan_masalah']) ?>
                                                </p>
                                            <?php else: ?>
                                                <p class="small text-danger fw-semibold mb-2 d-none item-peringatan"></p>
                                            <?php endif; ?>

                                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pt-2 mt-2 border-top">
                                                <div class="d-flex align-items-center gap-2">
                                                    <?php if ($item['tersedia'] && $item['stok'] > 0): ?>
                                                        <div class="qty-box">
                                                            <button type="button" class="btn-qty-kurang" aria-label="Kurangi jumlah <?= e($item['nama_produk']) ?>">-</button>
                                                            <input
                                                                type="number"
                                                                name="qty[<?= (int) $item['id_produk'] ?>]"
                                                                value="<?= (int) $item['qty'] ?>"
                                                                min="1"
                                                                max="<?= (int) $maxInput ?>"
                                                                step="1"
                                                                class="form-control form-control-sm border-0 text-center fw-semibold px-1 input-qty-keranjang"
                                                                style="width: 58px;"
                                                                aria-label="Jumlah <?= e($item['nama_produk']) ?>"
                                                                required
                                                            >
                                                            <button type="button" class="btn-qty-tambah" aria-label="Tambah jumlah <?= e($item['nama_produk']) ?>">+</button>
                                                        </div>
                                                    <?php else: ?>
                                                        <span class="small text-secondary">Qty: <?= (int) $item['qty'] ?></span>
                                                    <?php endif; ?>

                                                    <button
                                                        type="submit"
                                                        formaction="proses.php?proses=hapus&id=<?= (int) $item['id_produk'] ?>"
                                                        formnovalidate
                                                        class="btn btn-link btn-sm text-danger text-decoration-none p-0 ms-2"
                                                        onclick="return confirm('Hapus <?= e($item['nama_produk']) ?> dari keranjang?')"
                                                    >
                                                        Hapus
                                                    </button>
                                                </div>

                                                <div class="text-end">
                                                    <div class="small text-secondary">Subtotal</div>
                                                    <strong class="fs-6 item-subtotal"><?= e(rupiah($item['subtotal'])) ?></strong>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
                            <button type="submit" class="btn btn-outline-dark text-uppercase fw-bold" id="btn-simpan-keranjang">
                                Simpan Perubahan Jumlah
                            </button>
                            <button
                                type="submit"
                                formaction="proses.php?proses=kosongkan"
                                formnovalidate
                                class="btn btn-link text-danger text-decoration-none small fw-semibold"
                                onclick="return confirm('Kosongkan seluruh isi keranjang?')"
                            >
                                Kosongkan Keranjang
                            </button>
                        </div>
                    </form>
                </div>

                <div class="col-lg-4">
                    <div class="card p-4 kartu-mtl">
                        <p class="label-kecil mb-1">Ringkasan</p>
                        <h2 class="h5 fw-bold pb-3 mb-3 border-bottom">Ringkasan Belanja</h2>

                        <div class="d-flex justify-content-between align-items-center mb-2 small text-secondary">
                            <span>Total Jumlah Barang</span>
                            <strong class="text-dark" id="ringkasan-qty"><?= (int) $keranjang['total_qty'] ?> item</strong>
                        </div>

                        <div class="d-flex justify-content-between align-items-center pt-3 mt-2 mb-3 border-top">
                            <span class="fw-bold">Total Tagihan</span>
                            <strong class="fs-4" id="ringkasan-total"><?= e(rupiah($keranjang['total_harga'])) ?></strong>
                        </div>

                        <p class="small text-secondary mb-3">
                            Pembayaran menggunakan transfer bank manual<?= !empty($site['nama_bank']) ? ' (' . e($site['nama_bank']) . ')' : '' ?> tanpa potongan atau biaya promo.
                        </p>

                        <p class="small text-warning fw-semibold mb-3 d-none" id="info-belum-simpan">
                            Klik "Simpan Perubahan Jumlah" agar perubahan tersimpan sebelum checkout.
                        </p>

                        <div class="d-grid gap-2">
                            <?php if ($keranjang['ada_masalah']): ?>
                                <button type="button" class="btn btn-dark btn-lg text-uppercase fw-bold" id="btn-checkout" disabled>
                                    Lanjut ke Checkout
                                </button>
                            <?php else: ?>
                                <a
                                    href="<?= e(BASE_URL) ?>pelanggan/checkout/index.php"
                                    class="btn btn-dark btn-lg text-uppercase fw-bold"
                                    id="btn-checkout"
                                >
                                    Lanjut ke Checkout
                                </a>
                            <?php endif; ?>
                            <a href="<?= e(BASE_URL) ?>katalog.php" class="btn btn-outline-dark text-uppercase fw-bold">
                                Tambah Produk Lain
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var barisList = document.querySelectorAll('.item-baris-keranjang');
    if (barisList.length === 0) return;

    var totalQtyEl = document.getElementById('ringkasan-qty');
    var totalHargaEl = document.getElementById('ringkasan-total');
    var btnCheckout = document.getElementById('btn-checkout');
    var infoBelumSimpan = document.getElementById('info-belum-simpan');

    function setCheckoutDisabled(nonaktif) {
        if (!btnCheckout) return;
        if (btnCheckout.tagName === 'BUTTON') {
            btnCheckout.disabled = nonaktif;
            return;
        }
        if (nonaktif) {
            btnCheckout.classList.add('disabled');
            btnCheckout.setAttribute('aria-disabled', 'true');
            btnCheckout.setAttribute('tabindex', '-1');
        } else {
            btnCheckout.classList.remove('disabled');
            btnCheckout.removeAttribute('aria-disabled');
            btnCheckout.removeAttribute('tabindex');
        }
    }

    function hitungUlang(tandaiUbah) {
        var totalQty = 0;
        var totalHarga = 0;
        var adaError = false;

        barisList.forEach(function (baris) {
            var harga = Number(baris.getAttribute('data-harga') || 0);
            var stok = Number(baris.getAttribute('data-stok') || 0);
            var tersedia = baris.getAttribute('data-tersedia') === '1';
            var input = baris.querySelector('.input-qty-keranjang');
            var subtotalEl = baris.querySelector('.item-subtotal');
            var peringatanEl = baris.querySelector('.item-peringatan');

            if (!tersedia || stok <= 0) {
                adaError = true;
                return;
            }

            var qty = parseInt(input ? input.value : '1', 10);
            if (isNaN(qty) || qty < 1) {
                qty = 0;
                adaError = true;
                if (peringatanEl) {
                    peringatanEl.textContent = 'Jumlah minimal adalah 1.';
                    peringatanEl.classList.remove('d-none');
                }
                baris.classList.add('border-danger');
            } else if (qty > stok) {
                adaError = true;
                if (peringatanEl) {
                    peringatanEl.textContent = 'Jumlah melebihi stok tersedia (' + stok + ').';
                    peringatanEl.classList.remove('d-none');
                }
                baris.classList.add('border-danger');
            } else {
                if (peringatanEl) {
                    peringatanEl.textContent = '';
                    peringatanEl.classList.add('d-none');
                }
                baris.classList.remove('border-danger');
            }

            var subtotal = harga * qty;
            if (subtotalEl) {
                subtotalEl.textContent = formatRupiah(subtotal);
            }
            totalQty += qty;
            totalHarga += subtotal;
        });

        if (totalQtyEl) {
            totalQtyEl.textContent = totalQty + ' item';
        }
        if (totalHargaEl) {
            totalHargaEl.textContent = formatRupiah(totalHarga);
        }
        if (tandaiUbah && infoBelumSimpan) {
            infoBelumSimpan.classList.remove('d-none');
        }
        setCheckoutDisabled(adaError || totalQty <= 0);
    }

    barisList.forEach(function (baris) {
        var stok = Number(baris.getAttribute('data-stok') || 0);
        var input = baris.querySelector('.input-qty-keranjang');
        var btnKurang = baris.querySelector('.btn-qty-kurang');
        var btnTambah = baris.querySelector('.btn-qty-tambah');

        if (!input) return;

        if (btnKurang) {
            btnKurang.addEventListener('click', function () {
                var nilai = parseInt(input.value || '1', 10);
                if (isNaN(nilai) || nilai <= 1) {
                    input.value = '1';
                } else {
                    input.value = String(nilai - 1);
                }
                hitungUlang(true);
            });
        }

        if (btnTambah) {
            btnTambah.addEventListener('click', function () {
                var nilai = parseInt(input.value || '1', 10);
                if (isNaN(nilai) || nilai < 1) {
                    nilai = 1;
                } else if (stok > 0 && nilai < stok) {
                    nilai += 1;
                }
                input.value = String(nilai);
                hitungUlang(true);
            });
        }

        input.addEventListener('input', function () {
            hitungUlang(true);
        });
    });

    if (btnCheckout) {
        btnCheckout.addEventListener('click', function (e) {
            if (btnCheckout.getAttribute('aria-disabled') === 'true') {
                e.preventDefault();
            }
        });
    }
});
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
