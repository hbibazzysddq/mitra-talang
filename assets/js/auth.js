// Tombol tampil/sembunyikan password di halaman login & daftar
document.addEventListener('DOMContentLoaded', function () {
    var tombolList = document.querySelectorAll('[data-toggle-password]');

    tombolList.forEach(function (tombol) {
        tombol.addEventListener('click', function () {
            var targetId = tombol.getAttribute('data-target');
            var input = document.getElementById(targetId);
            if (!input) return;

            if (input.type === 'password') {
                input.type = 'text';
                tombol.textContent = 'Sembunyikan';
            } else {
                input.type = 'password';
                tombol.textContent = 'Lihat';
            }
        });
    });
});
