# Struktur Folder & Arsitektur Teknis — Mitra Talang

Dokumen ini menjadi acuan arsitektur, tata letak berkas, pemetaan **32 User Story (108 SP)**, dan skema **12 tabel basis data** proyek **Mitra Talang — SIDDIIQ GROUP** agar seluruh anggota tim memiliki pemahaman teknis yang seragam.

---

## 1. Ringkasan Arsitektur Sistem

| Komponen | Implementasi Aktual |
| :--- | :--- |
| **Bahasa & Ekstensi DB** | PHP Native 8+ bergaya prosedural menggunakan ekstensi **`mysqli`** |
| **Koneksi Basis Data** | `config/database.php` menyediakan fungsi `koneksi()` (`global $koneksi_db`) yang terhubung ke `db_mitra_talang` (`localhost`, user `root`, charset `utf8mb4`) |
| **Konfigurasi Aplikasi** | `config/app.php` memulai sesi (`session_start()`), mendefinisikan `BASE_URL` (`/mitra-talang/`), dan menyediakan `info_site()` dari tabel `info_toko` |
| **Pola Modul Panel** | Menggunakan **2 berkas inti per modul**: `index.php` (router tampilan berbasis `switch ($view)` untuk daftar, form tambah, dan form ubah) serta `proses.php` (penerima aksi `$_POST['aksi']` dan redirect via `redirect_ke()`) |
| **Autentikasi Terpadu** | Tabel `users` menyimpan ketiga peran (`admin`, `owner`, `pelanggan`); proteksi halaman memakai `halaman_role('...')` di `includes/auth.php` |
| **Ketentuan Fitur** | Harga jual normal tanpa fitur promo; pembayaran Transfer Bank Manual + unggah bukti (`JPG`/`PNG`/`PDF`); pengiriman kurir `JNE`/`J&T` dengan nomor resi dan estimasi manual `2–7 hari`; retur fisik melalui WhatsApp resmi `0822-8723-9919` (`https://api.whatsapp.com/send`) |
| **Basis Data** | **12 tabel InnoDB** didefinisikan bersama data awal dalam berkas tunggal `database/mitra_talang.sql` |

---

## 2. Pohon Struktur Direktori Lengkap

Keterangan status berkas pada pohon direktori:
- `[sudah ada]` — Sudah tersedia dan berjalan pada **Sprint 1**.
- `[rencana Sprint 2]` / `[rencana Sprint 3]` — Folder sudah disiapkan (`.gitkeep`), berkas fitur dikerjakan pada sprint terkait mengikuti pola `index.php` + `proses.php`.
- `[cadangan]` — Folder placeholder opsional yang saat ini belum memiliki User Story aktif.

