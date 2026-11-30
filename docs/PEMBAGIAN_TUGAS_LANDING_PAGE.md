# Pembagian Tugas Landing Page Mitra Talang (GitHub & QA)

Dokumen ini dipakai kelompok kita (**Kelompok 2: SIDDIQ GROUP** — Habib, Naura, Andhika, Matsna, Ilfi) buat pembagian commit GitHub landing page **Mitra Talang**.

Setiap anggota memegang file yang berbeda supaya commit dan Pull Request bisa dikerjakan terpisah. Proyek ini memakai **Bootstrap 5.3.9 (CDN)** yang sudah dimuat sekali melalui `includes/head.php` dan `includes/footer.php` (milik Orang 1), sehingga Orang 2, 3, dan 4 tinggal memakai class Bootstrap di halamannya tanpa memuat CDN ulang.

---

## 1. Pembagian Tugas per Anggota

| Bagian | Tugas | Nama Anggota | Branch | File yang Dipegang |
| :---: | :--- | :--- | :--- | :--- |
| **Orang 1** | **Layout & Aset Gambar** | *Habib Azizy Siddiq* | `feature/base-layout` | `includes/head.php`<br>`includes/navbar.php`<br>`includes/footer.php`<br>`assets/css/global.css`<br>`assets/js/global.js`<br>`assets/img/hero-mitra-talang.png`<br>`assets/img/kategori-beras.png`<br>`assets/img/kategori-kopi.png`<br>`assets/img/produk-beras-ramos.png`<br>`assets/img/produk-kopi-robusta.png`<br>`assets/img/banner-profil-mtl.png` |
| **Orang 2** | **Halaman Home** | *Andhika Ramadhan* | `feature/landing-home` | `index.php`<br>`assets/css/home.css`<br>`assets/js/home.js` |
| **Orang 3** | **Halaman Katalog Produk** | *Ilfi Rahmi Afzal* | `feature/landing-katalog` | `katalog.php`<br>`assets/css/katalog.css`<br>`assets/js/katalog.js` |
| **Orang 4** | **Halaman Profil Usaha** | *Naura Dzakirah* | `feature/landing-profil` | `profil.php`<br>`assets/css/profil.css`<br>`assets/js/profil.js` |
| **Orang 5** | **Konfigurasi toko, data kategori dan produk, dokumentasi, QA & merge** | *Matsna Zakiyatur Rosyidah* | `feature/docs-qa` | `config/app.php`<br>`docs/PEMBAGIAN_LANDING_PAGE.md` |

> **Penting:** Jangan pakai `git add .` kalau di laptop kamu ada semua file. Pakai `git add` khusus nama file bagianmu saja biar nggak ketabrak sama punya teman satu tim.

---

## 2. Urutan Commit & Merge Biar Nggak Konflik

1. **Tahap 1 — Konfigurasi dan layout**
   - Matsna membuka PR dari `feature/docs-qa` untuk konfigurasi toko, data produk dan kategori, serta dokumen pembagian tugas.
   - Habib membuka PR dari `feature/base-layout` untuk layout dan aset. Kedua PR bisa disiapkan bersamaan.
2. **Tahap 2 — Orang 2, 3, dan 4 barengan**
   - Setelah PR Matsna dan Habib masuk ke `main`, Orang 2, 3, dan 4 tarik update terbaru (`git checkout main && git pull origin main`).
   - Masing-masing bikin branch sendiri, tes halamannya di browser, lalu commit, push, dan buka Pull Request ke `main`.
3. **Tahap 3 — Orang 5 QA & Final Merge**
   - Matsna review dan merge PR Orang 2, 3, dan 4 ke `main`, lalu cek semua link dan fitur sesuai checklist di bawah.

---

## 3. Perintah Git Per Orang (Tinggal Copy-Paste)

Sebelum mulai, pastikan posisi di branch `main` dan sudah update:

```bash
git checkout main
git pull origin main
```

