-- ============================================================
-- Sistem Informasi Penjualan Beras dan Kopi Mitra Talang
-- Skema database: db_mitra_talang (MySQL / MariaDB)
-- 12 tabel relasional sesuai rancangan sistem
--
-- Cara import:
--   1. Buka phpMyAdmin / MySQL.
--   2. Import file ini.
--   3. Akun awal:
--        Admin     : admin@mitratalang.id / admin12345
--        Owner     : owner@mitratalang.id / owner12345
--        Pelanggan : pelanggan@mitratalang.id / pelanggan12345
--      (password sudah di-hash dengan password_hash PASSWORD_BCRYPT)
-- ============================================================

CREATE DATABASE IF NOT EXISTS db_mitra_talang
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE db_mitra_talang;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS keuangan;
DROP TABLE IF EXISTS kompensasi;
DROP TABLE IF EXISTS komplain;
DROP TABLE IF EXISTS pengiriman;
DROP TABLE IF EXISTS pembayaran;
DROP TABLE IF EXISTS detail_pesanan;
DROP TABLE IF EXISTS pesanan;
DROP TABLE IF EXISTS stok;
DROP TABLE IF EXISTS produk;
DROP TABLE IF EXISTS kategori;
DROP TABLE IF EXISTS info_toko;
DROP TABLE IF EXISTS users;

SET FOREIGN_KEY_CHECKS = 1;

-- ------------------------------------------------------------
-- 1. users
-- ------------------------------------------------------------
CREATE TABLE users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    no_hp VARCHAR(20) NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('Pelanggan', 'Admin', 'Owner') NOT NULL DEFAULT 'Pelanggan',
    tgl_daftar DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT uq_users_email UNIQUE (email)
) ENGINE = InnoDB;

-- ------------------------------------------------------------
-- 2. kategori
-- ------------------------------------------------------------
CREATE TABLE kategori (
    id_kategori INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(50) NOT NULL,
    CONSTRAINT uq_kategori_nama UNIQUE (nama_kategori)
) ENGINE = InnoDB;

-- ------------------------------------------------------------
-- 3. produk
-- ------------------------------------------------------------
CREATE TABLE produk (
    id_produk INT AUTO_INCREMENT PRIMARY KEY,
    id_kategori INT NOT NULL,
    nama_produk VARCHAR(100) NOT NULL,
    jenis VARCHAR(50) NULL,
    deskripsi TEXT NULL,
    harga INT NOT NULL,
    foto VARCHAR(255) NULL,
    unggulan BOOLEAN NOT NULL DEFAULT FALSE,
    aktif BOOLEAN NOT NULL DEFAULT TRUE,
    CONSTRAINT fk_produk_kategori FOREIGN KEY (id_kategori)
        REFERENCES kategori (id_kategori) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_produk_harga CHECK (harga >= 0)
) ENGINE = InnoDB;

-- ------------------------------------------------------------
-- 4. stok
-- ------------------------------------------------------------
CREATE TABLE stok (
    id_stok INT AUTO_INCREMENT PRIMARY KEY,
    id_produk INT NOT NULL,
    jumlah INT NOT NULL DEFAULT 0,
    tanggal_update DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT uq_stok_produk UNIQUE (id_produk),
    CONSTRAINT fk_stok_produk FOREIGN KEY (id_produk)
        REFERENCES produk (id_produk) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT chk_stok_jumlah CHECK (jumlah >= 0)
) ENGINE = InnoDB;

