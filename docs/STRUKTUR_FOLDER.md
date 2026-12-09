# Struktur Folder Proyek Website Mitra Talang

Dokumen ini menjadi acuan struktur direktori untuk pengembangan **Sistem Informasi Penjualan Beras dan Kopi Mitra Talang Berbasis Website** oleh **Kelompok SIDDIIQ GROUP** — Program Studi D3 Manajemen Informatika, Jurusan Teknologi Informasi, Politeknik Negeri Padang (2026):

1. **Habib Azizy Siddiq** — `2501092004`
2. **Andhika Ramadhan** — `2501092001`
3. **Matsna Zakiyatur Rosyidah** — `2501091010`
4. **Ilfi Rahmi Afzal** — `2501092013`
5. **Naura Dzakirah** — `2501091016`

---

## 1. Ringkasan Arsitektur

- **Pola Aplikasi:** **PHP Native Prosedural per Peran** (`auth/`, `pelanggan/`, `admin/`, `owner/`) yang berpadu dengan halaman publik di root (`index.php`, `katalog.php`, `profil.php`).
- **Tampilan & Database:** **HTML5, CSS3, JavaScript, Bootstrap 5.3.9 (CDN)**, dan **MySQL/MariaDB** melalui **PDO (*Prepared Statements*)**.
- **Kompatibilitas Landing Page:** Seluruh file landing page yang sudah ter-merge (`index.php`, `katalog.php`, `profil.php`, `config/app.php`, `includes/`, `assets/`) tetap dipertahankan di posisinya agar seluruh tautan relatif (`assets/...`, `includes/...`, `config/...`) tidak rusak.
- **Pembagian Aktor Sistem:**
  - **Pengunjung (Publik):** Melihat beranda, katalog produk, detail produk, dan informasi toko tanpa login.
  - **Pelanggan (`pelanggan/`):** Registrasi, login, keranjang, checkout, upload bukti transfer bank, memantau status pesanan, nomor resi & estimasi tiba JNE/J&T, konfirmasi penerimaan, serta mengajukan komplain (pengajuan retur diarahkan ke WhatsApp).
  - **Admin (`admin/`):** Mengelola kategori, produk, dan stok; memvalidasi pembayaran; memperbarui status & mengemas pesanan; mencetak struk/invoice/riwayat belanja; memasukkan nomor resi & estimasi pengiriman manual JNE/J&T; menangani komplain & kompensasi; mencatat pemasukan/pengeluaran keuangan; serta mengelola informasi toko (`info_toko`).
  - **Owner (`owner/`):** Memantau aktivitas usaha dan admin, mengelola data produk/harga/stok, memeriksa transaksi, memproses refund, serta melihat dan mencetak laporan penjualan & pendapatan.

---

## 2. Pohon Struktur Direktori Lengkap (`mitra-talang/`)

Keterangan label pada pohon direktori:
- `[sudah ada]` — File/folder yang sudah tersedia saat ini di repository.
- `[baru]` — Folder baru yang telah dibuat beserta `.gitkeep` agar terlacak oleh Git.
- `[rencana]` — Contoh nama file yang direncanakan untuk diisi pada tahap implementasi berikutnya (belum dibuat).

