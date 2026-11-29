// javascript khusus halaman home
document.addEventListener('DOMContentLoaded', function () {
    var tombolHero = document.querySelector('.tombol-hero-beli');
    if (tombolHero) {
        tombolHero.addEventListener('click', function (e) {
            e.preventDefault();
            var target = document.getElementById('produk-unggulan');
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    }
});

function beliProdukHome(btn) {
    var id = btn.getAttribute('data-id');
    var nama = btn.getAttribute('data-nama');
    var harga = btn.getAttribute('data-harga');
    var satuan = btn.getAttribute('data-satuan');
    var gambar = btn.getAttribute('data-gambar');

    tambahKeKeranjang(id, nama, harga, satuan, gambar, 1);

    btn.textContent = 'Ditambahkan ✓';
    setTimeout(function () {
        btn.textContent = 'BELI';
    }, 1000);
}
