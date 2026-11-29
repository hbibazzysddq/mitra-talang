// javascript khusus halaman katalog produk
var produkAktif = null;
var qtyDetail = 1;

function bukaDetailProduk(btn) {
    var stok = Number(btn.getAttribute('data-stok') || 0);
    produkAktif = {
        id: btn.getAttribute('data-id'),
        nama: btn.getAttribute('data-nama'),
        kategori: btn.getAttribute('data-kategori'),
        harga: Number(btn.getAttribute('data-harga') || 0),
        hargaText: btn.getAttribute('data-harga-text'),
        satuan: btn.getAttribute('data-satuan'),
        stok: stok,
        gambar: btn.getAttribute('data-gambar'),
        deskripsi: btn.getAttribute('data-deskripsi')
    };
    qtyDetail = 1;

    document.getElementById('detail-nama').textContent = produkAktif.nama;
    document.getElementById('detail-kategori').textContent = produkAktif.kategori;
    document.getElementById('detail-harga').textContent = produkAktif.hargaText;
    document.getElementById('detail-satuan').textContent = 'Kemasan: ' + produkAktif.satuan;
    document.getElementById('detail-deskripsi').textContent = produkAktif.deskripsi;
    document.getElementById('detail-gambar').src = produkAktif.gambar;
    document.getElementById('detail-qty').textContent = '1';

    var badge = document.getElementById('detail-stok');
    var btnTambah = document.getElementById('detail-btn-tambah');
    if (stok > 0) {
        badge.textContent = 'Stok Tersedia: ' + stok;
        badge.className = 'badge rounded-pill text-bg-success';
        btnTambah.disabled = false;
        btnTambah.textContent = 'Tambah ke Keranjang';
    } else {
        badge.textContent = 'Stok Habis';
        badge.className = 'badge rounded-pill text-bg-danger';
        btnTambah.disabled = true;
        btnTambah.textContent = 'Stok Habis';
    }

    var linkWa = document.getElementById('detail-wa');
    if (linkWa) {
        var baseUrl = linkWa.getAttribute('data-wa-base');
        var pesan = 'Halo Mitra Talang, saya mau tanya produk ' + produkAktif.nama + ' (' + produkAktif.satuan + ').';
        linkWa.setAttribute('href', baseUrl + '?text=' + encodeURIComponent(pesan));
    }

    var modalEl = document.getElementById('modal-detail');
    if (modalEl && typeof bootstrap !== 'undefined') {
        bootstrap.Modal.getOrCreateInstance(modalEl).show();
    }
}

function ubahQtyDetail(delta) {
    if (!produkAktif) return;
    var maks = produkAktif.stok > 0 ? produkAktif.stok : 99;
    qtyDetail += delta;
    if (qtyDetail < 1) qtyDetail = 1;
    if (qtyDetail > maks) qtyDetail = maks;
    document.getElementById('detail-qty').textContent = String(qtyDetail);
}

function tambahDariDetail() {
    if (!produkAktif || produkAktif.stok <= 0) return;
    tambahKeKeranjang(
        produkAktif.id,
        produkAktif.nama,
        produkAktif.harga,
        produkAktif.satuan,
        produkAktif.gambar,
        qtyDetail
    );

    var modalEl = document.getElementById('modal-detail');
    if (modalEl && typeof bootstrap !== 'undefined') {
        bootstrap.Modal.getOrCreateInstance(modalEl).hide();
    }
}