```text
mitra-talang/
├── index.php                             # [sudah ada] Beranda publik (US40001)
├── katalog.php                           # [sudah ada] Katalog, cari kata kunci, filter kategori & harga (US40002)
├── detail_produk.php                     # [sudah ada] Detail produk, varian, harga & status stok (US40003)
├── profil.php                            # [sudah ada] Profil toko, peta Sigando & tombol WA retur (US40004)
├── README.md                             # [sudah ada] Dokumentasi utama proyek
│
├── config/
│   ├── app.php                           # [sudah ada] session_start(), BASE_URL, dan helper info_site()
│   └── database.php                      # [sudah ada] Koneksi prosedural mysqli & fungsi koneksi()
│
├── database/
│   ├── .htaccess                         # [sudah ada] Proteksi akses HTTP langsung ke folder SQL
│   └── mitra_talang.sql                  # [sudah ada] Skema 12 tabel InnoDB + akun & data awal
│
├── includes/
│   ├── auth.php                          # [sudah ada] halaman_role(), cek_login(), cek_role()
│   ├── functions.php                     # [sudah ada] e(), rupiah(), redirect_ke(), link_wa(), wa_display(), produk_foto(), kategori_gambar(), stok_info(), ringkas(), tanggal_indonesia()
│   ├── upload.php                        # [sudah ada] upload_foto_produk() (JPG/PNG/WEBP, maks 2 MB)
│   ├── head.php                          # [sudah ada] Tag <head> & pemuatan CSS halaman publik
│   ├── navbar.php                        # [sudah ada] Navigasi publik, status login & tautan WA
│   ├── footer.php                        # [sudah ada] Footer publik (alamat Sigando, WA & link cepat)
│   ├── header_panel.php                  # [sudah ada] Header panel Admin / Owner / Pelanggan
│   ├── sidebar_admin.php                 # [sudah ada] Sidebar navigasi menu Admin
│   ├── sidebar_owner.php                 # [sudah ada] Sidebar navigasi menu Owner
│   └── footer_panel.php                  # [sudah ada] Footer & penutup layout panel
│
├── auth/
│   ├── login.php                         # [sudah ada] Login terpadu Admin, Owner & Pelanggan (US10001, US20002, US30001)
│   ├── register.php                      # [sudah ada] Registrasi akun Pelanggan baru (US20001)
│   └── logout.php                        # [sudah ada] Hapus sesi & redirect ke login/beranda
│
├── admin/
│   ├── index.php                         # [sudah ada] Dashboard ringkasan Admin (metrik produk, stok & pesanan)
│   ├── kategori/
│   │   ├── index.php                     # [sudah ada] Daftar & form kategori (switch $view) (US10101)
│   │   └── proses.php                    # [sudah ada] Aksi tambah, ubah & hapus kategori
│   ├── produk/
│   │   ├── index.php                     # [sudah ada] Daftar, form tambah & edit produk (switch $view) (US10101, US10102)
│   │   └── proses.php                    # [sudah ada] Aksi simpan, perbarui, hapus produk & upload foto
│   ├── stok/
│   │   ├── index.php                     # [sudah ada] Daftar stok & peringatan habis/menipis (US10201, US10202)
│   │   └── proses.php                    # [sudah ada] Aksi perbarui jumlah stok & stok minimum
│   ├── pembayaran/
│   │   ├── .gitkeep                      # [sudah ada] Penjaga folder sebelum modul diisi
│   │   ├── index.php                     # [rencana Sprint 2] Daftar & preview bukti bayar pelanggan (US10301, US10302)
│   │   └── proses.php                    # [rencana Sprint 2] Validasi Valid/Ditolak & potong stok otomatis (US10302)
│   ├── pesanan/
│   │   ├── .gitkeep                      # [sudah ada] Penjaga folder sebelum modul diisi
│   │   ├── index.php                     # [rencana Sprint 2] Daftar, detail & cetak struk/invoice pesanan (US10401, US10501)
│   │   ├── cetak.php                     # [rencana Sprint 2] Tampilan siap cetak struk/invoice pesanan (US10501)
│   │   └── proses.php                    # [rencana Sprint 2] Ubah status pesanan (Diproses/Dikirim/dll.) (US10401)
│   ├── pengiriman/
│   │   ├── .gitkeep                      # [sudah ada] Penjaga folder sebelum modul diisi
│   │   ├── index.php                     # [rencana Sprint 2] Form & daftar pengiriman kurir JNE/J&T (US10402)
│   │   └── proses.php                    # [rencana Sprint 2] Simpan kurir, no. resi & estimasi manual 2-7 hari (US10402)
│   ├── komplain/
│   │   ├── .gitkeep                      # [sudah ada] Penjaga folder sebelum modul diisi
│   │   ├── index.php                     # [rencana Sprint 3] Daftar, notifikasi & detail komplain masuk (US10601, US10602)
│   │   └── proses.php                    # [rencana Sprint 3] Tindak lanjut komplain & teruskan usulan refund ke Owner (US10602)
│   └── keuangan/
│       ├── .gitkeep                      # [sudah ada] Penjaga folder sebelum modul diisi
│       ├── index.php                     # [rencana Sprint 3] Buku kas pemasukan otomatis & pengeluaran operasional (US10701)
│       └── proses.php                    # [rencana Sprint 3] Catat & ubah transaksi pengeluaran operasional (US10701)
│
├── pelanggan/
│   ├── keranjang/
│   │   ├── .gitkeep                      # [sudah ada] Penjaga folder sebelum modul diisi
│   │   ├── index.php                     # [rencana Sprint 2] Daftar keranjang & validasi stok real-time (US20101, US20102)
│   │   └── proses.php                    # [rencana Sprint 2] Tambah, ubah jumlah & hapus item keranjang
│   ├── checkout/
│   │   ├── .gitkeep                      # [sudah ada] Penjaga folder sebelum modul diisi
│   │   ├── index.php                     # [rencana Sprint 2] Ringkasan alamat, subtotal & total Rupiah (US20101, US20102)
│   │   └── proses.php                    # [rencana Sprint 2] Simpan pesanan & detail_pesanan ke DB
│   ├── pembayaran/
│   │   ├── .gitkeep                      # [sudah ada] Penjaga folder sebelum modul diisi
│   │   ├── index.php                     # [rencana Sprint 2] Info rekening toko & form unggah/ulang bukti bayar (US20201, US20202)
│   │   └── proses.php                    # [rencana Sprint 2] Simpan file bukti ke uploads/bukti_bayar/ & ajukan verifikasi
│   ├── pesanan/
│   │   ├── .gitkeep                      # [sudah ada] Penjaga folder sebelum modul diisi
│   │   ├── index.php                     # [rencana Sprint 2] Riwayat belanja & status pesanan pelanggan (US20301)
│   │   ├── detail.php                    # [rencana Sprint 2] Detail item, kurir, no. resi & estimasi tiba (US20301)
│   │   └── konfirmasi.php                # [rencana Sprint 2] Konfirmasi pesanan diterima & cek auto-selesai 2-7 hari (US20302)
│   ├── komplain/
│   │   ├── .gitkeep                      # [sudah ada] Penjaga folder sebelum modul diisi
│   │   ├── index.php                     # [rencana Sprint 3] Riwayat, status & form ajukan komplain (US20401, US20402)
│   │   └── proses.php                    # [rencana Sprint 3] Simpan laporan komplain & bukti foto (US20401)
│   └── profil/
│       └── .gitkeep                      # [cadangan] Placeholder opsional pengaturan akun pelanggan
│
├── owner/
│   ├── index.php                         # [sudah ada] Dashboard ringkasan Owner; diperluas metrik penjualan & stok di Sprint 3 (US30101)
│   ├── transaksi/
│   │   ├── .gitkeep                      # [sudah ada] Penjaga folder sebelum modul diisi
│   │   └── index.php                     # [rencana Sprint 3] Pengecekan data transaksi pelanggan (US30201)
│   ├── refund/
│   │   ├── .gitkeep                      # [sudah ada] Penjaga folder sebelum modul diisi
│   │   ├── index.php                     # [rencana Sprint 3] Daftar usulan & status persetujuan refund (US30202)
│   │   └── proses.php                    # [rencana Sprint 3] Setujui/tolak refund & catat ke keuangan (US30202)
│   ├── laporan/
│   │   ├── .gitkeep                      # [sudah ada] Penjaga folder sebelum modul diisi
│   │   ├── index.php                     # [rencana Sprint 3] Filter laporan transaksi per periode & cetak (US30301)
│   │   └── cetak.php                     # [rencana Sprint 3] Tampilan cetak laporan periode Owner (US30301)
│   ├── pengguna/
│   │   └── .gitkeep                      # [cadangan] Placeholder opsional (saat ini tidak ada story aktif)
│   └── produk/
│       └── .gitkeep                      # [cadangan] Placeholder opsional (monitoring stok tampil di owner/index.php)
│
├── assets/
│   ├── css/
│   │   ├── global.css                    # [sudah ada] Tema warna, tipografi, tombol & navbar/footer
│   │   ├── home.css                      # [sudah ada] Gaya halaman beranda (index.php)
│   │   ├── katalog.css                   # [sudah ada] Gaya katalog & detail produk
│   │   ├── profil.css                    # [sudah ada] Gaya halaman profil toko & peta
│   │   ├── auth.css                      # [sudah ada] Gaya halaman login & registrasi
│   │   ├── panel.css                     # [sudah ada] Gaya layout panel Admin, Owner & Pelanggan
│   │   └── cetak.css                     # [rencana Sprint 2] Gaya print struk/invoice & laporan
│   ├── img/
│   │   ├── logo-mitra-talang.png         # [sudah ada] Logo lengkap Mitra Talang (ikon + teks)
│   │   ├── logo-mitra-talang-icon.png    # [sudah ada] Ikon logo Mitra Talang (favicon, navbar, topbar, kop cetak)
│   │   ├── hero-mitra-talang.png         # [sudah ada] Gambar utama hero beranda
│   │   ├── banner-profil-mtl.png         # [sudah ada] Banner halaman profil toko
│   │   ├── kategori-beras.png            # [sudah ada] Ilustrasi kategori Beras
│   │   ├── kategori-kopi.png             # [sudah ada] Ilustrasi kategori Kopi
│   │   ├── produk-beras-ramos.png        # [sudah ada] Gambar bawaan produk Beras Ramos
│   │   └── produk-kopi-robusta.png       # [sudah ada] Gambar bawaan produk Kopi Robusta
│   └── js/
│       ├── global.js                     # [sudah ada] Toggle navbar & handler tautan WhatsApp
│       ├── home.js                       # [sudah ada] Interaksi halaman beranda
│       ├── katalog.js                    # [sudah ada] Interaksi filter & galeri/stok katalog
│       ├── profil.js                     # [sudah ada] Interaksi halaman profil toko
│       └── auth.js                       # [sudah ada] Validasi ringan form login/registrasi
│
├── uploads/
│   ├── .htaccess                         # [sudah ada] Mencegah eksekusi skrip PHP di folder unggahan
│   ├── produk/                           # [sudah ada] Foto produk unggahan Admin (.gitkeep)
│   ├── bukti_bayar/                      # [sudah ada] Bukti transfer unggahan Pelanggan (.gitkeep)
│   └── bukti_komplain/                   # [sudah ada] Foto bukti komplain Pelanggan (.gitkeep)
│
└── docs/
    ├── STRUKTUR_FOLDER.md                # [sudah ada] Dokumentasi arsitektur & pemetaan file (berkas ini)
    ├── Backlog_Mitra_Talang.xlsx         # [sudah ada] Backlog resmi 32 User Story (108 SP)
    ├── Rincian_Fitur_per_Sprint_Mitra_Talang.xlsx # [sudah ada] Pembagian kerja 5 orang untuk Sprint 1–3
    ├── MitraTalang_UseCase.eap           # [sudah ada] Model Use Case Diagram & papan Kanban Scrum (32 User Story / 108 SP)
    └── PEMBAGIAN_TUGAS_LANDING_PAGE.md   # [sudah ada] Panduan QA & alur kerja Landing Page Sprint 1
```

