<?php
session_start();
include "koneksi.php"; // sesuaikan path koneksi.php

// Pastikan ada id_barang dari URL
if (!isset($_GET['id_barang'])) {
    header("Location: ../frontend/user/pemesanan.php");
    exit;
}

$id_barang = intval($_GET['id_barang']);

// Ambil data barang dari database
$query = "SELECT * FROM data_barang WHERE id_barang = $id_barang LIMIT 1";
$result = mysqli_query($koneksi, $query);
$barang = mysqli_fetch_assoc($result);

if (!$barang) {
    echo "<script>alert('Barang tidak ditemukan'); window.location='../frontend/user/pemesanan.php';</script>";
    exit;
}

// Jika keranjang belum ada, buat array kosong
if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

// Cek apakah barang sudah ada di keranjang
if (isset($_SESSION['keranjang'][$id_barang])) {
    $_SESSION['keranjang'][$id_barang]['jumlah'] += 1;
} else {
    $_SESSION['keranjang'][$id_barang] = [
        'id_barang'   => $barang['id_barang'],
        'nama_barang' => $barang['nama_barang'],
        'harga'       => $barang['harga'],
        'gambar'      => $barang['gambar'],
        'jumlah'      => 1
    ];
}

// Redirect kembali ke halaman pemesan
header("Location: ../frontend/user/pemesanan.php");
exit;
?>