-- ------------------------------------------------------------
-- 5. pesanan
-- ------------------------------------------------------------
CREATE TABLE pesanan (
    id_pesanan INT AUTO_INCREMENT PRIMARY KEY,
    id_pelanggan INT NOT NULL,
    id_admin INT NULL,
    tanggal_pesanan DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    alamat_pengiriman TEXT NOT NULL,
    status_pesanan ENUM('Menunggu Pembayaran', 'Diproses', 'Dikirim', 'Selesai', 'Dibatalkan')
        NOT NULL DEFAULT 'Menunggu Pembayaran',
    tanggal_update DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_pesanan_pelanggan FOREIGN KEY (id_pelanggan)
        REFERENCES users (id_user) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_pesanan_admin FOREIGN KEY (id_admin)
        REFERENCES users (id_user) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE = InnoDB;

-- ------------------------------------------------------------
-- 6. detail_pesanan
-- ------------------------------------------------------------
CREATE TABLE detail_pesanan (
    id_detail INT AUTO_INCREMENT PRIMARY KEY,
    id_pesanan INT NOT NULL,
    id_produk INT NOT NULL,
    jumlah INT NOT NULL,
    harga_satuan INT NOT NULL,
    CONSTRAINT uq_detail_pesanan_produk UNIQUE (id_pesanan, id_produk),
    CONSTRAINT fk_detail_pesanan FOREIGN KEY (id_pesanan)
        REFERENCES pesanan (id_pesanan) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_detail_produk FOREIGN KEY (id_produk)
        REFERENCES produk (id_produk) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_detail_jumlah CHECK (jumlah > 0),
    CONSTRAINT chk_detail_harga CHECK (harga_satuan >= 0)
) ENGINE = InnoDB;

-- ------------------------------------------------------------
-- 7. pembayaran
-- ------------------------------------------------------------
CREATE TABLE pembayaran (
    id_pembayaran INT AUTO_INCREMENT PRIMARY KEY,
    id_pesanan INT NOT NULL,
    id_admin INT NULL,
    bukti_bayar VARCHAR(255) NOT NULL,
    tanggal_upload DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status_pembayaran ENUM('Menunggu Verifikasi', 'Valid', 'Ditolak')
        NOT NULL DEFAULT 'Menunggu Verifikasi',
    tanggal_verifikasi DATETIME NULL,
    CONSTRAINT fk_pembayaran_pesanan FOREIGN KEY (id_pesanan)
        REFERENCES pesanan (id_pesanan) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_pembayaran_admin FOREIGN KEY (id_admin)
        REFERENCES users (id_user) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE = InnoDB;

-- ------------------------------------------------------------
-- 8. pengiriman
-- ------------------------------------------------------------
CREATE TABLE pengiriman (
    id_pengiriman INT AUTO_INCREMENT PRIMARY KEY,
    id_pesanan INT NOT NULL,
    kurir ENUM('JNE', 'J&T') NOT NULL,
    no_resi VARCHAR(50) NOT NULL,
    tanggal_kirim DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    estimasi_hari INT NOT NULL,
    tanggal_diterima DATETIME NULL,
    CONSTRAINT uq_pengiriman_pesanan UNIQUE (id_pesanan),
    CONSTRAINT fk_pengiriman_pesanan FOREIGN KEY (id_pesanan)
        REFERENCES pesanan (id_pesanan) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT chk_pengiriman_estimasi CHECK (estimasi_hari BETWEEN 2 AND 7)
) ENGINE = InnoDB;

-- ------------------------------------------------------------
-- 9. komplain
-- ------------------------------------------------------------
CREATE TABLE komplain (
    id_komplain INT AUTO_INCREMENT PRIMARY KEY,
    id_pesanan INT NOT NULL,
    alasan TEXT NOT NULL,
    bukti VARCHAR(255) NULL,
    status_komplain ENUM('Diproses', 'Diterima', 'Ditolak') NOT NULL DEFAULT 'Diproses',
    penjelasan TEXT NULL,
    sudah_dibaca BOOLEAN NOT NULL DEFAULT FALSE,
    tanggal_komplain DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT uq_komplain_pesanan UNIQUE (id_pesanan),
    CONSTRAINT fk_komplain_pesanan FOREIGN KEY (id_pesanan)
        REFERENCES pesanan (id_pesanan) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE = InnoDB;

-- ------------------------------------------------------------
-- 10. kompensasi
-- ------------------------------------------------------------
CREATE TABLE kompensasi (
    id_kompensasi INT AUTO_INCREMENT PRIMARY KEY,
    id_komplain INT NOT NULL,
    solusi TEXT NOT NULL,
    nominal_refund INT NOT NULL DEFAULT 0,
    status_refund ENUM('Tidak Ada', 'Menunggu Owner', 'Disetujui') NOT NULL DEFAULT 'Tidak Ada',
    tanggal DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT uq_kompensasi_komplain UNIQUE (id_komplain),
    CONSTRAINT fk_kompensasi_komplain FOREIGN KEY (id_komplain)
        REFERENCES komplain (id_komplain) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT chk_kompensasi_refund CHECK (nominal_refund >= 0)
) ENGINE = InnoDB;

-- ------------------------------------------------------------
-- 11. keuangan
-- ------------------------------------------------------------
CREATE TABLE keuangan (
    id_keuangan INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    id_pembayaran INT NULL,
    id_kompensasi INT NULL,
    jenis_transaksi ENUM('Pemasukan', 'Pengeluaran') NOT NULL,
    keterangan VARCHAR(255) NULL,
    nominal INT NOT NULL,
    tanggal DATE NOT NULL,
    CONSTRAINT uq_keuangan_pembayaran UNIQUE (id_pembayaran),
    CONSTRAINT uq_keuangan_kompensasi UNIQUE (id_kompensasi),
    CONSTRAINT fk_keuangan_user FOREIGN KEY (id_user)
        REFERENCES users (id_user) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_keuangan_pembayaran FOREIGN KEY (id_pembayaran)
        REFERENCES pembayaran (id_pembayaran) ON UPDATE CASCADE ON DELETE SET NULL,
    CONSTRAINT fk_keuangan_kompensasi FOREIGN KEY (id_kompensasi)
        REFERENCES kompensasi (id_kompensasi) ON UPDATE CASCADE ON DELETE SET NULL,
    CONSTRAINT chk_keuangan_nominal CHECK (nominal > 0)
) ENGINE = InnoDB;

-- ------------------------------------------------------------
-- 12. info_toko
-- ------------------------------------------------------------
CREATE TABLE info_toko (
    id_info INT AUTO_INCREMENT PRIMARY KEY,
    nama_toko VARCHAR(100) NOT NULL,
    alamat TEXT NOT NULL,
    link_maps VARCHAR(255) NULL,
    deskripsi TEXT NULL,
    no_whatsapp VARCHAR(20) NOT NULL,
    nama_bank VARCHAR(50) NULL,
    no_rekening VARCHAR(30) NULL,
    atas_nama VARCHAR(100) NULL
) ENGINE = InnoDB;

-- ============================================================
-- DATA AWAL (SEEDER)
-- ============================================================

INSERT INTO users (id_user, nama_lengkap, email, no_hp, password, role) VALUES
(1, 'Admin Mitra Talang', 'admin@mitratalang.id', NULL,
 '$2y$10$qgWqKj2LTLg5P4bXEHgHKeFm/2hrDs67LvZeQinzRHgOMBm0t7R4K', 'Admin'),
(2, 'Owner Mitra Talang', 'owner@mitratalang.id', NULL,
 '$2y$10$AwsQnxecSWqATrur3209oOwSzS24rLlJAogpMmTF/3u6f/pP6xgxK', 'Owner'),
(3, 'Pelanggan Contoh', 'pelanggan@mitratalang.id', '081234567890',
 '$2y$10$P6ZlS81B.QRZpxJ3DJ.Uruo8vGF0eHW0c0TB4LWiaC9rFJxOBnMWu', 'Pelanggan');

INSERT INTO kategori (id_kategori, nama_kategori) VALUES
(1, 'Beras'),
(2, 'Bubuk Kopi');

INSERT INTO produk (id_produk, id_kategori, nama_produk, jenis, deskripsi, harga, foto, unggulan, aktif) VALUES
(1, 1, 'Beras Solok', '5 kg',
 'Beras Solok hasil gilingan Mitra Talang dalam kemasan 5 kg. Pulen, bersih, tanpa bahan pemutih, dan cocok untuk kebutuhan dapur sehari-hari.',
 75000, 'assets/img/produk-beras-ramos.png', TRUE, TRUE),
(2, 2, 'Bubuk Kopi', '250 gr',
 'Bubuk kopi sangrai siap seduh dalam kemasan 250 gram. Biji kopi disangrai dan digiling di Mitra Talang sehingga aromanya tetap kuat. Bisa diseduh sebagai kopi tubruk atau kopi saring.',
 45000, 'assets/img/produk-kopi-robusta.png', TRUE, TRUE),
(3, 1, 'Beras Sokan', '5 kg',
 'Beras Sokan digiling di Mitra Talang dan dikemas dalam ukuran 5 kg untuk kebutuhan rumah tangga.',
 88000, 'assets/img/kategori-beras.png', FALSE, TRUE),
(4, 1, 'Beras Kuriak', '25 kg',
 'Beras Kuriak dari penggilingan Mitra Talang tersedia dalam karung 25 kg untuk stok dapur, warung, atau katering.',
 335000, 'assets/img/produk-beras-ramos.png', FALSE, TRUE);

INSERT INTO stok (id_produk, jumlah) VALUES
(1, 42),
(2, 28),
(3, 19),
(4, 0);

INSERT INTO info_toko (id_info, nama_toko, alamat, link_maps, deskripsi, no_whatsapp, nama_bank, no_rekening, atas_nama) VALUES
(1, 'Mitra Talang',
 'Tim, Sigando, Kec. Padang Panjang Timur, Kota Padang Panjang, Sumatera Barat 27122',
 'https://www.google.com/maps/search/?api=1&query=Tim%2C%20Sigando%2C%20Kec.%20Padang%20Panjang%20Timur%2C%20Kota%20Padang%20Panjang%2C%20Sumatera%20Barat%2027122',
 'Mitra Talang adalah usaha jual beli beras, penggilingan padi (heler), dan bubuk kopi giling pilihan yang berlokasi di Sigando, Padang Panjang Timur. Kami menjaga kejujuran takaran, kebersihan hasil gilingan, dan kesegaran kopi sangrai.',
 '6282287239919', 'Bank Nagari', '1234567890', 'Mitra Talang');