---

## 3. Rincian Folder & Pemetaan 32 User Story (108 SP)

Seluruh User Story pada `docs/Backlog_Mitra_Talang.xlsx` terpetakan secara langsung ke modul proyek sebagai berikut:

### A. Sprint 1 — Fondasi, Landing Page, Auth & Katalog Admin (12 Story — 35 SP, Selesai di Kode)

| ID Story | Judul Fitur | Aktor | PJ | SP | Letak File |
| :--- | :--- | :--- | :--- | :---: | :--- |
| `US40001` | Beranda Publik Mitra Talang | Pengunjung | Naura | 3 | `index.php` |
| `US40002` | Katalog, Cari & Filter Produk | Pengunjung | Naura | 5 | `katalog.php` |
| `US40003` | Detail Produk, Varian & Stok | Pengunjung | Naura | 2 | `detail_produk.php` |
| `US40004` | Info Toko, Peta Sigando & WA Retur | Pengunjung | Naura | 2 | `profil.php`, `includes/footer.php` |
| `US10001` | Login/Logout Admin | Admin | Andhika | 2 | `auth/login.php`, `auth/logout.php` |
| `US20001` | Registrasi Pelanggan | Pelanggan | Andhika | 3 | `auth/register.php` |
| `US20002` | Login/Logout Pelanggan | Pelanggan | Andhika | 2 | `auth/login.php`, `auth/logout.php` |
| `US30001` | Login/Logout Owner | Owner | Andhika | 2 | `auth/login.php`, `auth/logout.php` |
| `US10101` | Tambah & Lihat Kategori/Produk + Fondasi DB | Admin | Habib | 5 | `database/mitra_talang.sql`, `admin/kategori/*`, `admin/produk/*` |
| `US10102` | Ubah & Hapus Produk | Admin | Habib | 4 | `admin/produk/index.php`, `admin/produk/proses.php` |
| `US10201` | Perbarui Jumlah Stok | Admin | Habib | 3 | `admin/stok/index.php`, `admin/stok/proses.php` |
| `US10202` | Peringatan Stok Habis & Menipis | Admin | Habib | 2 | `admin/index.php`, `admin/stok/index.php` |