```text
mitra-talang/
├── index.php                       # [sudah ada] Halaman beranda / landing page publik
├── katalog.php                     # [sudah ada] Halaman katalog, pencarian & filter produk
├── profil.php                      # [sudah ada] Halaman profil usaha, lokasi peta & kontak WA
├── detail_produk.php               # [rencana] Halaman detail produk terpisah (opsional selain modal)
├── README.md                       # [sudah ada] Ringkasan proyek
│
├── assets/                         # [sudah ada] Aset statis frontend (CSS, JS, gambar)
│   ├── css/
│   │   ├── global.css              # [sudah ada] Gaya global landing page
│   │   ├── home.css                # [sudah ada] Gaya halaman beranda
│   │   ├── katalog.css             # [sudah ada] Gaya halaman katalog
│   │   ├── profil.css              # [sudah ada] Gaya halaman profil usaha
│   │   ├── panel.css               # [rencana] Gaya dashboard & tabel panel pelanggan/admin/owner
│   │   └── cetak.css               # [rencana] Gaya mode print (invoice, struk, riwayat, laporan)
│   ├── js/
│   │   ├── global.js               # [sudah ada] Skrip global landing page
│   │   ├── home.js                 # [sudah ada] Skrip interaktif beranda
│   │   ├── katalog.js              # [sudah ada] Skrip filter & modal katalog
│   │   ├── profil.js               # [sudah ada] Skrip navigasi halaman profil
│   │   └── panel.js                # [rencana] Skrip kalkulasi real-time, preview upload, konfirmasi
│   └── img/
│       ├── banner-profil-mtl.png   # [sudah ada] Banner halaman profil
│       ├── hero-mitra-talang.png   # [sudah ada] Gambar hero beranda
│       ├── kategori-beras.png      # [sudah ada] Gambar kategori beras
│       ├── kategori-kopi.png       # [sudah ada] Gambar kategori kopi
│       ├── produk-beras-ramos.png  # [sudah ada] Gambar contoh produk beras
│       └── produk-kopi-robusta.png # [sudah ada] Gambar contoh produk kopi
│
├── config/                         # [sudah ada] Konfigurasi aplikasi & koneksi database
│   ├── app.php                     # [sudah ada] Konfigurasi toko, helper awal & BASE_URL
│   └── database.php                # [rencana] Koneksi PDO ke MySQL/MariaDB
│
├── database/                       # [baru] Skema SQL & seeder basis data
│   ├── .gitkeep
│   ├── mitra_talang.sql            # [rencana] DDL 13 tabel sesuai Physical Design (tanpa banner_promo)
│   └── seeder.sql                  # [rencana] Data awal akun admin/owner, kategori, produk, info toko
│
├── includes/                       # [sudah ada] Komponen UI bersama & helper PHP
│   ├── head.php                    # [sudah ada] Tag <head> & pemuatan Bootstrap 5.3.9 CDN
│   ├── navbar.php                  # [sudah ada] Navbar publik, modal keranjang & login
│   ├── footer.php                  # [sudah ada] Footer publik & skrip JS Bootstrap
│   ├── auth.php                    # [rencana] Session guard & RBAC (pelanggan, admin, owner)
│   ├── csrf.php                    # [rencana] Generate & validasi token CSRF pada form POST
│   ├── functions.php               # [rencana] Helper rupiah, sanitasi XSS, auto-selesai berdasar estimasi hari
│   ├── upload.php                  # [rencana] Helper upload & validasi JPG/PNG/PDF
│   ├── header_panel.php            # [rencana] Header HTML bersama halaman panel
│   ├── sidebar_admin.php           # [rencana] Navigasi sidebar panel Admin
│   ├── sidebar_owner.php           # [rencana] Navigasi sidebar panel Owner
│   └── footer_panel.php            # [rencana] Footer & penutup script halaman panel
│
├── auth/                           # [baru] Otentikasi multi-peran (Pelanggan, Admin, Owner)
│   ├── .gitkeep
│   ├── login.php                   # [rencana] Form & proses login dengan redirect sesuai role
│   ├── register.php                # [rencana] Form & proses registrasi pelanggan (hash bcrypt)
│   └── logout.php                  # [rencana] Penghapusan session & redirect ke login/beranda
│
├── pelanggan/                      # [baru] Modul khusus Pelanggan (wajib login role: pelanggan)
│   ├── keranjang/                  # [baru] Kelola keranjang belanja
│   │   ├── .gitkeep
│   │   ├── index.php               # [rencana] Daftar item keranjang & hitung subtotal otomatis
│   │   ├── tambah.php              # [rencana] Tambah produk ke keranjang & cek stok
│   │   ├── ubah.php                # [rencana] Ubah jumlah pembelian (validasi stok tersedia)
│   │   └── hapus.php               # [rencana] Hapus item dari keranjang
│   ├── checkout/                   # [baru] Proses pemesanan
│   │   ├── .gitkeep
│   │   ├── index.php               # [rencana] Form alamat pengiriman & ringkasan total harga
│   │   └── proses.php              # [rencana] Simpan pesanan (status: Menunggu Pembayaran)
│   ├── pembayaran/                 # [baru] Pembayaran transfer bank manual
│   │   ├── .gitkeep
│   │   ├── index.php               # [rencana] Info rekening tujuan transfer & status bayar
│   │   └── upload.php              # [rencana] Unggah bukti bayar (status: Menunggu Verifikasi)
│   ├── pesanan/                    # [baru] Riwayat belanja & info pengiriman
│   │   ├── .gitkeep
│   │   ├── index.php               # [rencana] Daftar riwayat pesanan milik pelanggan
│   │   ├── detail.php              # [rencana] Rincian item, kurir, no. resi JNE/J&T & estimasi tiba
│   │   └── konfirmasi.php          # [rencana] Konfirmasi pesanan diterima (status: Selesai)
│   ├── komplain/                   # [baru] Pengajuan komplain pesanan
│   │   ├── .gitkeep
│   │   ├── index.php               # [rencana] Riwayat komplain & informasi kompensasi/solusi
│   │   └── tambah.php              # [rencana] Form alasan komplain & upload bukti
│   └── profil/                     # [baru] Data diri pelanggan
│       ├── .gitkeep
│       ├── index.php               # [rencana] Ringkasan akun & alamat pengiriman pelanggan
│       └── edit.php                # [rencana] Ubah nama, email, no. HP/WA & alamat
│
├── admin/                          # [baru] Panel operasional Admin (wajib login role: admin)
│   ├── index.php                   # [rencana] Dashboard Admin (ringkasan stok, pesanan, pembayaran)
│   ├── kategori/                   # [baru] CRUD kategori produk
│   │   ├── .gitkeep
│   │   └── index.php               # [rencana] Daftar, tambah, edit & hapus kategori
│   ├── produk/                     # [baru] CRUD produk beras & kopi
│   │   ├── .gitkeep
│   │   ├── index.php               # [rencana] Daftar produk & filter kategori
│   │   ├── tambah.php              # [rencana] Tambah produk baru + upload foto + penanda unggulan
│   │   ├── edit.php                # [rencana] Ubah data & foto produk
│   │   └── hapus.php               # [rencana] Hapus produk dengan validasi relasi
│   ├── stok/                       # [baru] Pengelolaan persediaan produk
│   │   ├── .gitkeep
│   │   ├── index.php               # [rencana] Daftar stok, tanggal_update & peringatan stok habis
│   │   └── update.php              # [rencana] Pembaruan jumlah stok produk
│   ├── pembayaran/                 # [baru] Validasi bukti pembayaran pelanggan
│   │   ├── .gitkeep
│   │   ├── index.php               # [rencana] Daftar pembayaran masuk (Menunggu Verifikasi)
│   │   └── validasi.php            # [rencana] Preview bukti bayar, set Valid/Ditolak & potong stok
│   ├── pesanan/                    # [baru] Pemrosesan pesanan & cetak dokumen
│   │   ├── .gitkeep
│   │   ├── index.php               # [rencana] Daftar pesanan & filter status
│   │   ├── detail.php              # [rencana] Rincian pesanan, ubah status & pengemasan
│   │   ├── cetak_invoice.php       # [rencana] Cetak struk/invoice siap print
│   │   └── cetak_riwayat.php       # [rencana] Cetak riwayat belanja pelanggan
│   ├── pengiriman/                 # [baru] Input manual kurir, nomor resi & estimasi hari
│   │   ├── .gitkeep
│   │   ├── index.php               # [rencana] Daftar pesanan siap kirim / sudah dikirim
│   │   └── update.php              # [rencana] Pilih kurir JNE/J&T, input no. resi & estimasi hari manual
│   ├── komplain/                   # [baru] Tindak lanjut komplain & kompensasi
│   │   ├── .gitkeep
│   │   ├── index.php               # [rencana] Daftar komplain pelanggan
│   │   └── tindak_lanjut.php       # [rencana] Beri kompensasi, tolak, atau teruskan refund ke Owner
│   ├── keuangan/                   # [baru] Pencatatan pemasukan & pengeluaran operasional
│   │   ├── .gitkeep
│   │   ├── index.php               # [rencana] Rekap kas masuk (valid) & kas keluar
│   │   └── pengeluaran.php         # [rencana] Tambah/kelola catatan pengeluaran operasional
│   └── konten/                     # [baru] Kelola informasi toko
│       ├── .gitkeep
│       └── info_toko.php           # [rencana] Kelola profil, alamat, peta & nomor WA toko
│
├── owner/                          # [baru] Panel pemantauan Owner (wajib login role: owner)
│   ├── index.php                   # [rencana] Dashboard Owner (omzet, produk terlaris, stok, admin)
│   ├── produk/                     # [baru] Pantau & kelola produk, harga, foto & stok
│   │   ├── .gitkeep
│   │   ├── index.php               # [rencana] Daftar produk & status stok terkini
│   │   └── kelola.php              # [rencana] Tambah/ubah/hapus produk, harga & stok
│   ├── transaksi/                  # [baru] Pengecekan seluruh transaksi
│   │   ├── .gitkeep
│   │   ├── index.php               # [rencana] Daftar & filter riwayat transaksi penjualan
│   │   └── detail.php              # [rencana] Rincian pesanan, pembayaran, pengiriman & komplain
│   ├── refund/                     # [baru] Pemeriksaan & pemrosesan refund
│   │   ├── .gitkeep
│   │   ├── index.php               # [rencana] Daftar pengajuan refund dari komplain/transaksi
│   │   └── proses.php              # [rencana] Validasi nominal refund & catat ke keuangan
│   ├── laporan/                    # [baru] Laporan penjualan & pendapatan
│   │   ├── .gitkeep
│   │   ├── index.php               # [rencana] Filter periode (penjualan, stok, produk terjual, omzet)
│   │   └── cetak.php               # [rencana] Halaman cetak laporan transaksi siap print
│   └── pengguna/                   # [baru] Pemantauan akun & aktivitas admin
│       ├── .gitkeep
│       └── index.php               # [rencana] Daftar akun pengelola & log aktivitas admin
│
├── uploads/                        # [baru] Penyimpanan berkas unggahan pengguna & admin
│   ├── .htaccess                   # [rencana] Blokir eksekusi skrip PHP di folder uploads
│   ├── produk/                     # [baru] Foto produk beras & kopi
│   │   └── .gitkeep
│   ├── bukti_bayar/                # [baru] Bukti transfer bank pelanggan (JPG/PNG/PDF)
│   │   └── .gitkeep
│   └── bukti_komplain/             # [baru] Foto/lampiran bukti komplain pelanggan
│       └── .gitkeep
│
└── docs/                           # [sudah ada] Dokumentasi internal tim
    ├── PEMBAGIAN_TUGAS_LANDING_PAGE.md  # [sudah ada] Pembagian tugas & QA landing page
    └── STRUKTUR_FOLDER.md               # [sudah ada] Panduan struktur folder proyek (dokumen ini)
```

