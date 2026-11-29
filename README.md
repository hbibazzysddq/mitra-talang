# 🌾 Website Inventaris dan Penjualan Mitra Talang

![Status](https://img.shields.io/badge/Status-In%20Development-blue)
![Methodology](https://img.shields.io/badge/Methodology-Agile%20(Scrum)-green)
![Tech Stack](https://img.shields.io/badge/Stack-PHP%20Native%20%7C%20MySQL%20%7C%20PDO-777BB4)
![Team](https://img.shields.io/badge/Team-Kelompok%202%20%E2%80%94%20SIDDIQ%20GROUP-orange)

Repository Proyek Berbasis Pembelajaran (**PBL**) Semester 3 — **Website Inventaris dan Penjualan Mitra Talang** yang dikembangkan oleh **Kelompok 2: SIDDIQ GROUP** menggunakan metodologi **Agile (Scrum)**.

---

## 📑 Daftar Isi

1. [Tentang Proyek](#-tentang-proyek)
2. [Ruang Lingkup & Batasan Sistem](#-ruang-lingkup--batasan-sistem)
3. [Aktor & Hak Akses](#-aktor--hak-akses)
4. [Fitur Utama Aplikasi](#-fitur-utama-aplikasi)
5. [Metodologi Pengembangan (Agile)](#-metodologi-pengembangan-agile)
6. [Tim Pengembang & Pembagian Tugas Fitur](#-tim-pengembang--pembagian-tugas-fitur)
7. [Product Backlog & Rencana Sprint](#-product-backlog--rencana-sprint)
8. [Alur Kerja Git (Agile Git Workflow)](#-alur-kerja-git-agile-git-workflow)
9. [Teknologi & Standar Kualitas](#-teknologi--standar-kualitas)
10. [Rencana Struktur Direktori](#-rencana-struktur-direktori)
11. [Panduan Instalasi Lokal](#-panduan-instalasi-lokal)
12. [Pengujian & Validasi](#-pengujian--validasi)

---

## 📌 Tentang Proyek

**Website Inventaris dan Penjualan Mitra Talang** adalah aplikasi web mandiri (*standalone*) untuk mendukung operasional usaha jual beli beras, penggilingan padi (*heler*), dan bubuk kopi giling **Mitra Talang**.

### Manfaat Bisnis
- Mengurangi kesalahan dan data tertinggal akibat pencatatan manual.
- Menggantikan pengelolaan data berbasis Excel yang terpisah-pisah menjadi satu sistem terpusat.
- Memperluas jangkauan pemasaran melalui katalog produk daring.
- Mengintegrasikan alur pesanan, pembayaran, pengelolaan stok, pencatatan transaksi/keuangan, dan pelaporan dalam satu basis data.

---

## 🎯 Ruang Lingkup & Batasan Sistem

### Ruang Lingkup
- Menampilkan katalog produk dan profil usaha kepada pengunjung melalui *landing page*.
- Memungkinkan pelanggan mendaftar, memesan produk, melihat riwayat pesanan, dan membayar melalui **transfer bank manual** (unggah bukti transfer) atau **payment gateway** (opsional, mode *sandbox*).
- Memungkinkan admin memverifikasi pembayaran serta mengelola produk, kategori, stok, pesanan, transaksi, dan keuangan secara terpusat.
- Menyediakan fitur laporan yang dapat dicetak maupun diekspor.
- Menyediakan informasi kontak/tautan **WhatsApp Mitra Talang** untuk pengajuan retur produk atau penyampaian keluhan.

### Batasan Produk
- **Bukan aplikasi mobile native** — sistem berjalan sebagai aplikasi web responsif (desktop & mobile).
- **Tanpa integrasi kurir otomatis** — tidak mencakup perhitungan ongkos kirim otomatis maupun pelacakan resi kurir.
- **Payment Gateway bersifat opsional** — pembayaran utama yang dijamin tersedia adalah **transfer bank manual**. Integrasi **Midtrans (mode Sandbox)** diprioritaskan setelah seluruh fitur inti selesai.
- **Retur melalui WhatsApp** — tidak terdapat fitur pengajuan retur otomatis di dalam website; pelanggan diarahkan langsung ke WhatsApp resmi Mitra Talang.
- **Target waktu pengembangan** — 1 semester (sampai **Desember 2026**) menggunakan perangkat lunak gratis / *open source*.

---

## 👥 Aktor & Hak Akses

| Aktor | Deskripsi | Hak Akses Utama |
| :--- | :--- | :--- |
| **Pengunjung** | Masyarakat umum tanpa login | Melihat *landing page*, profil usaha, katalog & detail produk, serta informasi kontak WhatsApp |
| **Pelanggan** | Pengguna terdaftar yang telah login | Mengelola profil, menambah produk ke keranjang, melakukan *checkout*, mengunggah bukti transfer, memantau riwayat & status pesanan, serta menghubungi WA untuk retur/keluhan |
| **Admin** | Pemilik atau staf Mitra Talang | Akses penuh ke Panel Admin: verifikasi pembayaran, CRUD kategori & produk, kelola stok, kelola pesanan, pencatatan transaksi & keuangan, serta cetak/ekspor laporan |

---

## ✨ Fitur Utama Aplikasi

### A. Sisi Pengunjung & Pelanggan
1. **Landing Page & Profil Usaha**: Informasi usaha Mitra Talang (beras, penggilingan padi/*heler*, bubuk kopi giling) dan produk unggulan.
2. **Katalog Produk**: Daftar produk, pencarian produk, filter berdasarkan kategori, dan halaman detail produk beserta ketersediaan stok.
3. **Otentikasi Pengguna (`REQ-SRS-001`)**: Registrasi pelanggan baru, login pelanggan, login admin, dan logout.
4. **Reset Password (`REQ-SRS-002`)**: Pemulihan kata sandi melalui tautan verifikasi email.
5. **Keranjang Belanja & Checkout**: Tambah/ubah jumlah/hapus item di keranjang, ringkasan belanja, dan pembuatan pesanan.
6. **Pembayaran**:
   - **Transfer Bank Manual (Utama)**: Menampilkan informasi rekening tujuan dan formulir unggah berkas gambar bukti transfer.
   - **Payment Gateway Midtrans — Sandbox (Opsional)**: Pembayaran daring uji coba dengan sinkronisasi status via *webhook*.
7. **Riwayat & Status Pesanan**: Pelanggan dapat melihat daftar pesanan dan statusnya (*Menunggu Pembayaran*, *Menunggu Verifikasi*, *Diproses*, *Selesai*, *Ditolak/Dibatalkan*).
8. **Informasi Kontak & Pengajuan Retur via WhatsApp (`REQ-SRS-004`)**: Tautan langsung ke WhatsApp Mitra Talang untuk pengajuan retur atau keluhan pelanggan.

### B. Sisi Admin (Panel Pengelolaan)
1. **Dashboard Admin**: Ringkasan jumlah produk, peringatan stok menipis, pesanan masuk terbaru, dan ringkasan transaksi/keuangan.
2. **Verifikasi Pembayaran**: Pemeriksaan gambar bukti transfer pelanggan untuk menyetujui (*approve*) atau menolak (*reject*) pembayaran beserta alasan.
3. **Kelola Kategori & Produk (CRUD)**: Tambah, lihat, ubah, dan hapus kategori serta data produk (nama, harga, deskripsi, foto produk).
4. **Kelola Stok / Inventaris**: Pencatatan stok masuk, stok keluar, penyesuaian stok, mutasi otomatis saat pembayaran disetujui/dibatalkan, dan notifikasi stok menipis.
5. **Kelola Pesanan**: Memantau daftar pesanan, detail item pesanan, dan memperbarui status pemrosesan pesanan.
6. **Pencatatan Transaksi & Keuangan**: Pencatatan pemasukan (penjualan web, penjualan langsung, jasa penggilingan padi/*heler*) dan pengeluaran operasional.
7. **Laporan, Cetak & Ekspor Data**: Laporan penjualan, laporan stok/inventaris, dan laporan keuangan berdasarkan filter periode yang dapat dicetak (Print/PDF) atau diekspor (CSV/Excel).

---

## 🔄 Metodologi Pengembangan (Agile)

Proyek ini dikembangkan menggunakan pendekatan **Agile (Scrum)** secara iteratif dan inkremental agar fitur inti segera dapat diuji dan mendapatkan umpan balik dari pihak Mitra Talang maupun dosen pembimbing.

### Siklus & Seremoni Agile
1. **Product Backlog Refinement**: Menyusun dan memprioritaskan seluruh fitur dari dokumen SRS (`High`, `Medium`, `Low`).
2. **Sprint Planning**: Menentukan target fitur (*Sprint Backlog*) di awal setiap sprint (durasi **1–2 minggu per sprint**).
3. **Daily Stand-up / Check-in Rutin**: Sinkronisasi singkat tim (10–15 menit) membahas *apa yang sudah dikerjakan*, *apa yang akan dikerjakan*, dan *kendala (blocker)*.
4. **Development & Code Review**: Pengembangan pada *feature branch* masing-masing, diikuti *Pull Request* dan *code review* sebelum digabung.
5. **Sprint Review**: Demo fitur yang telah selesai pada akhir sprint untuk memastikan kesesuaian dengan SRS.
6. **Sprint Retrospective**: Evaluasi proses kerja tim agar kolaborasi di sprint berikutnya lebih efektif.

### Definition of Done (DoD)
Sebuah fitur dinyatakan **Selesai (Done)** apabila:
- [ ] Kode ditulis rapi dengan PHP Native + PDO (*prepared statements*) dan lolos validasi keamanan dasar (anti SQL Injection & XSS).
- [ ] Tampilan responsif pada layar desktop dan mobile.
- [ ] Telah diuji secara fungsional tanpa error PHP/SQL.
- [ ] Telah melalui *Pull Request*, *code review*, dan berhasil di-*merge* ke branch `dev`/`main`.

---

## 📋 Product Backlog & Rencana Sprint

### Daftar Product Backlog

| ID | Fitur / User Story | Aktor | Prioritas | PIC | Target Sprint |
| :--- | :--- | :--- | :---: | :--- | :---: |
| `PB-01` | Setup arsitektur PHP Native, koneksi PDO, ERD & skema SQL awal | Sistem | High | Habib | Sprint 1 |
| `PB-02` | Desain UI/UX responsif, komponen layout dasar & Landing Page Mitra Talang | Pengunjung | High | Naura | Sprint 1 |
| `PB-03` | Registrasi pelanggan, Login pelanggan/admin & manajemen sesi/RBAC (`REQ-SRS-001`) | Pelanggan, Admin | High | Andhika | Sprint 1 |
| `PB-04` | Kerangka Panel Admin & CRUD Kategori Produk | Admin | High | Matsna | Sprint 1 |
| `PB-05` | Perancangan alur pencatatan kas/keuangan & penyusunan skenario pengujian awal | Admin, Tim | Medium | Ilfi | Sprint 1 |
| `PB-06` | Katalog produk (daftar, pencarian, filter kategori, detail produk) | Pengunjung, Pelanggan | High | Naura | Sprint 2 |
| `PB-07` | Informasi kontak & tautan WhatsApp untuk pengajuan retur/keluhan (`REQ-SRS-004`) | Pengunjung, Pelanggan | Medium | Naura | Sprint 2 |
| `PB-08` | CRUD Produk (termasuk upload foto) & modul Kelola Stok dasar | Admin | High | Matsna | Sprint 2 |
| `PB-09` | Keranjang Belanja (`Cart`) & proses `Checkout` | Pelanggan | High | Habib | Sprint 2 |
| `PB-10` | Fitur Reset Password via verifikasi email (`REQ-SRS-002`) & Profil Pelanggan | Pelanggan | Medium | Andhika | Sprint 2 |
| `PB-11` | Pencatatan transaksi manual/offline (jasa heler, penjualan toko & pengeluaran) | Admin | High | Ilfi | Sprint 2 |
| `PB-12` | Pembayaran Transfer Bank Manual (unggah & validasi bukti transfer) | Pelanggan | High | Habib | Sprint 3 |
| `PB-13` | Verifikasi Pembayaran (setujui/tolak bukti transfer) di Panel Admin | Admin | High | Habib | Sprint 3 |
| `PB-14` | Riwayat & Status Pesanan (Pelanggan) serta Kelola Pesanan (Admin) | Pelanggan, Admin | High | Andhika | Sprint 3 |
| `PB-15` | Mutasi stok otomatis (terhubung dengan verifikasi pesanan) & Dashboard Admin | Admin | High | Matsna | Sprint 3 |
| `PB-16` | Sinkronisasi otomatis transaksi web ke buku keuangan | Admin | High | Ilfi | Sprint 3 |
| `PB-17` | Laporan Penjualan, Stok & Keuangan (filter periode) + Cetak & Ekspor (PDF/CSV/Excel) | Admin | High | Ilfi | Sprint 4 |
| `PB-18` | Notifikasi stok menipis & riwayat log mutasi stok | Admin | Medium | Matsna | Sprint 4 |
| `PB-19` | Audit keamanan (OWASP Top 10: CSRF, XSS, SQLi, validasi upload) | Sistem | High | Andhika | Sprint 4 |
| `PB-20` | Audit responsivitas Mobile/Desktop & penyempurnaan UX seluruh halaman | Semua | Medium | Naura | Sprint 4 |
| `PB-21` | Integrasi Payment Gateway Midtrans (Mode Sandbox & Webhook) *(Opsional)* | Pelanggan, Sistem | Low | Habib | Sprint 4 |
| `PB-22` | Integration Testing, Bug Fixing, UAT bersama Mitra Talang & Rilis Final | Semua | High | Ilfi *(Lead)* & Tim | Sprint 5 |

---

### Roadmap Sprint (Target Selesai: Desember 2026)

| Sprint | Fokus Utama | Deliverable (Inkrementasi Produk) |
| :--- | :--- | :--- |
| **Sprint 1** | Fondasi Sistem, UI Dasar & Otentikasi | Database aktif, struktur proyek siap, Landing Page tampil, Login/Register & CRUD Kategori berjalan |
| **Sprint 2** | Katalog, Inventaris & Alur Belanja | Katalog + detail produk + kontak WA retur, CRUD Produk & Stok, Keranjang & Checkout, Reset Password, Input Kas Manual |
| **Sprint 3** | Pembayaran Manual, Verifikasi & Pesanan | Alur transaksi *end-to-end* berfungsi: Checkout → Upload Bukti Transfer → Verifikasi Admin → Stok & Keuangan ter-update → Status Pesanan berubah |
| **Sprint 4** | Pelaporan, Keamanan & Fitur Opsional | Laporan lengkap + Cetak/Ekspor, Dashboard & alert stok, audit keamanan & UI responsif, serta Midtrans Sandbox (opsional) |
| **Sprint 5** | Pengujian, UAT & Finalisasi Rilis | Pengujian integrasi menyeluruh, perbaikan bug, validasi UAT dengan pihak Mitra Talang, dokumentasi lengkap, dan rilis versi `1.0` |

---

## 🌿 Alur Kerja Git (Agile Git Workflow)

Untuk mendukung kolaborasi 5 anggota secara paralel tanpa konflik, proyek menggunakan alur *branching* berikut:

- `main` — Branch stabil siap rilis / demo (*production-ready*).
- `dev` — Branch integrasi pengembangan aktif per sprint.
- `feature/<nama-fitur>` — Branch pengerjaan masing-masing fitur oleh anggota.

### Contoh Penamaan Branch
- `feature/auth-login-register` *(Andhika)*
- `feature/landing-katalog-wa` *(Naura)*
- `feature/crud-produk-stok` *(Matsna)*
- `feature/checkout-transfer-manual` *(Habib)*
- `feature/keuangan-laporan-ekspor` *(Ilfi)*

### Aturan Commit & Pull Request
1. Selalu ambil pembaruan terbaru dari `dev` sebelum membuat branch baru:
   ```bash
   git checkout dev
   git pull origin dev
   git checkout -b feature/nama-fitur
   ```
2. Gunakan pesan commit yang jelas dan deskriptif:
   - `feat: tambah halaman katalog produk dan filter kategori`
   - `fix: perbaiki validasi ukuran file bukti transfer`
   - `docs: perbarui dokumentasi ERD dan README`
3. Ajukan **Pull Request (PR)** ke branch `dev` setelah fitur selesai dan diuji lokal, lalu minta minimal 1 rekan tim (terutama *Lead Backend* / *Scrum Master*) untuk melakukan *review* sebelum *merge*.

---

## 🛠️ Teknologi & Standar Kualitas

### Tech Stack
- **Backend**: PHP Native (tanpa framework) dengan **PDO (PHP Data Objects)**
- **Database**: MySQL / MariaDB
- **Web Server**: Apache / Nginx (lokal menggunakan XAMPP / Laragon)
- **Frontend**: HTML5, CSS3, JavaScript (Responsif Mobile & Desktop)
- **Integrasi Eksternal**:
  - WhatsApp Link (`https://wa.me/...`) untuk pengajuan retur dan layanan pelanggan
  - Midtrans Payment Gateway — Mode Sandbox *(opsional)*

### Standar Kualitas & Keamanan (Mengacu SRS)
- **Keamanan (OWASP Top 10)**: *Prepared Statements* PDO (anti SQL Injection), *output escaping* `htmlspecialchars` (anti XSS), proteksi CSRF token pada form, validasi ekstensi & ukuran file unggahan bukti transfer, serta *hashing* password menggunakan `bcrypt`.
- **Usability**: Tampilan responsif (Mobile & Desktop), navigasi utama mudah dipahami (< 5 menit), mengacu standar aksesibilitas dasar (WCAG 2.1 Level AA).
- **Performa**: Waktu tanggap (*response time*) HTTP ditargetkan ≤ 2 detik pada kondisi normal.

---

## 📂 Rencana Struktur Direktori

```text
mitra-talang/
├── assets/
│   ├── css/                  # Stylesheet (publik & admin)
│   ├── js/                   # Script interaksi UI & validasi
│   └── img/                  # Logo, banner, aset statis
├── config/
│   ├── database.php          # Koneksi PDO ke MySQL/MariaDB
│   └── config.php            # Konfigurasi dasar (base URL, kontak WA, Midtrans Sandbox)
├── includes/
│   ├── auth.php              # Helper otentikasi, session & RBAC
│   ├── csrf.php              # Helper proteksi CSRF
│   └── functions.php         # Fungsi utilitas umum (format rupiah, upload file)
├── pages/                    # Halaman sisi Pengunjung & Pelanggan
│   ├── catalog.php
│   ├── product_detail.php
│   ├── cart.php
│   ├── checkout.php
│   ├── payment.php
│   ├── orders.php
│   ├── login.php
│   ├── register.php
│   └── reset_password.php
├── admin/                    # Halaman sisi Admin
│   ├── dashboard.php
│   ├── categories/
│   ├── products/
│   ├── stock/
│   ├── orders/
│   ├── payments/
│   ├── finance/
│   └── reports/
├── uploads/
│   ├── products/             # Gambar produk
│   └── proofs/               # Gambar bukti transfer pelanggan
├── database/
│   └── mitra_talang.sql      # Skema tabel & data awal (seeder)
├── docs/                     # Dokumen SRS, ERD, Use Case, Mockup, Hasil UAT
├── index.php                 # Halaman utama (Landing Page)
└── README.md
```

---

## 🚀 Panduan Instalasi Lokal

1. **Clone repository** ke dalam direktori web server lokal (`htdocs` pada XAMPP atau `www` pada Laragon):
   ```bash
   git clone https://github.com/hbibazzysddq/mitra-talang.git
   cd mitra-talang
   ```
2. **Jalankan Apache & MySQL** melalui XAMPP / Laragon.
3. **Buat database** baru di phpMyAdmin (misal: `db_mitra_talang`) lalu impor berkas `database/mitra_talang.sql` *(tersedia setelah Sprint 1)*.
4. **Sesuaikan konfigurasi** koneksi database pada `config/database.php` (host, nama database, username, password).
5. **Akses aplikasi** melalui browser di:
   ```text
   http://localhost/mitra-talang
   ```

---

## ✅ Pengujian & Validasi

Mengacu pada Bab 4 dokumen SRS, verifikasi dan validasi sistem meliputi:
1. **Unit / Functional Testing**: Pengujian fungsi inti setiap modul (autentikasi, CRUD, perhitungan keranjang, validasi upload, mutasi stok, perhitungan laporan).
2. **Integration Testing**: Pengujian alur keterhubungan antar modul (pelanggan *checkout* → unggah bukti transfer → verifikasi admin → stok otomatis berkurang → tercatat di laporan keuangan).
3. **User Acceptance Testing (UAT)**: Pengujian langsung bersama pihak **Mitra Talang** untuk memastikan seluruh fitur memenuhi kebutuhan operasional sebelum rilis akhir.

---

## 📚 Referensi

- *Software Requirements Specification (SRS)* Website Inventaris dan Penjualan Mitra Talang v1.0 (ISO/IEC/IEEE 29148:2018) — Kelompok 2: SIDDIQ GROUP.
- Dokumen Prosedur Sistem Pengelolaan Mitra Talang (hasil wawancara & observasi).
- Use Case Diagram, Use Case Description & ERD SIDDIQ GROUP.
- Dokumentasi resmi PHP, MySQL/PDO, OWASP Top 10, dan Midtrans API (Sandbox).
