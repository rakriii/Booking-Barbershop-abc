<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    exit("Akses ditolak");
}

$id = $_GET['id_transaksi'];

$query = "
    SELECT 
        t.id_transaksi,
        t.total,
        t.metode_bayar,
        t.status_bayar,
        t.tanggal_bayar,
        t.bukti_bayar,

        p.nama_penerima,
        p.alamat_pengiriman,
        p.status_pengiriman,
        p.metode_pengiriman,
        p.tanggal_kirim,
        p.tanggal_sampai,
        p.no_hp,

        k.nama_kota
    FROM data_transaksi t
    LEFT JOIN data_pengiriman p ON p.id_transaksi = t.id_transaksi
    LEFT JOIN kota_pengiriman k ON k.id_kota = p.id_kota
    WHERE t.id_transaksi = '$id'
";

$data = mysqli_query($koneksi, $query);
$row = mysqli_fetch_assoc($data);

if (!$row) {
    exit("Data tidak ditemukan");
}
?>