> **Catatan:** Folder `outputs/` yang ada di lokal bersifat dokumen kerja/artefak sementara dan tidak termasuk bagian dari struktur aplikasi web maupun repository produksi.

---

## 3. Rincian Folder, Rencana File & Pemetaan Fitur (Use Case & FR)

### A. Halaman Publik (Root) & Fondasi Bersama (`config/`, `database/`, `includes/`)

| Folder / File | Status | Rencana File & Fungsi Utama | Pemetaan Use Case & FR |
| :--- | :---: | :--- | :--- |
| **Root Publik** | Sudah ada | `index.php` (beranda, kategori, produk unggulan), `katalog.php` (daftar, pencarian, filter kategori, modal detail), `profil.php` (info toko, alamat, peta, tautan WA retur/konsultasi), serta rencana `detail_produk.php` (opsional jika detail produk dibuat halaman penuh). | `UC-03`, `FR-03`, `FR-04`, `FR-05` |
| `config/` | Sudah ada | `app.php` (pengaturan toko, konstanta path/URL, helper tampilan) dan rencana `database.php` (koneksi PDO ke MySQL/MariaDB dengan mode exception & prepared statements). | Fondasi Sistem (`NFR.2`, `NFR.3`) |
| `database/` | Baru | Rencana `mitra_talang.sql` (skema 13 tabel relasional sesuai Physical Design, tanpa `banner_promo`) dan `seeder.sql` (data awal akun `admin`/`owner`, kategori beras & kopi, data produk awal, serta `info_toko`). | Fondasi Data (Bab 3.2 & 4.1) |
| `includes/` | Sudah ada | `head.php`, `navbar.php`, `footer.php` (sudah ada). Rencana: `auth.php` (session & proteksi RBAC per role `pelanggan`/`admin`/`owner`), `csrf.php` (token CSRF), `functions.php` (format `rupiah()`, sanitasi `e()`, hitung auto-selesai berdasar `tanggal_kirim` + `estimasi_hari` manual dari Admin), `upload.php` (validasi ekstensi/MIME `JPG`/`PNG`/`PDF` & ukuran file), serta `header_panel.php`, `sidebar_admin.php`, `sidebar_owner.php`, `footer_panel.php`. | `UC-01`, `FR-02`, `FR-17`, `NFR.2` |

