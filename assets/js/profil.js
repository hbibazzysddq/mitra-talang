// javascript khusus halaman profil (scroll-spy menu samping)
window.addEventListener('scroll', function () {
    var bagian = document.querySelectorAll('.bagian-profil');
    var links = document.querySelectorAll('.profil-link');
    var aktifId = '';

    for (var i = 0; i < bagian.length; i++) {
        var posisi = bagian[i].getBoundingClientRect().top;
        if (posisi <= 140) {
            aktifId = bagian[i].id;
        }
    }

    if (aktifId !== '') {
        for (var j = 0; j < links.length; j++) {
            var href = links[j].getAttribute('href').replace('#', '');
            links[j].classList.toggle('aktif', href === aktifId);
        }
    }
});
