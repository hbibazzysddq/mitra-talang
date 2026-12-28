# Mitra Talang — Sistem Pemasaran & Penjualan Produk Pertanian Digital

![PHP Native](https://img.shields.io/badge/PHP-Native%208%2B%20(MySQLi)-777BB4?style=flat-square&logo=php&logoColor=white)
![Database](https://img.shields.io/badge/MySQL-12%20Tabel%20InnoDB-4479A1?style=flat-square&logo=mysql&logoColor=white)
![Architecture](https://img.shields.io/badge/Pola%20Kode-Prosedural%20Sederhana-2E7D32?style=flat-square)
![Sprint](https://img.shields.io/badge/Status-Sprint%201%20Selesai%20%7C%20Sprint%202%20Aktif-0288D1?style=flat-square)

Aplikasi web pemasaran dan pemesanan produk pertanian lokal (**beras dan kopi**) untuk **Mitra Talang** — **SIDDIIQ GROUP**. Dibangun menggunakan **PHP Native prosedural (`mysqli`)** dengan gaya kode sederhana dan terstruktur agar mudah dikelola seluruh anggota tim.

---

## Daftar Isi

- [Tentang Proyek & Ruang Lingkup](#tentang-proyek--ruang-lingkup)
- [Aktor & Fitur Utama (32 User Story)](#aktor--fitur-utama-32-user-story)
- [Tim Pengembang (SIDDIIQ GROUP)](#tim-pengembang-siddiiq-group)
- [Roadmap 3 Sprint & Pembagian Tugas](#roadmap-3-sprint--pembagian-tugas)
- [Standar Gaya Kode & Aturan Git](#standar-gaya-kode--aturan-git)
- [Struktur Direktori Proyek](#struktur-direktori-proyek)
- [Instalasi & Menjalankan di XAMPP](#instalasi--menjalankan-di-xampp)
- [Dokumentasi Pendukung](#dokumentasi-pendukung)

---

## Tentang Proyek & Ruang Lingkup

**Mitra Talang** menghubungkan pembeli secara langsung dengan produk pertanian lokal (beras dan kopi) melalui katalog publik, pemesanan daring, validasi transfer manual, hingga pelaporan transaksi dan penanganan komplain.

| Aspek | Ketentuan Sistem |
| :--- | :--- |
| **Lokasi Toko** | GCJM+4FG, Sigando, Kec. Padang Panjang Tim., Kota Padang Panjang, Sumatera Barat 27122 (`-0.46965355026693667, 100.43357275694785`) |
| **WhatsApp Resmi** | `0822-8723-9919` (`6282287239919`) via `https://api.whatsapp.com/send` |
| **Katalog & Harga** | Harga jual normal per produk/varian tanpa sistem promo maupun potongan harga |
| **Pembayaran** | Transfer Bank Manual (`Bank Nagari` — `1234567890` a.n. `Mitra Talang`) + unggah bukti transfer (`JPG`/`PNG`/`PDF`), diverifikasi Admin (`Valid` / `Ditolak`) |
| **Pengiriman** | Kurir `JNE` / `J&T` dengan input nomor resi dan estimasi tiba manual **`2–7 hari`** oleh Admin (tanpa API ekspedisi) |
| **Penerimaan & Selesai** | Pelanggan dapat konfirmasi pesanan diterima, atau status otomatis selesai setelah `tanggal_kirim + estimasi_hari` |
| **Komplain, Refund & Retur** | Pengajuan komplain, penawaran kompensasi, dan persetujuan refund oleh Owner diproses di web; retur barang fisik diarahkan ke WhatsApp resmi |
| **Basis Data** | **12 tabel InnoDB** (`users`, `kategori`, `produk`, `stok`, `pesanan`, `detail_pesanan`, `pembayaran`, `pengiriman`, `komplain`, `kompensasi`, `keuangan`, `info_toko`) |

---

## Aktor & Fitur Utama (32 User Story)

Seluruh backlog resmi berjumlah **32 User Story (108 Story Points)** yang terbagi ke dalam 4 aktor:

1. **Pengunjung (`US40001`–`US40004`, 12 SP)**
   - Beranda publik berisi profil singkat Mitra Talang, kategori produk, dan daftar produk unggulan.
   - Katalog dengan pencarian kata kunci, filter kategori, dan filter rentang harga.
   - Halaman detail produk lengkap dengan varian/kemasan, harga, deskripsi, dan status stok.
   - Halaman profil toko berisi peta lokasi Sigando, informasi toko, serta tombol konsultasi & retur via WhatsApp.
2. **Admin (`US10001`–`US10701`, 46 SP)**
   - Autentikasi Admin dan dashboard ringkasan.
   - Pengelolaan kategori, produk, serta stok barang beserta peringatan stok habis/menipis.
   - Verifikasi bukti transfer pelanggan (memotong stok otomatis saat valid).
   - Pengelolaan status pesanan, cetak struk/invoice, serta input kurir JNE/J&T, nomor resi, dan estimasi `2–7 hari`.
   - Penanganan komplain & penerusan usulan refund ke Owner, serta pembukuan keuangan (pemasukan otomatis & pengeluaran operasional).
3. **Pelanggan (`US20001`–`US20402`, 32 SP)**
   - Registrasi dan login/logout akun pelanggan.
   - Keranjang belanja dengan pengecekan stok real-time, perhitungan subtotal/total Rupiah otomatis, dan checkout pesanan.
   - Melihat nomor rekening toko, mengunggah bukti transfer, serta mengunggah ulang bukti jika ditolak Admin.
   - Memantau riwayat belanja, status pesanan, kurir, resi, estimasi tiba, serta konfirmasi pesanan diterima.
   - Mengajukan komplain beserta foto bukti dan memantau status/kompensasi atau refund.
4. **Owner (`US30001`–`US30301`, 18 SP)**
   - Autentikasi dan dashboard pemantauan penjualan, produk, dan stok.
   - Pengecekan daftar transaksi dan pemrosesan persetujuan refund ke pencatatan keuangan.
   - Laporan transaksi per periode lengkap dengan fitur cetak.

---

## Tim Pengembang (SIDDIIQ GROUP)

| Anggota | Fokus Utama | Total Beban (Sprint 1–3) |
| :--- | :--- | :---: |
| **Habib** | Fondasi DB 12 tabel, CRUD Produk/Stok Admin, Keranjang & Checkout, Transaksi & Refund Owner | **28 SP** |
| **Naura** | Beranda Publik, Katalog, Detail & Info Toko, Pesanan & Cetak Invoice Admin, Dashboard Owner | **24 SP** |
| **Ilfi** | Pengiriman & Input Resi JNE/J&T, Riwayat Pesanan & Konfirmasi/Auto-Selesai Pelanggan, Penanganan Komplain Admin | **17 SP** |
| **Andhika** | Autentikasi Seluruh Aktor, Validasi Pembayaran & Potong Stok Admin, Pengajuan & Status Komplain Pelanggan | **23 SP** |
| **Matsna** | Setup `config/` & `assets/` Landing Page, Unggah/Ulang Bukti Bayar Pelanggan, Pembukuan Keuangan Admin, Laporan Periode & Cetak Owner | **16 SP** |
| **Total** | **32 User Story** | **108 SP** |

---

## Roadmap 3 Sprint & Pembagian Tugas

| Sprint | Cakupan Story | Total SP | Status |
| :--- | :--- | :---: | :--- |
| **Sprint 1** | Fondasi DB 12 tabel, Landing Page (`index`, `katalog`, `detail_produk`, `profil`), Auth 3 role (`login`, `register`, `logout`), Admin `kategori`, `produk`, `stok`, serta kerangka panel `admin/` & `owner/` | **35 SP** (12 Story) | **Selesai di Kode** |
| **Sprint 2** | Alur Transaksi Inti: Keranjang & Checkout, Unggah/Ulang Bukti Transfer, Preview & Validasi Bayar Admin (Potong Stok), Daftar Pesanan & Cetak Invoice, Input Resi JNE/J&T (`2–7 hari`), Riwayat Belanja, Konfirmasi Terima & Auto-Selesai | **39 SP** (11 Story) | **Aktif Berikutnya (1 Minggu)** |
| **Sprint 3** | Pasca-Transaksi & Laporan: Komplain Pelanggan & Tindak Lanjut Admin, Transaksi & Persetujuan Refund Owner, Pembukuan Keuangan Admin, Dashboard Penjualan Owner, Laporan Periode & Cetak | **34 SP** (9 Story) | **Rencana** |

### Pembagian Tugas Sprint 2 (Aktif — 1 Minggu)

| Anggota | ID Story | Ringkasan Fitur | Folder / File Target | SP | Branch Git |
| :--- | :--- | :--- | :--- | :---: | :--- |
| **Habib** | `US20101`, `US20102` | Keranjang, cek stok real-time, hitung subtotal & total Rupiah otomatis, dan checkout | `pelanggan/keranjang/`, `pelanggan/checkout/` | **8 SP** | `feature/keranjang-checkout` |
| **Matsna** | `US20201`, `US20202` | Lihat rekening toko, unggah bukti bayar transfer (`JPG`/`PNG`/`PDF`), dan unggah ulang bukti jika ditolak Admin | `pelanggan/pembayaran/`, `uploads/bukti_bayar/` | **7 SP** | `feature/unggah-bukti-bayar` |
| **Andhika** | `US10301`, `US10302` | Daftar & preview bukti bayar pelanggan; validasi bayar (`Valid`/`Ditolak`) & potong stok otomatis + catat pemasukan | `admin/pembayaran/` | **8 SP** | `feature/validasi-pembayaran` |
| **Naura** | `US10401`, `US10501` | Daftar & update status pesanan Admin; cetak struk/invoice & riwayat belanja | `admin/pesanan/`, `assets/css/cetak.css` | **7 SP** | `feature/pesanan-cetak` |
| **Ilfi** | `US10402`, `US20301`, `US20302` | Input kurir JNE/J&T, no. resi & estimasi manual `2–7 hari`; riwayat belanja pelanggan (status, kurir, resi, estimasi); konfirmasi terima & auto-selesai `2–7 hari` | `admin/pengiriman/`, `pelanggan/pesanan/` (`index.php`, `detail.php`, `konfirmasi.php`), `includes/functions.php` | **9 SP** | `feature/pengiriman-riwayat-selesai` |

> Detail pembagian **Sprint 1, Sprint 2, dan Sprint 3** serta rumus rekap beban kerja tersedia lengkap di [docs/Rincian_Fitur_per_Sprint_Mitra_Talang.xlsx](docs/Rincian_Fitur_per_Sprint_Mitra_Talang.xlsx).

---

## Standar Gaya Kode & Aturan Git

Agar kode seragam dan mudah dipahami seluruh anggota tim, ikuti konvensi berikut saat mengembangkan Sprint 2 dan Sprint 3:

### 1. Standar PHP Native (`mysqli` Prosedural)
- **Koneksi DB:** Panggil `$db = koneksi();` dari `config/database.php`. Gunakan fungsi prosedural standar: `mysqli_query()`, `mysqli_fetch_assoc()`, `mysqli_num_rows()`, dan `mysqli_real_escape_string()`.
- **Proteksi Halaman & Konfigurasi:**
  - Halaman publik memuat `config/app.php` (memiliki konstanta `BASE_URL` dan helper `info_site()`).
  - Halaman panel (`admin/`, `owner/`, `pelanggan/`) wajib memanggil `halaman_role('admin' | 'owner' | 'pelanggan')` dari `includes/auth.php`.
- **Pola Modul Panel:** Setiap modul CRUD cukup menggunakan 2 file utama:
  - `index.php` memakai pola `switch ($view)` untuk daftar, form tambah, dan form ubah.
  - `proses.php` menerima `$_POST['aksi']` lalu mengeksekusi query `mysqli` dan redirect via `redirect_ke()`.
- **Keamanan Output:** Selalu tampilkan data ke HTML menggunakan helper `e($teks)` (`htmlspecialchars`) dan format uang dengan `rupiah($angka)`.
- **WhatsApp Helper:** Gunakan `link_wa($pesan)` dan `wa_display()` dari `includes/functions.php` agar seluruh tautan konsisten menuju `https://api.whatsapp.com/send`.

### 2. Aturan Branch & Commit Git
- Kerjakan tugas pada branch masing-masing dengan awalan `feature/<nama-fitur>` (contoh: `feature/unggah-bukti-bayar`, `feature/validasi-pembayaran`).
- Gunakan pesan commit yang jelas dan deskriptif per fitur/perbaikan.
- **Jangan pernah** meng-commit file lock sementara Microsoft Excel (file berawalan `~$`, seperti `docs/~$Backlog_Mitra_Talang.xlsx`) ke repositori. Pastikan Excel ditutup sebelum melakukan `git add`, atau hanya `git add` file yang dikerjakan.

---

## Struktur Direktori Proyek

```text
mitra-talang/
├── admin/                        # Panel Admin
│   ├── index.php                 # Dashboard ringkasan Admin [Sprint 1]
│   ├── kategori/                 # index.php, proses.php — Kelola kategori [Sprint 1]
│   ├── produk/                   # index.php, proses.php — CRUD produk & foto [Sprint 1]
│   ├── stok/                     # index.php, proses.php — Update & alert stok [Sprint 1]
│   ├── pembayaran/               # Verifikasi & preview bukti bayar [Sprint 2]
│   ├── pesanan/                  # Daftar pesanan, ubah status & cetak invoice [Sprint 2]
│   ├── pengiriman/               # Input kurir JNE/J&T, no. resi & estimasi 2-7 hari [Sprint 2]
│   ├── komplain/                 # Daftar & tindak lanjut komplain + refund [Sprint 3]
│   └── keuangan/                 # Pembukuan pemasukan otomatis & pengeluaran [Sprint 3]
├── assets/                       # Aset frontend statis
│   ├── css/                      # global.css, home.css, katalog.css, profil.css, auth.css, panel.css
│   ├── img/                      # Banner, hero, gambar kategori & produk bawaan
│   └── js/                       # global.js, home.js, katalog.js, profil.js, auth.js
├── auth/                         # login.php, register.php, logout.php [Sprint 1]
├── config/                       # app.php (BASE_URL & info_site), database.php (koneksi mysqli)
├── database/                     # .htaccess & mitra_talang.sql (skema 12 tabel + data awal)
├── docs/                         # Dokumentasi & spreadsheet backlog/sprint resmi
├── includes/                     # Komponen & helper bersama (auth, functions, upload, head, navbar, footer, panel)
├── owner/                        # Panel Owner
│   ├── index.php                 # Dashboard ringkasan penjualan & stok [Sprint 1 -> Sprint 3]
│   ├── transaksi/                # Cek data transaksi pelanggan [Sprint 3]
│   ├── refund/                   # Persetujuan refund ke pembukuan keuangan [Sprint 3]
│   ├── laporan/                  # Laporan transaksi per periode & cetak [Sprint 3]
│   ├── pengguna/                 # Folder cadangan/opsional (saat ini berisi .gitkeep)
│   └── produk/                   # Folder cadangan/opsional (stok dipantau di owner/index.php)
├── pelanggan/                    # Panel Pelanggan
│   ├── keranjang/                # Kelola keranjang & cek stok real-time [Sprint 2]
│   ├── checkout/                 # Ringkasan belanja & buat pesanan [Sprint 2]
│   ├── pembayaran/               # Lihat rekening, unggah & unggah ulang bukti bayar [Sprint 2]
│   ├── pesanan/                  # Riwayat belanja, resi, estimasi & konfirmasi terima [Sprint 2]
│   ├── komplain/                 # Ajukan komplain & lihat kompensasi/refund [Sprint 3]
│   └── profil/                   # Folder cadangan/opsional (saat ini berisi .gitkeep)
├── uploads/                      # Penyimpanan file unggahan (.htaccess aktif)
│   ├── produk/                   # Foto produk yang diunggah Admin
│   ├── bukti_bayar/              # Bukti transfer yang diunggah Pelanggan
│   └── bukti_komplain/           # Foto bukti komplain Pelanggan
├── detail_produk.php             # Halaman publik detail produk [Sprint 1]
├── index.php                     # Halaman utama (Landing Page / Beranda) [Sprint 1]
├── katalog.php                   # Halaman publik katalog, cari & filter [Sprint 1]
├── profil.php                    # Halaman publik profil toko, peta Sigando & WA [Sprint 1]
└── README.md
```

> Penjelasan rinci setiap folder, status file per sprint, serta pemetaan ke 12 tabel dan 32 User Story tersedia di [docs/STRUKTUR_FOLDER.md](docs/STRUKTUR_FOLDER.md).

---

## Instalasi & Menjalankan di XAMPP

1. **Letakkan proyek di `htdocs`:**
   Pastikan folder proyek berada di `C:\xampp\htdocs\mitra-talang` atau `D:\xampp\htdocs\mitra-talang`.
   *(Jika folder di `htdocs` berbeda nama, sesuaikan `define('BASE_URL', '/mitra-talang/');` di `config/app.php`.)*
2. **Jalankan Apache & MySQL** melalui **XAMPP Control Panel**.
3. **Buat & impor basis data:**
   - Buka `http://localhost/phpmyadmin`.
   - Buat database baru bernama **`db_mitra_talang`** (atau langsung impor karena berkas SQL sudah berisi perintah `CREATE DATABASE` / tabel lengkap).
   - Impor berkas [database/mitra_talang.sql](database/mitra_talang.sql).
4. **Cek konfigurasi koneksi (`config/database.php`):**
   Pastikan pengaturan koneksi `mysqli` mengarah ke host `localhost`, user `root`, kata sandi kosong (`''`), dan basis data `db_mitra_talang` (`utf8mb4`).
5. **Akses aplikasi di browser:**
   - Beranda Publik: `http://localhost/mitra-talang/`
   - Halaman Login: `http://localhost/mitra-talang/auth/login.php`

### Akun Uji Coba Bawaan (`database/mitra_talang.sql`)

| Role | Email | Kata Sandi | Panel Tujuan |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin@mitratalang.id` | `admin12345` | `admin/index.php` |
| **Owner** | `owner@mitratalang.id` | `owner12345` | `owner/index.php` |
| **Pelanggan** | `pelanggan@mitratalang.id` | `pelanggan12345` | `katalog.php` / `pelanggan/` |

---

## Dokumentasi Pendukung

- [docs/STRUKTUR_FOLDER.md](docs/STRUKTUR_FOLDER.md) — Peta lengkap struktur folder, status implementasi per sprint, konvensi PHP Native `mysqli`, serta relasi 12 tabel & 32 User Story.
- [docs/Backlog_Mitra_Talang.xlsx](docs/Backlog_Mitra_Talang.xlsx) — Dokumen Product Backlog resmi (**32 User Story / 108 SP**) beserta matriks penilaian prioritas.
- [docs/Rincian_Fitur_per_Sprint_Mitra_Talang.xlsx](docs/Rincian_Fitur_per_Sprint_Mitra_Talang.xlsx) — Rincian fitur per sprint (Sprint 1–3), pembagian tugas 5 anggota tim, dan rekap beban Story Points.
- [docs/MitraTalang_UseCase.eap](docs/MitraTalang_UseCase.eap) — Model Sparx Enterprise Architect (Use Case Diagram & papan Kanban Product Backlog serta Sprint 1–3 untuk 32 User Story / 108 SP).
- [docs/PEMBAGIAN_TUGAS_LANDING_PAGE.md](docs/PEMBAGIAN_TUGAS_LANDING_PAGE.md) — Panduan pembagian tugas & QA dasar tahap Landing Page (Sprint 1).
