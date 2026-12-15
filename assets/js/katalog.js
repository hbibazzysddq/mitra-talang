// Interaksi halaman detail produk: stepper jumlah & tambah ke keranjang
var produkDetail = null;
var qtyDetail = 1;

document.addEventListener('DOMContentLoaded', function () {
    var data = document.getElementById('detail-produk-data');
    if (!data) return;

    produkDetail = {
        id: data.getAttribute('data-id'),
        nama: data.getAttribute('data-nama'),
        harga: Number(data.getAttribute('data-harga') || 0),
        satuan: data.getAttribute('data-satuan'),
        stok: Number(data.getAttribute('data-stok') || 0),
        gambar: data.getAttribute('data-gambar')
    };
    qtyDetail = 1;
    perbaruiQtyDetail();
});

function perbaruiQtyDetail() {
    var label = document.getElementById('detail-qty');
    if (label) label.textContent = String(qtyDetail);
}

function ubahQtyKatalog(delta) {
    if (!produkDetail) return;
    qtyDetail += delta;
    if (qtyDetail < 1) qtyDetail = 1;
    if (produkDetail.stok > 0 && qtyDetail > produkDetail.stok) qtyDetail = produkDetail.stok;
    perbaruiQtyDetail();
}

function tambahKeKeranjangDetail() {
    if (!produkDetail || produkDetail.stok <= 0) return;
    tambahKeKeranjang(
        produkDetail.id,
        produkDetail.nama,
        produkDetail.harga,
        produkDetail.satuan,
        produkDetail.gambar,
        qtyDetail
    );
}
