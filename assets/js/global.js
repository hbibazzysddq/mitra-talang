// javascript global: helper format Rupiah, escape HTML, dan toast notifikasi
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
