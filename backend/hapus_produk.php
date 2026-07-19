<?php
session_start();
include "koneksi.php";

// Pastikan admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../frontend/user/home.php");
    exit;
}

// Pastikan ID dikirim
if (!isset($_GET['id_barang'])) {
    echo "ID produk tidak ditemukan.";
    exit;
}

$id_barang = intval($_GET['id_barang']);

// Ambil data untuk hapus gambar
$cek = mysqli_query($koneksi, "SELECT gambar FROM data_barang WHERE id_barang = $id_barang");
$data = mysqli_fetch_assoc($cek);

if (!$data) {
    echo "Produk tidak ditemukan.";
    exit;
}

$gambarLama = $data['gambar'];
$folderUpload = "../frontend/uploads/";

// Hapus gambar lama jika file ada
if (!empty($gambarLama) && file_exists($folderUpload . $gambarLama)) {
    unlink($folderUpload . $gambarLama);
}

// Hapus data produk
$delete = mysqli_query($koneksi, "DELETE FROM data_barang WHERE id_barang = $id_barang");

if ($delete) {
    header("Location: ../frontend/admin/produk.php?status=deleted");
    exit;
} else {
    echo "Gagal menghapus produk.";
}
?>