### B. Otentikasi (`auth/`)

| Folder | Rencana File & Fungsi | Pemetaan Use Case & FR |
| :--- | :--- | :--- |
| `auth/` | `login.php` — Autentikasi username/email dan password untuk Pelanggan, Admin, dan Owner lalu redirect otomatis sesuai role (`pelanggan` → beranda/katalog, `admin` → `admin/index.php`, `owner` → `owner/index.php`).<br>`register.php` — Registrasi akun pelanggan (nama lengkap, email unik, no. HP/WA, password minimal 8 karakter & konfirmasi password, simpan hash `bcrypt`).<br>`logout.php` — Hapus session aktif dengan aman. | `UC-01`, `UC-02`, `FR-01`, `FR-02`, `NFR.2` |

### C. Modul Pelanggan (`pelanggan/`) — Wajib Login Role `pelanggan`

| Subfolder | Rencana File & Fungsi Utama | Pemetaan Use Case & FR |
| :--- | :--- | :--- |
| `pelanggan/keranjang/` | `index.php`, `tambah.php`, `ubah.php`, `hapus.php` — Memilih produk, mengatur jumlah beli, memvalidasi stok tersedia, dan menghitung subtotal & total harga real-time dalam format Rupiah. | `FR-08`, `FR-09` |
| `pelanggan/checkout/` | `index.php`, `proses.php` — Validasi ulang ketersediaan stok (tolak jika jumlah melebihi stok), pengisian alamat tujuan pengiriman, pembuatan record pesanan dengan status awal `Menunggu Pembayaran`. | `UC-04`, `FR-08`, `FR-09` |
| `pelanggan/pembayaran/` | `index.php`, `upload.php` — Menampilkan nomor rekening tujuan transfer bank, formulir unggah bukti pembayaran (JPG/PNG/PDF) dengan status awal `Menunggu Verifikasi`, dan alur unggah ulang jika pembayaran berstatus `Ditolak`. | `UC-04`, `FR-10`, `FR-11` |
| `pelanggan/pesanan/` | `index.php`, `detail.php`, `konfirmasi.php` — Menampilkan daftar riwayat belanja milik pelanggan yang sedang login, status pesanan, status pembayaran, nama kurir (`JNE`/`J&T`), nomor resi, tanggal kirim, perkiraan estimasi tiba dari Admin, serta tombol konfirmasi pesanan diterima (atau status `Selesai` otomatis setelah melewati perkiraan estimasi hari yang diinput Admin). | `UC-05`, `UC-06`, `FR-16`, `FR-17` |
| `pelanggan/komplain/` | `index.php`, `tambah.php` — Pengajuan komplain pesanan (alasan wajib diisi + unggah bukti) yang mengirim notifikasi ke Admin, serta tampilan tindak lanjut kompensasi. Pengajuan **retur** tetap diarahkan ke WhatsApp Mitra Talang di luar website. | `UC-06`, `FR-05`, `FR-18`, `FR-19` |
| `pelanggan/profil/` | `index.php`, `edit.php` — Pengelolaan data nama, email, nomor HP/WhatsApp, dan alamat pengiriman pelanggan. | `UC-02`, `UC-04` |