> **Catatan Sprint 1:** Matsna menyiapkan kerangka `config/` dan `assets/` pada tahap awal Landing Page. `admin/index.php` dan `owner/index.php` juga sudah dibangun sebagai fondasi panel.

### B. Sprint 2 — Keranjang, Checkout, Pembayaran, Pesanan & Pengiriman (11 Story — 39 SP, Aktif — 1 Minggu)

| ID Story | Judul Fitur | Aktor | PJ | SP | Letak Folder / File Target |
| :--- | :--- | :--- | :--- | :---: | :--- |
| `US20101` | Keranjang, Cek Stok Real-Time & Checkout | Pelanggan | Habib | 5 | `pelanggan/keranjang/*`, `pelanggan/checkout/*` |
| `US20102` | Hitung Subtotal & Total Rupiah Otomatis | Pelanggan | Habib | 3 | `pelanggan/keranjang/*`, `pelanggan/checkout/*`, `includes/functions.php` |
| `US20201` | Lihat Rekening & Unggah Bukti Transfer | Pelanggan | Matsna | 4 | `pelanggan/pembayaran/*`, `uploads/bukti_bayar/` |
| `US20202` | Unggah Ulang Bukti Ditolak | Pelanggan | Matsna | 3 | `pelanggan/pembayaran/*` |
| `US10301` | Daftar & Preview Bukti Bayar | Admin | Andhika | 3 | `admin/pembayaran/index.php` |
| `US10302` | Validasi Bayar & Potong Stok Otomatis | Admin | Andhika | 5 | `admin/pembayaran/proses.php` |
| `US10401` | Daftar & Update Status Pesanan | Admin | Naura | 3 | `admin/pesanan/index.php`, `admin/pesanan/proses.php` |
| `US10501` | Cetak Struk/Invoice & Riwayat Belanja | Admin | Naura | 4 | `admin/pesanan/cetak.php`, `assets/css/cetak.css` |
| `US10402` | Input Kurir JNE/J&T, No. Resi & Estimasi 2–7 Hari | Admin | Ilfi | 3 | `admin/pengiriman/*` |
| `US20301` | Riwayat Belanja, Status, Kurir, Resi & Estimasi | Pelanggan | Ilfi | 3 | `pelanggan/pesanan/index.php`, `pelanggan/pesanan/detail.php` |
| `US20302` | Konfirmasi Terima & Auto-Selesai 2–7 Hari | Pelanggan | Ilfi | 3 | `pelanggan/pesanan/konfirmasi.php`, `includes/functions.php` |

