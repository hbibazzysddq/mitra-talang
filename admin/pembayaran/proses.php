<?php
// Proses validasi pembayaran oleh Admin (Valid = potong stok & catat pemasukan, Ditolak)
require_once __DIR__ . '/../../config/app.php';
cek_role('Admin');

$db = koneksi();
$proses = isset($_GET['proses']) ? $_GET['proses'] : (isset($_POST['aksi']) ? $_POST['aksi'] : '');

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    redirect_ke('admin/pembayaran/index.php');
}

$id_pembayaran = isset($_POST['id_pembayaran']) ? (int) $_POST['id_pembayaran'] : 0;
$id_admin = (int) $_SESSION['id_user'];

if ($id_pembayaran <= 0) {
    $_SESSION['pesan_error'] = 'Data pembayaran tidak valid.';
    redirect_ke('admin/pembayaran/index.php');
}

if ($proses == 'valid') {
    mysqli_begin_transaction($db);

    try {
        $qBayar = mysqli_query(
            $db,
            "SELECT pb.id_pembayaran, pb.id_pesanan, pb.status_pembayaran,
                    p.status_pesanan, u.nama_lengkap
             FROM pembayaran pb
             JOIN pesanan p ON p.id_pesanan = pb.id_pesanan
             JOIN users u ON u.id_user = p.id_pelanggan
             WHERE pb.id_pembayaran = $id_pembayaran
             LIMIT 1
             FOR UPDATE"
        );
        $pb = $qBayar ? mysqli_fetch_assoc($qBayar) : null;

        if (!$pb) {
            mysqli_rollback($db);
            $_SESSION['pesan_error'] = 'Data pembayaran tidak ditemukan.';
            redirect_ke('admin/pembayaran/index.php');
        }

        $id_pesanan = (int) $pb['id_pesanan'];
        $kode = kode_pesanan($id_pesanan);

        if ($pb['status_pembayaran'] != 'Menunggu Verifikasi') {
            mysqli_rollback($db);
            $_SESSION['pesan_error'] = 'Pembayaran pesanan ' . $kode . ' sudah pernah diverifikasi (' . $pb['status_pembayaran'] . ').';
            redirect_ke('admin/pembayaran/index.php?view=detail&id=' . $id_pembayaran);
        }

        if ($pb['status_pesanan'] != 'Menunggu Pembayaran') {
            mysqli_rollback($db);
            $_SESSION['pesan_error'] = 'Status pesanan ' . $kode . ' tidak lagi Menunggu Pembayaran (' . $pb['status_pesanan'] . ').';
            redirect_ke('admin/pembayaran/index.php?view=detail&id=' . $id_pembayaran);
        }

        $qCekValid = mysqli_query(
            $db,
            "SELECT id_pembayaran
             FROM pembayaran
             WHERE id_pesanan = $id_pesanan AND status_pembayaran = 'Valid'
             LIMIT 1
             FOR UPDATE"
        );
        if ($qCekValid && mysqli_num_rows($qCekValid) > 0) {
            mysqli_rollback($db);
            $_SESSION['pesan_error'] = 'Pesanan ' . $kode . ' sudah memiliki pembayaran Valid sebelumnya.';
            redirect_ke('admin/pembayaran/index.php?view=detail&id=' . $id_pembayaran);
        }

        $qDetail = mysqli_query(
            $db,
            "SELECT dp.id_produk, dp.jumlah, dp.harga_satuan, pr.nama_produk
             FROM detail_pesanan dp
             JOIN produk pr ON pr.id_produk = dp.id_produk
             WHERE dp.id_pesanan = $id_pesanan
             ORDER BY dp.id_produk ASC"
        );
        if (!$qDetail || mysqli_num_rows($qDetail) == 0) {
            mysqli_rollback($db);
            $_SESSION['pesan_error'] = 'Rincian produk pada pesanan ' . $kode . ' tidak ditemukan.';
            redirect_ke('admin/pembayaran/index.php?view=detail&id=' . $id_pembayaran);
        }

        $totalNominal = 0;
        while ($item = mysqli_fetch_assoc($qDetail)) {
            $id_produk = (int) $item['id_produk'];
            $qty = (int) $item['jumlah'];
            $harga = (int) $item['harga_satuan'];
            $totalNominal += $harga * $qty;

            $qStok = mysqli_query(
                $db,
                "SELECT jumlah FROM stok WHERE id_produk = $id_produk LIMIT 1 FOR UPDATE"
            );
            $stokRow = $qStok ? mysqli_fetch_assoc($qStok) : null;
            $stokTersedia = $stokRow ? (int) $stokRow['jumlah'] : 0;

            if (!$stokRow || $stokTersedia < $qty) {
                mysqli_rollback($db);
                $_SESSION['pesan_error'] = 'Stok tidak mencukupi untuk ' . $item['nama_produk']
                    . ' (dibutuhkan ' . $qty . ', tersedia ' . $stokTersedia . ').';
                redirect_ke('admin/pembayaran/index.php?view=detail&id=' . $id_pembayaran);
            }

            $updStok = mysqli_query(
                $db,
                "UPDATE stok
                 SET jumlah = jumlah - $qty
                 WHERE id_produk = $id_produk AND jumlah >= $qty"
            );
            if (!$updStok || mysqli_affected_rows($db) !== 1) {
                throw new Exception('Gagal memotong stok produk ' . $item['nama_produk'] . '.');
            }
        }

        $updBayar = mysqli_query(
            $db,
            "UPDATE pembayaran
             SET status_pembayaran = 'Valid',
                 id_admin = $id_admin,
                 tanggal_verifikasi = NOW()
             WHERE id_pembayaran = $id_pembayaran
               AND status_pembayaran = 'Menunggu Verifikasi'"
        );
        if (!$updBayar || mysqli_affected_rows($db) !== 1) {
            throw new Exception('Gagal memperbarui status pembayaran.');
        }

        $updPesanan = mysqli_query(
            $db,
            "UPDATE pesanan
             SET status_pesanan = 'Diproses',
                 id_admin = $id_admin
             WHERE id_pesanan = $id_pesanan
               AND status_pesanan = 'Menunggu Pembayaran'"
        );
        if (!$updPesanan || mysqli_affected_rows($db) !== 1) {
            throw new Exception('Gagal memperbarui status pesanan.');
        }

        if ($totalNominal > 0) {
            $ketRaw = 'Pembayaran Pesanan ' . $kode . ' (' . $pb['nama_lengkap'] . ')';
            $ketPotong = function_exists('mb_substr') ? mb_substr($ketRaw, 0, 255) : substr($ketRaw, 0, 255);
            $ket_esc = mysqli_real_escape_string($db, $ketPotong);

            $insKeuangan = mysqli_query(
                $db,
                "INSERT INTO keuangan (id_user, id_pembayaran, jenis_transaksi, keterangan, nominal, tanggal)
                 VALUES ($id_admin, $id_pembayaran, 'Pemasukan', '$ket_esc', $totalNominal, CURDATE())"
            );
            if (!$insKeuangan) {
                throw new Exception('Gagal mencatat pemasukan ke pembukuan keuangan.');
            }
        }

        mysqli_commit($db);
        $_SESSION['pesan_sukses'] = 'Pembayaran pesanan ' . $kode
            . ' ditetapkan Valid. Stok dipotong otomatis, status pesanan menjadi Diproses, dan pemasukan tercatat ke keuangan.';
        redirect_ke('admin/pembayaran/index.php?view=detail&id=' . $id_pembayaran);
    } catch (Exception $e) {
        mysqli_rollback($db);
        $_SESSION['pesan_error'] = 'Validasi pembayaran gagal diproses. Silakan coba lagi.';
        redirect_ke('admin/pembayaran/index.php?view=detail&id=' . $id_pembayaran);
    }
}