### D. Panel Admin (`admin/`) — Wajib Login Role `admin`

| Subfolder / File | Rencana File & Fungsi Utama | Pemetaan Use Case & FR |
| :--- | :--- | :--- |
| `admin/` (root panel) | `index.php` — Dashboard ringkasan pesanan baru, pembayaran menunggu verifikasi, notifikasi komplain, dan produk stok habis/menipis. | Ringkasan Operasional Admin |
| `admin/kategori/` | `index.php` — Operasi CRUD kategori produk (mis. Beras, Bubuk Kopi). | `FR-06` |
| `admin/produk/` | `index.php`, `tambah.php`, `edit.php`, `hapus.php` — Operasi CRUD data produk (kategori, nama, jenis, deskripsi, harga tidak boleh negatif/kosong, unggah foto ke `uploads/produk/`, dan penanda produk unggulan). | `UC-07`, `FR-06` |
| `admin/stok/` | `index.php`, `update.php` — Pembaruan jumlah stok (tidak boleh negatif), pencatatan `tanggal_update`, dan peringatan stok habis apabila jumlah bernilai `0`. | `UC-07`, `FR-07` |
| `admin/pembayaran/` | `index.php`, `validasi.php` — Daftar pembayaran berstatus `Menunggu Verifikasi`, preview bukti transfer, penetapan status `Valid` atau `Ditolak`, pengurangan stok otomatis saat `Valid`, perubahan status pesanan menjadi `Diproses`, serta pencatatan pemasukan ke keuangan. | `UC-08`, `FR-11`, `FR-12`, `FR-21` |
| `admin/pesanan/` | `index.php`, `detail.php`, `cetak_invoice.php`, `cetak_riwayat.php` — Pengelolaan daftar pesanan, pembaruan status (`Menunggu Pembayaran`, `Diproses`, `Dikirim`, `Selesai`, `Dibatalkan`), penyiapan/pengemasan barang, cetak struk/invoice, serta cetak riwayat belanja pelanggan. | `UC-09`, `FR-13`, `FR-14` |
| `admin/pengiriman/` | `index.php`, `update.php` — Pemilihan jasa pengiriman (`JNE` atau `J&T`), input manual nomor resi dan perkiraan estimasi waktu pengiriman (dalam hari) tanpa integrasi API kurir, pencatatan `tanggal_kirim`, serta pembaruan status pesanan menjadi `Dikirim`. | `UC-09`, `UC-13`, `FR-15` |
| `admin/komplain/` | `index.php`, `tindak_lanjut.php` — Memeriksa daftar komplain dan bukti pelanggan, menetapkan kompensasi/solusi, menolak komplain dengan penjelasan, atau meneruskan pengajuan refund ke Owner. | `UC-10`, `FR-19` |
| `admin/keuangan/` | `index.php`, `pengeluaran.php` — Menampilkan pemasukan otomatis dari transaksi valid serta pencatatan pengeluaran operasional (jenis, keterangan, nominal, tanggal). | `UC-11`, `FR-21` |
| `admin/konten/` | `info_toko.php` — Mengelola data `info_toko` (nama toko, alamat, peta lokasi, nomor WhatsApp, pesan awal, tentang kami) agar informasi toko pada landing page dinamis dari database. | `FR-05` |

