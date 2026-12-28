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
