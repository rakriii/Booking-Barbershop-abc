<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['id_pengguna'])) {
    exit("Akses ditolak");
}

$id_pengguna = (int) $_SESSION['id_pengguna'];

// Ambil & sanitasi input
$nama_penerima = mysqli_real_escape_string($koneksi, trim($_POST['nama_penerima'] ?? ''));
$no_hp         = mysqli_real_escape_string($koneksi, trim($_POST['no_hp'] ?? ''));
$alamat        = mysqli_real_escape_string($koneksi, trim($_POST['alamat'] ?? ''));
$kode_pos      = mysqli_real_escape_string($koneksi, trim($_POST['kode_pos'] ?? ''));
$id_kota       = (int) ($_POST['kota'] ?? 0);
$metode_kirim  = mysqli_real_escape_string($koneksi, trim($_POST['metode_kirim'] ?? ''));

// Validasi input
if (
    $nama_penerima === '' ||
    $no_hp === '' ||
    $alamat === '' ||
    $kode_pos === '' ||
    $id_kota === 0 ||
    $metode_kirim === ''
) {
    exit("Data pengiriman belum lengkap");
}

// Ambil transaksi user yang BELUM punya pengiriman
$qTrx = mysqli_query($koneksi, "
    SELECT t.id_transaksi
    FROM data_transaksi t
    LEFT JOIN data_pengiriman p ON p.id_transaksi = t.id_transaksi
    WHERE t.id_pengguna = $id_pengguna
      AND p.id_pengiriman IS NULL
");

if (!$qTrx || mysqli_num_rows($qTrx) === 0) {
    exit("Tidak ada transaksi yang perlu dikirim");
}

mysqli_begin_transaction($koneksi);

try {
    while ($trx = mysqli_fetch_assoc($qTrx)) {
        $id_transaksi = (int) $trx['id_transaksi'];

        $insert = mysqli_query($koneksi, "
            INSERT INTO data_pengiriman
            (id_transaksi, nama_penerima, no_hp, alamat_pengiriman, kode_pos, id_kota, metode_pengiriman, status_pengiriman, tanggal_kirim)
            VALUES
            (
                $id_transaksi,
                '$nama_penerima',
                '$no_hp',
                '$alamat',
                '$kode_pos',
                $id_kota,
                '$metode_kirim',
                'pending',
                NOW()
            )
        ");

        if (!$insert) {
            throw new Exception(mysqli_error($koneksi));
        }
    }

    mysqli_commit($koneksi);
    header("Location: ../frontend/user/home.php");
    exit;

} catch (Exception $e) {
    mysqli_rollback($koneksi);
    exit("Gagal menyimpan pengiriman: " . $e->getMessage());
}
