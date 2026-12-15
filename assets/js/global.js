// javascript global: keranjang localStorage, modal bootstrap, dan toast
var KEY_KERANJANG = 'mtl_keranjang';
var timerToast = null;

function formatRupiah(angka) {
    return 'Rp ' + Number(angka || 0).toLocaleString('id-ID');
}

function escHtml(teks) {
    return String(teks).replace(/[&<>"']/g, function (karakter) {
        return {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;'
        }[karakter];
    });
}

function tampilToast(pesan) {
    var toast = document.getElementById('toast-notif');
    if (!toast) return;
    toast.textContent = pesan;
    toast.classList.remove('d-none');
    clearTimeout(timerToast);
    timerToast = setTimeout(function () {
        toast.classList.add('d-none');
    }, 4000);
}

function ambilKeranjang() {
    try {
        var isi = localStorage.getItem(KEY_KERANJANG);
        return isi ? JSON.parse(isi) : [];
    } catch (err) {
        return [];
    }
}

function simpanKeranjang(data) {
    try {
        localStorage.setItem(KEY_KERANJANG, JSON.stringify(data));
    } catch (err) {}
}

function updateBadgeKeranjang() {
    var data = ambilKeranjang();
    var total = 0;
    for (var i = 0; i < data.length; i++) {
        total += Number(data[i].qty || 0);
    }
    var badge = document.getElementById('jumlah-keranjang');
    if (badge) {
        badge.textContent = total;
    }
}

function tambahKeKeranjang(id, nama, harga, satuan, gambar, qty) {
    var data = ambilKeranjang();
    var jumlah = Number(qty || 1);
    var ketemu = false;

    for (var i = 0; i < data.length; i++) {
        if (String(data[i].id) === String(id)) {
            data[i].qty += jumlah;
            ketemu = true;
            break;
        }
    }

    if (!ketemu) {
        data.push({
            id: id,
            nama: nama,
            harga: Number(harga),
            satuan: satuan,
            gambar: gambar,
            qty: jumlah
        });
    }

    simpanKeranjang(data);
    updateBadgeKeranjang();
    tampilToast(nama + ' masuk ke keranjang');
}

function ubahQty(id, delta) {
    var data = ambilKeranjang();
    for (var i = 0; i < data.length; i++) {
        if (String(data[i].id) === String(id)) {
            data[i].qty += delta;
            if (data[i].qty <= 0) {
                data.splice(i, 1);
            }
            break;
        }
    }
    simpanKeranjang(data);
    updateBadgeKeranjang();
    renderKeranjang();
}

function hapusItem(id) {
    var data = ambilKeranjang().filter(function (item) {
        return String(item.id) !== String(id);
    });
    simpanKeranjang(data);
    updateBadgeKeranjang();
    renderKeranjang();
}

function kosongkanKeranjang() {
    simpanKeranjang([]);
    updateBadgeKeranjang();
    renderKeranjang();
    tampilToast('Keranjang dikosongkan');
}

function renderKeranjang() {
    var data = ambilKeranjang();
    var wadah = document.getElementById('isi-keranjang');
    var footer = document.getElementById('footer-keranjang');
    var totalEl = document.getElementById('total-keranjang');
    var linkWa = document.getElementById('link-wa-keranjang');
    if (!wadah || !footer) return;

    if (data.length === 0) {
        footer.classList.add('d-none');
        wadah.innerHTML =
            '<div class="text-center p-4 border rounded bg-light">' +
            '<p class="text-secondary mb-3">Keranjang belanja masih kosong.</p>' +
            '<a href="' + (window.MTL_BASE || '') + 'katalog.php" class="btn btn-outline-dark btn-sm">Lihat Katalog</a>' +
            '</div>';
        return;
    }

    var html = '';
    var totalHarga = 0;
    var pesanWa = 'Halo Mitra Talang, saya mau pesan:\n';

    for (var i = 0; i < data.length; i++) {
        var item = data[i];
        var subtotal = item.harga * item.qty;
        totalHarga += subtotal;
        pesanWa += '- ' + item.nama + ' (' + item.satuan + ') x ' + item.qty + ' = ' + formatRupiah(subtotal) + '\n';

        html +=
            '<div class="item-keranjang d-flex gap-3 p-2 border rounded mb-2 bg-light">' +
            '<img src="' + escHtml(item.gambar) + '" alt="' + escHtml(item.nama) + '">' +
            '<div class="flex-grow-1">' +
            '<div class="fw-bold small">' + escHtml(item.nama) + '</div>' +
            '<div class="text-secondary small mb-2">' + escHtml(item.satuan) + ' - ' + formatRupiah(item.harga) + '</div>' +
            '<div class="d-flex justify-content-between align-items-center">' +
            '<div class="qty-box">' +
            '<button type="button" onclick="ubahQty(' + Number(item.id) + ', -1)">-</button>' +
            '<span>' + item.qty + '</span>' +
            '<button type="button" onclick="ubahQty(' + Number(item.id) + ', 1)">+</button>' +
            '</div>' +
            '<button type="button" class="btn btn-link btn-sm text-danger text-decoration-none p-0" onclick="hapusItem(' + Number(item.id) + ')">Hapus</button>' +
            '</div>' +
            '</div>' +
            '</div>';
    }

    wadah.innerHTML = html;
    totalEl.textContent = formatRupiah(totalHarga);
    footer.classList.remove('d-none');

    if (linkWa) {
        var nomorWa = linkWa.getAttribute('data-wa-phone') || '';
        pesanWa += 'Total: ' + formatRupiah(totalHarga) + '\nPembayaran: Transfer Bank Manual';
        if (nomorWa) {
            linkWa.setAttribute('href', 'https://api.whatsapp.com/send?phone=' + encodeURIComponent(nomorWa) + '&text=' + encodeURIComponent(pesanWa));
        } else {
            var baseUrl = linkWa.getAttribute('href').split('?')[0];
            linkWa.setAttribute('href', baseUrl + '?text=' + encodeURIComponent(pesanWa));
        }
    }
}

document.addEventListener('DOMContentLoaded', function () {
    updateBadgeKeranjang();
});