if ($proses == 'tolak') {
    mysqli_begin_transaction($db);

    try {
        $qBayar = mysqli_query(
            $db,
            "SELECT pb.id_pembayaran, pb.id_pesanan, pb.status_pembayaran, p.status_pesanan
             FROM pembayaran pb
             JOIN pesanan p ON p.id_pesanan = pb.id_pesanan
             WHERE pb.id_pembayaran = $id_pembayaran
             LIMIT 1
             FOR UPDATE"
        );
        $pb = $qBayar ? mysqli_fetch_assoc($qBayar) : null;

        if (!$pb) {
            mysqli_rollback($db);
            $_SESSION['pesan_error'] = 'Data pembayaran tidak ditemukan.';
            redirect_ke('admin/pembayaran/index.php');
        }

        $id_pesanan = (int) $pb['id_pesanan'];
        $kode = kode_pesanan($id_pesanan);

        if ($pb['status_pembayaran'] != 'Menunggu Verifikasi') {
            mysqli_rollback($db);
            $_SESSION['pesan_error'] = 'Pembayaran pesanan ' . $kode . ' sudah pernah diverifikasi (' . $pb['status_pembayaran'] . ').';
            redirect_ke('admin/pembayaran/index.php?view=detail&id=' . $id_pembayaran);
        }

        if ($pb['status_pesanan'] != 'Menunggu Pembayaran') {
            mysqli_rollback($db);
            $_SESSION['pesan_error'] = 'Status pesanan ' . $kode . ' tidak lagi Menunggu Pembayaran (' . $pb['status_pesanan'] . ').';
            redirect_ke('admin/pembayaran/index.php?view=detail&id=' . $id_pembayaran);
        }

        $updBayar = mysqli_query(
            $db,
            "UPDATE pembayaran
             SET status_pembayaran = 'Ditolak',
                 id_admin = $id_admin,
                 tanggal_verifikasi = NOW()
             WHERE id_pembayaran = $id_pembayaran
               AND status_pembayaran = 'Menunggu Verifikasi'"
        );
        if (!$updBayar || mysqli_affected_rows($db) !== 1) {
            throw new Exception('Gagal menolak pembayaran.');
        }

        mysqli_commit($db);
        $_SESSION['pesan_sukses'] = 'Pembayaran pesanan ' . $kode . ' ditetapkan Ditolak. Pelanggan diminta mengunggah ulang bukti transfer.';
        redirect_ke('admin/pembayaran/index.php?view=detail&id=' . $id_pembayaran);
    } catch (Exception $e) {
        mysqli_rollback($db);
        $_SESSION['pesan_error'] = 'Penolakan pembayaran gagal diproses. Silakan coba lagi.';
        redirect_ke('admin/pembayaran/index.php?view=detail&id=' . $id_pembayaran);
    }
}

redirect_ke('admin/pembayaran/index.php');
