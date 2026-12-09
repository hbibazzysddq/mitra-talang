# 🌾 Sistem Informasi Penjualan Beras dan Kopi Mitra Talang

![Status](https://img.shields.io/badge/Status-In%20Development-blue)
![Methodology](https://img.shields.io/badge/Methodology-Agile%20(Scrum)-green)
![Tech Stack](https://img.shields.io/badge/Stack-PHP%20Native%20%7C%20MySQL%20%7C%20PDO%20%7C%20Bootstrap%205-777BB4)
![Team](https://img.shields.io/badge/Team-Kelompok%20SIDDIIQ%20GROUP%20%E2%80%94%20PNP-orange)

Repository Proyek Pengembangan Sistem / Proyek Berbasis Pembelajaran (**PBL**) Program Studi **D3 Manajemen Informatika**, Jurusan Teknologi Informasi, **Politeknik Negeri Padang (2026)** yang dikembangkan oleh **Kelompok SIDDIIQ GROUP** menggunakan metodologi **Agile (Scrum)**.

---

## Daftar Isi

1. [Tentang Proyek](#1-tentang-proyek)
2. [Ruang Lingkup dan Batasan Sistem](#2-ruang-lingkup-dan-batasan-sistem)
3. [Aktor dan Hak Akses](#3-aktor-dan-hak-akses)
4. [Fitur Utama Aplikasi](#4-fitur-utama-aplikasi)
5. [Metodologi Pengembangan Agile](#5-metodologi-pengembangan-agile)
6. [Tim Pengembang](#6-tim-pengembang)
7. [Product Backlog dan Rencana Sprint](#7-product-backlog-dan-rencana-sprint)
8. [Alur Kerja Git](#8-alur-kerja-git)
9. [Teknologi dan Standar Kualitas](#9-teknologi-dan-standar-kualitas)
10. [Struktur Direktori Proyek](#10-struktur-direktori-proyek)
11. [Panduan Instalasi Lokal](#11-panduan-instalasi-lokal)
12. [Pengujian dan Validasi](#12-pengujian-dan-validasi)
13. [Dokumentasi dan Referensi](#13-dokumentasi-dan-referensi)

---

## 1. Tentang Proyek

**Sistem Informasi Penjualan Beras dan Kopi Mitra Talang Berbasis Website** merupakan aplikasi web untuk mendukung digitalisasi penjualan, pengelolaan persediaan, pemrosesan pesanan, serta pelaporan keuangan usaha **Mitra Talang** yang berlokasi di **Kawasan Sigando, Kecamatan Padang Panjang Timur, Kota Padang Panjang, Sumatera Barat**.

Aplikasi ini menjembatani **Pelanggan**, **Admin**, dan **Owner** dalam satu sistem terpusat mulai dari katalog produk daring, checkout, pembayaran transfer bank, validasi pembayaran, pengurangan stok otomatis, pencatatan nomor resi pengiriman **JNE / J&T**, penanganan komplain dan kompensasi/refund, hingga laporan transaksi dan pendapatan.

### Manfaat Bisnis
- Memperluas jangkauan pemasaran sehingga pelanggan dapat melihat katalog produk beras dan kopi, harga, foto, dan stok secara daring tanpa harus datang ke toko.
- Meminimalkan kesalahan pencatatan transaksi, perhitungan total belanja, dan pemeriksaan stok yang sebelumnya dilakukan secara manual.
- Mempercepat validasi bukti transfer bank dan pembaruan stok otomatis setelah pembayaran dinyatakan valid.
- Mempermudah pelanggan melihat nomor resi dan perkiraan estimasi pengiriman **JNE** atau **J&T** langsung dari website.
- Membantu **Owner** memantau kinerja penjualan, produk paling banyak terjual, persediaan barang, aktivitas admin, serta laporan pendapatan per periode.

---

## 2. Ruang Lingkup dan Batasan Sistem

### Ruang Lingkup
- Menampilkan halaman beranda (kategori dan produk unggulan), katalog produk beras dan kopi, pencarian, filter kategori, detail produk, dan profil usaha secara publik.
- Menyediakan fitur registrasi dan login bagi **Pelanggan**, serta login khusus untuk **Admin** dan **Owner** sesuai hak akses masing-masing.
- Menyediakan alur pemesanan (*checkout*) dengan pemeriksaan stok otomatis, pembayaran **transfer bank manual** (unggah bukti pembayaran), validasi oleh Admin, pengurangan stok otomatis, serta pencatatan nomor resi **JNE** atau **J&T**.
- Menyediakan fitur pemantauan riwayat belanja (termasuk nomor resi & perkiraan estimasi tiba), konfirmasi penerimaan barang (termasuk status selesai otomatis setelah melewati perkiraan estimasi hari yang diinput Admin), pengajuan komplain, pemberian kompensasi oleh Admin, dan pemrosesan refund oleh Owner.
- Menyediakan pengelolaan produk, stok, keuangan (pemasukan dan pengeluaran operasional), cetak struk/invoice/riwayat belanja, serta cetak laporan transaksi bagi Owner.
- Menyediakan tautan kontak **WhatsApp Mitra Talang** untuk layanan pelanggan dan pengajuan retur produk.

### Batasan Sistem
- **Aplikasi berbasis website** — dijalankan melalui web browser pada perangkat desktop, tablet, dan mobile (bukan aplikasi mobile native).
- **Pembayaran melalui transfer bank** — bukti pembayaran diunggah pelanggan dan diperiksa serta divalidasi secara manual oleh Admin.
- **Pengiriman menggunakan JNE atau J&T (input manual oleh Admin)** — tanpa integrasi API kurir atau pelacakan otomatis; Admin cukup memilih kurir (`JNE`/`J&T`), memasukkan nomor resi, dan mengisi perkiraan waktu estimasi pengiriman secara manual agar dapat dilihat pelanggan.
- **Pengajuan retur melalui WhatsApp** — fitur retur barang tidak diproses di dalam sistem website; pelanggan diarahkan menghubungi Mitra Talang melalui WhatsApp resmi toko.
- **Kategori pengguna sistem** — pengguna yang login dibatasi menjadi tiga role utama: **Pelanggan (Customer)**, **Admin**, dan **Owner**.

---

## 3. Aktor dan Hak Akses

| Aktor | Deskripsi | Hak Akses Utama |
| :--- | :--- | :--- |
| **Pengunjung (Publik)** | Masyarakat umum tanpa login | Melihat halaman beranda (kategori & produk unggulan), katalog & detail produk, informasi toko, peta lokasi, serta tautan WhatsApp |
| **Pelanggan (Customer)** | Pengguna terdaftar yang telah login | Mengelola profil, menambah produk ke keranjang, melakukan *checkout*, mengunggah bukti transfer bank, memantau riwayat belanja, status pesanan, nomor resi & estimasi tiba, mengonfirmasi pesanan diterima, serta mengajukan komplain |
| **Admin** | Pengelola operasional harian toko | Login panel Admin, CRUD kategori & produk, kelola stok, validasi pembayaran (`Valid`/`Ditolak`), update status & kemas pesanan, cetak struk/invoice/riwayat belanja, input kurir JNE/J&T, nomor resi & estimasi pengiriman manual, tindak lanjut komplain & kompensasi, catat keuangan, serta kelola informasi toko |
| **Owner** | Pemilik usaha / pengambil keputusan | Login panel Owner, memantau dan mengelola data produk/harga/stok, memantau aktivitas admin, memeriksa transaksi, memproses refund, serta melihat dan mencetak laporan penjualan & pendapatan |
| **Pengiriman JNE / J&T *(Eksternal)*** | Jasa kurir pihak ketiga | Mengirimkan paket ke alamat pelanggan dan menerbitkan nomor resi (tidak terhubung langsung ke sistem; nomor resi & perkiraan waktu tiba diinput manual oleh Admin) |

---

## 4. Fitur Utama Aplikasi

Mengacu pada Kebutuhan Fungsional (`FR-01`–`FR-24`) dan Use Case (`UC-01`–`UC-13`) dalam Laporan Akhir:

### A. Sisi Pengunjung & Pelanggan
1. **Beranda & Informasi Toko (`FR-03`, `FR-05`, `UC-03`)**: Menampilkan kategori, produk unggulan, alamat, lokasi peta, serta tautan WhatsApp resmi Mitra Talang (termasuk untuk pengajuan retur).
2. **Katalog & Detail Produk (`FR-04`, `UC-03`)**: Daftar produk beras dan kopi (nama, foto, harga, ketersediaan stok), pencarian kata kunci, filter kategori, dan detail produk.
3. **Registrasi & Login Pelanggan (`FR-01`, `FR-02`, `UC-01`, `UC-02`)**: Pendaftaran akun dengan validasi email unik dan password minimal 8 karakter yang di-hash menggunakan `bcrypt`, serta login sesuai hak akses.
4. **Keranjang & Checkout (`FR-08`, `FR-09`, `UC-04`)**: Penentuan jumlah pembelian dengan validasi stok tersedia, perhitungan subtotal dan total harga otomatis dalam format Rupiah secara real-time, serta pengisian alamat pengiriman.
5. **Pembayaran Transfer Bank (`FR-10`, `FR-11`, `UC-04`)**: Informasi rekening tujuan transfer, unggah bukti pembayaran (JPG/PNG/PDF) dengan status awal *Menunggu Verifikasi*, serta unggah ulang jika pembayaran ditolak.
6. **Riwayat Belanja, Resi & Penerimaan (`FR-16`, `FR-17`, `UC-05`, `UC-06`)**: Pemantauan status pesanan (*Menunggu Pembayaran*, *Diproses*, *Dikirim*, *Selesai*, *Dibatalkan*), status pembayaran, kurir (`JNE`/`J&T`), nomor resi, dan perkiraan waktu tiba dari Admin, serta konfirmasi penerimaan atau selesai otomatis setelah melewati estimasi hari manual.
7. **Pengajuan Komplain (`FR-18`, `UC-06`)**: Form pengajuan komplain beserta alasan dan unggah bukti untuk ditindaklanjuti oleh Admin.

### B. Sisi Admin (Panel Operasional)
1. **Dashboard Admin**: Ringkasan pesanan baru, pembayaran menunggu verifikasi, notifikasi komplain, dan status persediaan produk.
2. **Kelola Kategori, Produk & Stok (`FR-06`, `FR-07`, `UC-07`)**: Operasi CRUD kategori dan produk (termasuk foto, harga tervalidasi tidak negatif, dan penanda produk unggulan), pembaruan stok dengan catatan waktu (`tanggal_update`), serta peringatan stok habis.
3. **Validasi Pembayaran & Potong Stok Otomatis (`FR-11`, `FR-12`, `UC-08`)**: Pemeriksaan bukti transfer pelanggan untuk ditetapkan *Valid* atau *Ditolak*; pembayaran valid otomatis mengurangi stok dan mencatat pemasukan.
4. **Kelola Pesanan, Pengemasan & Cetak Dokumen (`FR-13`, `FR-14`, `UC-09`)**: Pembaruan status pesanan, pengemasan barang, cetak struk/invoice, dan cetak riwayat belanja pelanggan.
5. **Pengiriman, Input Nomor Resi & Estimasi Manual (`FR-15`, `UC-09`, `UC-13`)**: Pemilihan kurir (`JNE` atau `J&T`), pengisian nomor resi, dan pengisian manual perkiraan estimasi waktu pengiriman (dalam hari); status pesanan otomatis berubah menjadi *Dikirim* tanpa perlu pembaruan status pelacakan berlapis dari kurir.
6. **Penanganan Komplain & Kompensasi (`FR-19`, `UC-10`)**: Pemeriksaan keluhan dan bukti pelanggan, penetapan kompensasi/solusi, atau meneruskan pengajuan refund ke Owner.
7. **Pencatatan Keuangan (`FR-21`, `UC-11`)**: Rekap pemasukan dari transaksi valid dan pencatatan pengeluaran operasional.
8. **Kelola Informasi Toko (`FR-05`)**: Pengelolaan data `info_toko` (profil, alamat, peta lokasi, dan nomor WhatsApp).

### C. Sisi Owner (Panel Pemantauan & Laporan)
1. **Dashboard Owner & Statistik Otomatis (`FR-22`, `FR-24`)**: Ringkasan total penjualan, pendapatan per periode, produk paling banyak terjual, kondisi stok, dan pemantauan aktivitas admin.
2. **Pantau & Kelola Produk (`FR-06`, `FR-07`, `FR-22`)**: Pengelolaan data produk, harga, foto, dan stok.
3. **Pemeriksaan Transaksi & Proses Refund (`FR-20`, `FR-22`, `UC-12`)**: Peninjauan seluruh transaksi dan pemrosesan pengembalian dana (*refund*) yang langsung tercatat ke data keuangan.
4. **Laporan Transaksi & Cetak Laporan (`FR-23`, `FR-24`, `UC-12`)**: Laporan berdasarkan periode tertentu yang memuat total penjualan, riwayat transaksi, produk terjual, jumlah stok, dan pendapatan, lengkap dengan fitur cetak.

---

## 5. Metodologi Pengembangan Agile

Proyek ini dikembangkan menggunakan pendekatan **Agile (Scrum)** secara iteratif dan inkremental agar setiap modul utama dapat segera diuji dan disesuaikan dengan kebutuhan operasional **Mitra Talang**.

### Siklus & Seremoni Agile
1. **Product Backlog Refinement**: Menyusun dan memprioritaskan kebutuhan fungsional (`FR-01`–`FR-24`) dan use case (`UC-01`–`UC-13`).
2. **Sprint Planning**: Menentukan target *Sprint Backlog* di awal tiap sprint (durasi **1–2 minggu per sprint**).
3. **Daily Stand-up / Check-in**: Sinkronisasi singkat progres pengerjaan, rencana harian, dan hambatan (*blocker*).
4. **Development & Code Review**: Pengerjaan pada *feature branch* per modul, diikuti *Pull Request* dan peninjauan kode sebelum di-*merge*.
5. **Sprint Review & Retrospective**: Demonstrasi hasil sprint serta evaluasi proses kerja tim.

### Definition of Done (DoD)
Sebuah fitur dinyatakan **Selesai (Done)** apabila:
- [ ] Diimplementasikan dengan PHP Native + PDO (*prepared statements*) dan memenuhi validasi keamanan dasar (anti SQL Injection, XSS, CSRF, dan validasi berkas unggahan).
- [ ] Tampilan responsif pada desktop, tablet, dan mobile dengan Bootstrap 5.
- [ ] Lolos pengujian fungsional tanpa error PHP/SQL.
- [ ] Melalui *Pull Request*, *code review*, dan berhasil di-*merge* ke branch `dev`/`main`.

---

## 6. Tim Pengembang

Proyek ini disusun dan dikembangkan oleh **Kelompok SIDDIIQ GROUP** — Program Studi D3 Manajemen Informatika, Jurusan Teknologi Informasi, Politeknik Negeri Padang (2026):

| No. | Nama Anggota | NIM |
| :---: | :--- | :---: |
| 1 | **Habib Azizy Siddiq** | `2501092004` |
| 2 | **Andhika Ramadhan** | `2501092001` |
| 3 | **Matsna Zakiyatur Rosyidah** | `2501091010` |
| 4 | **Ilfi Rahmi Afzal** | `2501092013` |
| 5 | **Naura Dzakirah** | `2501091016` |

> Untuk rincian pembagian file dan alur commit khusus tahap *landing page*, lihat [docs/PEMBAGIAN_TUGAS_LANDING_PAGE.md](docs/PEMBAGIAN_TUGAS_LANDING_PAGE.md).

---

## 7. Product Backlog dan Rencana Sprint

### Daftar Product Backlog

| ID | Fitur / User Story | Aktor | Prioritas | Target Sprint |
| :--- | :--- | :--- | :---: | :---: |
| `PB-01` | Setup arsitektur folder, koneksi PDO, skema 13 tabel SQL (`mitra_talang.sql`) & seeder | Sistem | High | Sprint 1 |
| `PB-02` | Landing Page publik (`index.php`, `katalog.php`, `profil.php`), layout bersama & info kontak WhatsApp | Pengunjung | High | Sprint 1 |
| `PB-03` | Registrasi pelanggan (`bcrypt`), login multi-role (`Pelanggan`, `Admin`, `Owner`), session & RBAC (`UC-01`, `UC-02`) | Pelanggan, Admin, Owner | High | Sprint 1 |
| `PB-04` | Kerangka Panel Admin & CRUD Kategori Produk (`kategori`) | Admin | High | Sprint 1 |
| `PB-05` | CRUD Produk (foto & penanda unggulan) dan pengelolaan stok + peringatan stok habis (`UC-07`) | Admin, Owner | High | Sprint 2 |
| `PB-06` | Keranjang Belanja (`keranjang/`), validasi stok, perhitungan subtotal/total real-time & Checkout (`UC-04`) | Pelanggan | High | Sprint 2 |
| `PB-07` | Pembayaran Transfer Bank Manual & unggah bukti pembayaran (`UC-04`, `FR-10`) | Pelanggan | High | Sprint 2 |
| `PB-08` | Kelola profil pelanggan (`pelanggan/profil/`) | Pelanggan | Medium | Sprint 2 |
| `PB-09` | Validasi pembayaran (`Valid`/`Ditolak`), pengurangan stok otomatis & pencatatan pemasukan (`UC-08`) | Admin | High | Sprint 3 |
| `PB-10` | Kelola pesanan (5 status), pengemasan, cetak struk/invoice & cetak riwayat belanja (`UC-09`) | Admin | High | Sprint 3 |
| `PB-11` | Pemilihan kurir (`JNE`/`J&T`), input nomor resi & perkiraan estimasi pengiriman manual oleh Admin (`UC-09`, `UC-13`) | Admin | High | Sprint 3 |
| `PB-12` | Riwayat belanja pelanggan, lihat nomor resi & estimasi tiba, konfirmasi penerimaan & auto-selesai melewati estimasi (`UC-05`, `UC-06`) | Pelanggan | High | Sprint 3 |
| `PB-13` | Pengajuan komplain pelanggan, pemberian kompensasi Admin & pemrosesan refund Owner (`UC-06`, `UC-10`, `UC-12`) | Pelanggan, Admin, Owner | High | Sprint 4 |
| `PB-14` | Pencatatan pengeluaran operasional, kelola informasi toko (`info_toko`) & pemantauan aktivitas admin | Admin, Owner | Medium | Sprint 4 |
| `PB-15` | Dashboard Owner, statistik otomatis produk terlaris & laporan transaksi/pendapatan per periode + cetak (`UC-12`) | Owner | High | Sprint 4 |
| `PB-16` | Audit keamanan (RBAC, PDO, CSRF, XSS, validasi upload), uji kinerja (`NFR.1`–`NFR.3`), Integration Testing & UAT | Tim & Mitra Talang | High | Sprint 5 |

### Roadmap Sprint

| Sprint | Fokus Utama | Deliverable |
| :--- | :--- | :--- |
| **Sprint 1** | Fondasi Sistem, Landing Page & Otentikasi | Struktur folder & 13 tabel database aktif, Landing Page (`index.php`, `katalog.php`, `profil.php`) berjalan, Login/Register 3 role & CRUD Kategori siap |
| **Sprint 2** | Inventaris, Keranjang, Checkout & Pembayaran | CRUD Produk & Stok berjalan, alur Keranjang → Checkout → Unggah Bukti Transfer Bank berfungsi |
| **Sprint 3** | Validasi Pembayaran, Pesanan & Pengiriman Resi | Validasi pembayaran & potong stok otomatis, kelola pesanan, cetak invoice/riwayat, input resi & estimasi JNE/J&T manual, serta pantau riwayat & auto-selesai |
| **Sprint 4** | Komplain, Refund, Keuangan & Laporan Owner | Alur komplain & kompensasi, refund Owner, pencatatan pemasukan/pengeluaran, kelola informasi toko, dan cetak laporan Owner |
| **Sprint 5** | Pengujian Menyeluruh, Keamanan & UAT | Pengujian fungsional `UC-01`–`UC-13`, uji integrasi *end-to-end*, validasi NFR & keamanan, serta UAT bersama pihak Mitra Talang |

---

## 8. Alur Kerja Git

Proyek menggunakan alur *branching* paralel agar setiap anggota dapat mengerjakan modul masing-masing tanpa konflik:

- `main` — Branch stabil siap demo/rilis (*production-ready*).
- `dev` — Branch integrasi pengembangan aktif per sprint.
- `feature/<nama-fitur>` — Branch pengerjaan fitur per modul.

### Penamaan Branch per Modul
- `feature/db-config-auth` — Skema `database/`, `config/database.php`, `includes/auth.php`, `includes/csrf.php`, dan `auth/`
- `feature/pelanggan-checkout` — `pelanggan/keranjang/`, `pelanggan/checkout/`, `pelanggan/pembayaran/`, dan `uploads/bukti_bayar/`
- `feature/pelanggan-pesanan-komplain` — `pelanggan/pesanan/`, `pelanggan/komplain/`, `pelanggan/profil/`, dan `uploads/bukti_komplain/`
- `feature/admin-operasional` — `admin/` (`kategori/`, `produk/`, `stok/`, `pembayaran/`, `pesanan/`, `pengiriman/`, `komplain/`, `keuangan/`, `konten/`) dan `uploads/produk/`
- `feature/owner-laporan` — `owner/` (`produk/`, `transaksi/`, `refund/`, `laporan/`, `pengguna/`) dan `assets/css/cetak.css`

### Aturan Commit dan Pull Request
1. Ambil pembaruan terbaru dari `dev` sebelum membuat branch baru:
   ```bash
   git checkout dev
   git pull origin dev
   git checkout -b feature/nama-fitur
   ```
2. Gunakan pesan commit yang jelas dan deskriptif (misal `feat: ...`, `fix: ...`, `docs: ...`).
3. Ajukan **Pull Request (PR)** ke branch `dev` setelah fitur diuji di lokal, lalu lakukan *code review* sebelum di-*merge*.

---

## 9. Teknologi dan Standar Kualitas

### Tech Stack
- **Backend**: PHP Native prosedural per peran dengan **PDO (PHP Data Objects)**
- **Database**: MySQL / MariaDB (13 tabel relasional sesuai Physical Design)
- **Web Server**: Apache / Nginx (lokal menggunakan XAMPP atau Laragon)
- **Frontend**: HTML5, CSS3, JavaScript, dan **Bootstrap 5.3.9 (CDN)**
- **Integrasi Eksternal**:
  - Tautan **WhatsApp** (`https://wa.me/...`) untuk layanan pelanggan dan pengajuan retur
  - Pencatatan pengiriman **JNE / J&T** secara manual (kurir, nomor resi, dan perkiraan estimasi pengiriman tanpa API kurir)

### Standar Kualitas dan Kebutuhan Non-Fungsional (`NFR.1`–`NFR.3`)
- **Kinerja (`NFR.1`)**: Halaman beranda, katalog produk, dan proses checkout maksimal **3 detik** pada koneksi normal; pencarian, filter produk, dan pembaruan status maksimal **2 detik**.
- **Keamanan (`NFR.2`)**: Autentikasi dan **RBAC** untuk tiga role (**Pelanggan**, **Admin**, **Owner**), password minimal **8 karakter** dengan hash `bcrypt`, *Prepared Statements* PDO (anti SQL Injection), *output escaping* `htmlspecialchars` (anti XSS), proteksi token CSRF, pembatasan data riwayat milik pelanggan masing-masing, serta validasi format (`JPG`, `PNG`, `PDF`) dan ukuran berkas unggahan.
- **Atribut Kualitas (`NFR.3`)**: *Uptime* ≥ **99%** dengan pemulihan maksimal **15 menit**, navigasi utama maksimal **3 klik**, kompatibel lintas browser (Chrome, Firefox, Edge, Safari) dan responsif (desktop, tablet, mobile), serta backup basis data berkala.

---

## 10. Struktur Direktori Proyek

Struktur berikut menggunakan pola **PHP Native prosedural per peran** (`auth/`, `pelanggan/`, `admin/`, `owner/`) yang selaras dengan file *landing page* di root:

```text
mitra-talang/
├── index.php                       # Halaman beranda / landing page publik
├── katalog.php                     # Halaman katalog, pencarian & filter produk
├── profil.php                      # Halaman profil usaha, lokasi peta & kontak WA
├── README.md
│
├── assets/                         # Aset statis frontend
│   ├── css/                        # global.css, home.css, katalog.css, profil.css
│   ├── js/                         # global.js, home.js, katalog.js, profil.js
│   └── img/                        # Gambar hero, kategori, produk & banner profil
│
├── config/
│   └── app.php                     # Konfigurasi toko & helper tampilan
│
├── database/                       # Skema mitra_talang.sql (13 tabel) & seeder
│
├── includes/                       # Komponen UI bersama (head, navbar, footer) & helper auth/csrf/upload
│
├── auth/                           # Login multi-role, registrasi pelanggan & logout
│
├── pelanggan/                      # Modul khusus Pelanggan (wajib login role: pelanggan)
│   ├── keranjang/                  # Tambah, ubah jumlah & hapus item keranjang
│   ├── checkout/                   # Validasi stok, alamat kirim & buat pesanan
│   ├── pembayaran/                 # Info rekening & unggah bukti transfer bank
│   ├── pesanan/                    # Riwayat belanja, detail, no. resi, estimasi tiba & konfirmasi terima
│   ├── komplain/                   # Ajukan komplain beserta bukti & lihat kompensasi
│   └── profil/                     # Lihat & ubah profil pelanggan
│
├── admin/                          # Panel operasional Admin (wajib login role: admin)
│   ├── kategori/                   # CRUD kategori produk
│   ├── produk/                     # CRUD produk beras & kopi + foto + produk unggulan
│   ├── stok/                       # Update jumlah stok & peringatan stok habis
│   ├── pembayaran/                 # Validasi bukti bayar (Valid/Ditolak) & potong stok otomatis
│   ├── pesanan/                    # Update status pesanan, kemas barang & cetak invoice/riwayat
│   ├── pengiriman/                 # Pilih kurir JNE/J&T, input nomor resi & estimasi hari manual
│   ├── komplain/                   # Tindak lanjut komplain & pemberian kompensasi
│   ├── keuangan/                   # Pemasukan transaksi valid & pengeluaran operasional
│   └── konten/                     # Kelola informasi toko (profil, peta & WhatsApp)
│
├── owner/                          # Panel pemantauan Owner (wajib login role: owner)
│   ├── produk/                     # Pantau & kelola produk, harga, foto & stok
│   ├── transaksi/                  # Cek seluruh transaksi penjualan
│   ├── refund/                     # Periksa & proses refund (tercatat ke keuangan)
│   ├── laporan/                    # Laporan penjualan, stok & pendapatan per periode + cetak
│   └── pengguna/                   # Pantau akun & aktivitas admin
│
├── uploads/                        # Penyimpanan berkas unggahan
│   ├── produk/                     # Foto produk
│   ├── bukti_bayar/                # Bukti transfer bank pelanggan (JPG/PNG/PDF)
│   └── bukti_komplain/             # Lampiran bukti komplain pelanggan
│
└── docs/                           # Dokumentasi internal tim
    ├── PEMBAGIAN_TUGAS_LANDING_PAGE.md
    └── STRUKTUR_FOLDER.md
```

> Untuk pohon lengkap hingga rencana nama file, pemetaan Use Case (`UC-01`–`UC-13`), Kebutuhan Fungsional (`FR-01`–`FR-24`), pemetaan **13 tabel basis data**, serta konvensi teknis (`__DIR__`, `BASE_URL`, keamanan upload), baca [docs/STRUKTUR_FOLDER.md](docs/STRUKTUR_FOLDER.md).

---

## 11. Panduan Instalasi Lokal

### Menjalankan Tampilan Landing Page Saat Ini
1. **Clone repository** ke direktori web server lokal (`htdocs` pada XAMPP atau `www` pada Laragon):
   ```bash
   git clone https://github.com/hbibazzysddq/mitra-talang.git
   cd mitra-talang
   ```
2. Pilih salah satu cara menjalankan di lokal:
   - **XAMPP:** Letakkan folder di `C:\xampp\htdocs\mitra-talang` (atau `D:\xampp\htdocs\mitra-talang`), nyalakan **Apache**, lalu buka `http://localhost/mitra-talang/index.php`.
   - **Laragon:** Letakkan folder di `C:\laragon\www\mitra-talang`, klik **Start All**, lalu buka `http://localhost/mitra-talang/index.php`.
   - **PHP Built-in Server:** Jalankan perintah berikut di dalam folder `mitra-talang`, lalu buka `http://localhost:8000/index.php`:
     ```bash
     php -S localhost:8000
     ```

### Setup Database MySQL *(Tahap Integrasi Backend)*
1. Jalankan **Apache** dan **MySQL** melalui XAMPP atau Laragon.
2. Buat database baru di phpMyAdmin (misalnya `db_mitra_talang`) lalu impor berkas skema `database/mitra_talang.sql` dan data awal *(ketika modul database telah ditambahkan)*.
3. Sesuaikan konfigurasi koneksi PDO pada `config/database.php` (host, nama database, username, password) serta konstanta `BASE_URL` dan info toko pada `config/app.php`.

---

## 12. Pengujian dan Validasi

1. **Functional / Unit Testing**: Pengujian fungsi inti pada setiap use case (`UC-01`–`UC-13`), validasi input formulir, keamanan unggah berkas, hak akses RBAC per role, dan perhitungan total/laporan.
2. **Integration Testing**: Pengujian alur *end-to-end* antar aktor:
   `Registrasi & Login` → `Katalog & Checkout` → `Unggah Bukti Transfer` → `Validasi Admin & Potong Stok Otomatis` → `Kemas, Cetak Invoice & Input Resi JNE/J&T` → `Konfirmasi Terima / Komplain & Kompensasi` → `Proses Refund & Cetak Laporan Owner`.
3. **User Acceptance Testing (UAT)**: Pengujian langsung bersama pihak **Mitra Talang** untuk memastikan seluruh alur memenuhi kebutuhan operasional toko.

---

## 13. Dokumentasi dan Referensi

### Dokumentasi Proyek
- [Panduan Struktur Folder & Pemetaan Fitur](docs/STRUKTUR_FOLDER.md)
- [Pembagian Tugas & Checklist QA Landing Page](docs/PEMBAGIAN_TUGAS_LANDING_PAGE.md)

### Referensi
- *Laporan Akhir Proyek Pengembangan Sistem: Sistem Informasi Penjualan Beras dan Kopi Mitra Talang Berbasis Website* (Bab I–IV) — Kelompok SIDDIIQ GROUP, Politeknik Negeri Padang (2026).
- Dokumen Analisis & Desain Sistem: BPMN (*As-Is* & *To-Be*), Use Case Diagram & Description, ERD / Logical / Physical Design, Activity Diagram, Sequence Diagram, dan Class Diagram Mitra Talang.
- Dokumentasi resmi PHP (PDO & Password Hashing), MySQL/MariaDB, Bootstrap 5.3.9, dan standar keamanan web OWASP Top 10.