### E. Panel Owner (`owner/`) — Wajib Login Role `owner`

| Subfolder / File | Rencana File & Fungsi Utama | Pemetaan Use Case & FR |
| :--- | :--- | :--- |
| `owner/` (root panel) | `index.php` — Dashboard Owner: ringkasan total penjualan, statistik produk paling banyak terjual, kondisi stok, pendapatan, dan ringkasan aktivitas admin. | `FR-22`, `FR-24` |
| `owner/produk/` | `index.php`, `kelola.php` — Pemantauan dan pengelolaan data produk, harga, foto, dan stok sesuai hak akses Owner pada Batasan Masalah. | `FR-06`, `FR-07`, `FR-22` |
| `owner/transaksi/` | `index.php`, `detail.php` — Pemeriksaan seluruh transaksi penjualan, status pembayaran, dan riwayat pengiriman. | `UC-12`, `FR-22` |
| `owner/refund/` | `index.php`, `proses.php` — Pemeriksaan transaksi yang diajukan pengembalian dana, pemrosesan refund sesuai kebijakan mitra, dan pencatatan nominal refund ke tabel `keuangan`. | `UC-12`, `FR-20` |
| `owner/laporan/` | `index.php`, `cetak.php` — Pembuatan laporan berdasarkan periode waktu (total penjualan, riwayat transaksi, produk terjual, jumlah stok, pendapatan) beserta fitur cetak laporan. | `UC-12`, `FR-23`, `FR-24` |
| `owner/pengguna/` | `index.php` — Pemantauan akun pengelola dan aktivitas admin pada sistem. | `FR-22` |