### Orang 1 — Habib (Layout & Gambar)

```bash
git checkout -b feature/base-layout

git add includes/head.php includes/navbar.php includes/footer.php assets/css/global.css assets/js/global.js assets/img/hero-mitra-talang.png assets/img/kategori-beras.png assets/img/kategori-kopi.png assets/img/produk-beras-ramos.png assets/img/produk-kopi-robusta.png assets/img/banner-profil-mtl.png

git commit -m "feat: tambah layout navbar footer dan aset gambar"
git push -u origin feature/base-layout
```

### Orang 2 (Halaman Home)

```bash
git checkout -b feature/landing-home

git add index.php assets/css/home.css assets/js/home.js

git commit -m "feat: buat halaman home hero kategori dan produk unggulan"
git push -u origin feature/landing-home
```

### Orang 3 (Halaman Katalog)

```bash
git checkout -b feature/landing-katalog

git add katalog.php assets/css/katalog.css assets/js/katalog.js

git commit -m "feat: buat halaman katalog pencarian filter dan detail produk"
git push -u origin feature/landing-katalog
```

### Orang 4 (Halaman Profil)

```bash
git checkout -b feature/landing-profil

git add profil.php assets/css/profil.css assets/js/profil.js

git commit -m "feat: buat halaman profil MTL Pusat peta lokasi dan layanan WA"
git push -u origin feature/landing-profil
```

### Orang 5 — Matsna (Konfigurasi & Dokumentasi pada Tahap 1)

```bash
git checkout main
git pull origin main
git checkout -b feature/docs-qa

git add config/app.php
git commit -m "feat: tambah konfigurasi toko dan data katalog"

git add docs/PEMBAGIAN_LANDING_PAGE.md
git commit -m "docs: tambah panduan pembagian tugas dan checklist QA"
git push -u origin feature/docs-qa
```

---

## 4. Checklist Cek Akhir (Buat Orang 5)

- [ ] **Cek error PHP:** jalanin `php -l` di semua file `.php` (`config/app.php`, `includes/head.php`, `includes/navbar.php`, `includes/footer.php`, `index.php`, `katalog.php`, `profil.php`) dan pastikan tidak ada error/warning pas dibuka.
- [ ] **Cek gambar:** semua foto di Home, Katalog, dan Profil muncul (nggak ada gambar rusak).
- [ ] **Cek Home (`index.php`):** tombol `BELI` di hero geser ke Produk Unggulan, tombol `DETAIL` kategori masuk ke katalog sesuai kategori, tombol `BELI` produk nambah ke keranjang.
- [ ] **Cek Katalog (`katalog.php`):** pencarian kata kunci, tab cepat (`Semua`, `Beras`, `Bubuk Kopi`, `Terlaris`), filter harga & stok, dan tombol `LIHAT` (modal detail produk) jalan normal.
- [ ] **Cek Profil (`profil.php`):** menu samping (`Tentang Kami`, `Misi & Filosofi`, `Keunggulan`, `Lokasi & Peta`, `Layanan Pelanggan`), peta lokasi, dan tombol WhatsApp retur berfungsi.
- [ ] **Cek tampilan HP:** buka lewat inspect responsive di browser dan pastikan menu navbar Bootstrap (`navbar-toggler`) serta tombol collapse filter HP bisa dibuka tutup dengan rapi.

---

## 5. Cara Jalanin di Laptop Masing-Masing

- **Pakai Laragon:** simpan folder `mitra-talang` di `C:\laragon\www\mitra-talang`, klik **Start All**, buka `http://localhost/mitra-talang/index.php`.
- **Pakai XAMPP:** simpan di `C:\xampp\htdocs\mitra-talang`, nyalakan **Apache**, buka `http://localhost/mitra-talang/index.php`.
- **Pakai PHP langsung (terminal):** masuk ke folder `mitra-talang`, ketik `php -S localhost:8000`, lalu buka `http://localhost:8000/index.php`.