### C. Sprint 3 — Komplain, Refund, Pembukuan Keuangan & Laporan Owner (9 Story — 34 SP, Rencana)

| ID Story | Judul Fitur | Aktor | PJ | SP | Letak Folder / File Target |
| :--- | :--- | :--- | :--- | :---: | :--- |
| `US20401` | Ajukan Komplain | Pelanggan | Andhika | 3 | `pelanggan/komplain/*`, `uploads/bukti_komplain/` |
| `US20402` | Lihat Status & Kompensasi | Pelanggan | Andhika | 3 | `pelanggan/komplain/index.php` |
| `US10601` | Daftar, Notifikasi & Detail Komplain Admin | Admin | Ilfi | 3 | `admin/komplain/index.php` |
| `US10602` | Tindak Lanjut Komplain & Teruskan Refund | Admin | Ilfi | 5 | `admin/komplain/proses.php` |
| `US30201` | Cek Data Transaksi Owner | Owner | Habib | 3 | `owner/transaksi/index.php` |
| `US30202` | Proses Persetujuan Refund ke Keuangan | Owner | Habib | 3 | `owner/refund/*` |
| `US30101` | Dashboard Owner (Penjualan, Produk & Stok) | Owner | Naura | 5 | `owner/index.php` |
| `US30301` | Laporan Transaksi per Periode & Cetak | Owner | Matsna | 5 | `owner/laporan/*`, `assets/css/cetak.css` |
| `US10701` | Pembukuan Keuangan (Masuk Otomatis & Keluar) | Admin | Matsna | 4 | `admin/keuangan/*` |

---

## 4. Pemetaan 12 Tabel Basis Data (`database/mitra_talang.sql`)

Basis data **`db_mitra_talang`** terdiri dari **12 tabel InnoDB** dengan relasi sebagai berikut:

| No | Nama Tabel | Fungsi Utama | Relasi / Modul Terkait |
| :---: | :--- | :--- | :--- |
| 1 | `users` | Data seluruh akun pengguna (`role`: `admin`, `owner`, `pelanggan`) beserta nama, email, hash password, no. HP & alamat | `auth/*`, `pesanan`, `komplain` |
| 2 | `kategori` | Pengelompokan produk pertanian (`Beras`, `Kopi`, dll.) | `admin/kategori/*`, `katalog.php`, `produk.id_kategori` |
| 3 | `produk` | Data produk: nama, varian/kemasan, harga normal Rupiah, deskripsi, nama file foto, status unggulan | `admin/produk/*`, `index.php`, `katalog.php`, `detail_produk.php` |
| 4 | `stok` | Jumlah stok tersedia (`jumlah`) dan batas peringatan (`stok_minimum`) per produk | `admin/stok/*`, `admin/pembayaran/*` (terpotong otomatis), `stok.id_produk` |
| 5 | `pesanan` | Header transaksi pesanan pelanggan, kode pesanan, tanggal, alamat kirim, total Rupiah & status pesanan | `pelanggan/checkout/*`, `admin/pesanan/*`, `pelanggan/pesanan/*` |
| 6 | `detail_pesanan` | Rincian item produk, harga satuan saat checkout, kuantitas & subtotal per pesanan | `pelanggan/checkout/*`, `admin/pesanan/cetak.php` |
| 7 | `pembayaran` | Catatan transfer manual, path file bukti bayar (`uploads/bukti_bayar/`), status verifikasi (`Valid` / `Ditolak`) & catatan Admin | `pelanggan/pembayaran/*`, `admin/pembayaran/*` |
| 8 | `pengiriman` | Data kurir (`JNE`/`J&T`), `no_resi`, `tanggal_kirim`, serta `estimasi_hari` manual (`2–7` hari) untuk hitung auto-selesai | `admin/pengiriman/*`, `pelanggan/pesanan/*` |
| 9 | `komplain` | Laporan kendala pelanggan, deskripsi keluhan, path foto bukti (`uploads/bukti_komplain/`) & status penanganan | `pelanggan/komplain/*`, `admin/komplain/*` |
| 10 | `kompensasi` | Penanganan komplain berupa tawaran kompensasi atau pengajuan refund yang diteruskan Admin untuk disetujui Owner | `admin/komplain/*`, `owner/refund/*`, `pelanggan/komplain/*` |
| 11 | `keuangan` | Buku kas pemasukan (tercatat otomatis dari pembayaran valid) serta pengeluaran operasional dan refund | `admin/keuangan/*`, `owner/refund/*`, `owner/laporan/*` |
| 12 | `info_toko` | Identitas toko, alamat Sigando, nomor WhatsApp (`6282287239919`), serta informasi rekening `Bank Nagari` | `config/app.php` (`info_site()`), `profil.php`, `pelanggan/pembayaran/*` |

---

## 5. Konvensi Teknis & Aturan Branch Tim

### Konvensi Penulisan PHP Native (`mysqli`)
1. **Jangan membuat class OOP atau file view terpisah terlalu banyak** — ikuti pola `index.php` (`switch ($view)`) dan `proses.php` (`$_POST['aksi']`).
2. **Akses basis data:** selalu panggil `$db = koneksi();` lalu gunakan fungsi prosedural `mysqli_query()`, `mysqli_fetch_assoc()`, `mysqli_num_rows()`, dan `mysqli_real_escape_string($db, ...)`.
3. **Upload file:** gunakan helper terpisah di `includes/upload.php` dan simpan hanya ke subdirektori `uploads/produk/`, `uploads/bukti_bayar/`, atau `uploads/bukti_komplain/`.
4. **Tautan & format tampilan:** gunakan `BASE_URL`, `e()`, `rupiah()`, `tanggal_indonesia()`, `link_wa()`, dan `wa_display()` agar tampilan seragam di seluruh halaman.

### Pembagian Branch Git Sprint 2
| Anggota | Nama Branch | Beban Sprint 2 |
| :--- | :--- | :---: |
| **Habib** | `feature/keranjang-checkout` | 8 SP |
| **Matsna** | `feature/unggah-bukti-bayar` | 7 SP |
| **Andhika** | `feature/validasi-pembayaran` | 8 SP |
| **Naura** | `feature/pesanan-cetak` | 7 SP |
| **Ilfi** | `feature/pengiriman-riwayat-selesai` | 9 SP |

> **Pengingat Git:** Tutup Microsoft Excel sebelum `git add` / `git commit` agar berkas kunci sementara berawalan `~$` di folder `docs/` tidak ikut ter-commit.