### F. Penyimpanan Berkas (`uploads/`), Aset (`assets/`), dan Dokumentasi (`docs/`)

| Folder | Subfolder / Isi | Fungsi |
| :--- | :--- | :--- |
| `uploads/` | `produk/`<br>`bukti_bayar/`<br>`bukti_komplain/` | Menyimpan file foto produk, berkas bukti transfer bank (JPG/PNG/PDF), dan bukti lampiran komplain pelanggan. |
| `assets/` | `css/`, `js/`, `img/` | Aset tampilan statis frontend (`global.*`, `home.*`, `katalog.*`, `profil.*`) serta rencana file `panel.css`, `cetak.css`, dan `panel.js`. |
| `docs/` | `PEMBAGIAN_TUGAS_LANDING_PAGE.md`, `STRUKTUR_FOLDER.md` | Dokumentasi pembagian tugas landing page dan panduan arsitektur folder proyek. |

---

## 4. Pemetaan 13 Tabel Basis Data ke Folder

Pemetaan di bawah mengacu pada 13 tabel relasional dari **Logical Design** (Bab 3.2.2) dan **Physical Design** (Bab 3.2.3) *(tabel `banner_promo` / fitur promo & diskon ditiadakan)*:

| No. | Nama Tabel | Folder Pengelola Utama | Folder Pembaca / Terkait |
| :---: | :--- | :--- | :--- |
| 1 | `kategori` | `admin/kategori/` | Root (`katalog.php`), `admin/produk/` |
| 2 | `produk` | `admin/produk/`, `owner/produk/` | Root (`index.php`, `katalog.php`), `pelanggan/keranjang/` |
| 3 | `stok` | `admin/stok/`, `owner/produk/` | `pelanggan/checkout/`, `admin/pembayaran/` *(potong otomatis)*, `owner/laporan/` |
| 4 | `pelanggan` | `auth/`, `pelanggan/profil/` | `pelanggan/checkout/`, `admin/pesanan/` |
| 5 | `pengguna` | `auth/`, `owner/pengguna/` | `admin/pembayaran/`, `admin/komplain/`, `admin/keuangan/`, `owner/refund/` |
| 6 | `pesanan` | `pelanggan/checkout/`, `admin/pesanan/` | `pelanggan/pesanan/`, `owner/transaksi/`, `owner/laporan/` |
| 7 | `detail_pesanan` | `pelanggan/checkout/` | `pelanggan/pesanan/`, `admin/pesanan/`, `owner/laporan/` |
| 8 | `pembayaran` | `pelanggan/pembayaran/`, `admin/pembayaran/` | `admin/keuangan/`, `owner/transaksi/` |
| 9 | `pengiriman` | `admin/pengiriman/` | `pelanggan/pesanan/`, `admin/pesanan/` |
| 10 | `komplain` | `pelanggan/komplain/`, `admin/komplain/` | `owner/transaksi/`, `owner/refund/` |
| 11 | `kompensasi` | `admin/komplain/`, `owner/refund/` | `pelanggan/komplain/`, `admin/keuangan/` |
| 12 | `keuangan` | `admin/keuangan/`, `owner/refund/` | `admin/pembayaran/`, `owner/laporan/` |
| 13 | `info_toko` | `admin/konten/` | Root (`index.php`, `profil.php`), `includes/footer.php` |

> **Catatan Harmonisasi Skema Saat Implementasi `database/mitra_talang.sql`:**
> Pada **Physical Design** (Bab 3.2.3), tabel `pelanggan` baru memuat `id_pelanggan`, `nama`, `no_hp`, dan `alamat`, sedangkan kebutuhan fungsional `FR-01` & `UC-02` mensyaratkan login pelanggan memakai `email` (unik) dan `password` (hash `bcrypt`), dan Kamus Data (Bab 4.1.2) turut mencantumkan kolom `email`. Pastikan saat menulis `database/mitra_talang.sql`, kolom `email` (`UNIQUE`) dan `password` ditambahkan pada tabel `pelanggan` (atau hubungkan ke tabel akun terpadu) agar alur registrasi & login pelanggan berjalan penuh.

---

## 5. Konvensi Teknis & Catatan Implementasi Tim

1. **Pemanggilan File & Path Aset yang Aman dari Subfolder (`__DIR__` dan `BASE_URL`):**
   - Seluruh halaman di dalam `auth/`, `pelanggan/*`, `admin/*`, dan `owner/*` berada 1–2 tingkat lebih dalam dari root. Gunakan `__DIR__` untuk `require_once`, misalnya:
     ```php
     require_once __DIR__ . '/../../config/app.php';
     require_once __DIR__ . '/../../config/database.php';
     require_once __DIR__ . '/../../includes/auth.php';
     ```
   - Definisikan konstanta `BASE_URL` (misal `/mitra-talang/`) di `config/app.php` dan gunakan pada tag `<link>`, `<script>`, `<img src>`, dan navigasi panel agar aset `assets/css/...`, `assets/js/...`, serta berkas `uploads/...` tetap termuat dari kedalaman folder mana pun tanpa merusak halaman root yang sudah ada.
2. **Keamanan Unggahan Berkas (`uploads/`):**
   - Validasi ekstensi dan tipe MIME asli file (hanya izinkan `JPG`/`PNG`/`PDF` untuk bukti transfer & komplain, serta `JPG`/`PNG`/`WEBP` untuk foto produk), batasi ukuran maksimal berkas, dan ganti nama file dengan nama acak unik sebelum disimpan.
   - Saat mulai mengimplementasikan fitur upload, tambahkan file `.htaccess` di dalam `uploads/` untuk menonaktifkan eksekusi skrip PHP (`php_flag engine off` atau pembatasan handler) sehingga unggahan tidak dapat dieksekusi langsung oleh server.
3. **Sinkronisasi Data & Lokasi Usaha pada `config/app.php`:**
   - File `config/app.php` saat ini masih memakai data alamat placeholder (`Jl. Raya Talang No. 45, Kec. Talang, Kab. Tegal, Jawa Tengah`) dan URL Google Maps Tegal.
   - Sesuai **Laporan Akhir Bab 1.1**, lokasi resmi Mitra Talang adalah **Kawasan Sigando, Kecamatan Padang Panjang Timur, Kota Padang Panjang, Sumatera Barat**. Lakukan pembaruan data tersebut di `config/app.php` dan sinkronkan dengan tabel `info_toko` saat mulai integrasi database.
4. **Saran Pembagian Branch Git per Modul Folder:**
   - Agar 5 anggota **SIDDIIQ GROUP** dapat bekerja paralel tanpa konflik merge, gunakan penamaan branch terpisah sesuai kepemilikan folder:
     - `feature/db-config-auth` — `database/`, `config/database.php`, `includes/auth.php`, `includes/csrf.php`, `auth/`
     - `feature/pelanggan-checkout` — `pelanggan/keranjang/`, `pelanggan/checkout/`, `pelanggan/pembayaran/`, `uploads/bukti_bayar/`
     - `feature/pelanggan-pesanan-komplain` — `pelanggan/pesanan/`, `pelanggan/komplain/`, `pelanggan/profil/`, `uploads/bukti_komplain/`
     - `feature/admin-operasional` — `admin/` (`kategori/`, `produk/`, `stok/`, `pembayaran/`, `pesanan/`, `pengiriman/`, `komplain/`, `keuangan/`, `konten/`), `uploads/produk/`
     - `feature/owner-laporan` — `owner/` (`produk/`, `transaksi/`, `refund/`, `laporan/`, `pengguna/`), `assets/css/cetak.css`
