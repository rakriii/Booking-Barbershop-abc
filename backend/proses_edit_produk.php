<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../frontend/user/home.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Ambil data dari form
    if (!isset($_POST['id_barang'])) {
        die("ERROR: ID produk tidak diterima dari form.");
    }

    $id_barang = mysqli_real_escape_string($koneksi, $_POST['id_barang']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_barang']);
    $harga = mysqli_real_escape_string($koneksi, $_POST['harga']);
    $stok = mysqli_real_escape_string($koneksi, $_POST['stok']);

    // Ambil data lama untuk cek gambar
    $cek = mysqli_query($koneksi, "SELECT gambar FROM data_barang WHERE id_barang='$id_barang'");
    $dataLama = mysqli_fetch_assoc($cek);
    $gambarLama = $dataLama['gambar'];

    $folderUpload = "../frontend/uploads/";

    // Cek jika ada upload gambar baru
    if (!empty($_FILES['gambar']['name'])) {

        $namaBaru = time() . "_" . basename($_FILES['gambar']['name']);
        $lokasiBaru = $folderUpload . $namaBaru;

        if (move_uploaded_file($_FILES['gambar']['tmp_name'], $lokasiBaru)) {

            // Hapus gambar lama
            if (!empty($gambarLama) && file_exists($folderUpload . $gambarLama)) {
                unlink($folderUpload . $gambarLama);
            }

            $update = "
                UPDATE data_barang 
                SET nama_barang='$nama', harga='$harga', stok='$stok', gambar='$namaBaru'
                WHERE id_barang='$id_barang'
            ";

        } else {
            die("Gagal mengupload gambar baru.");
        }

    } else {

        // Tanpa ganti gambar
        $update = "
            UPDATE data_barang 
            SET nama_barang='$nama', harga='$harga', stok='$stok'
            WHERE id_barang='$id_barang'
        ";
    }

    if (mysqli_query($koneksi, $update)) {
        header("Location: ../frontend/admin/produk.php?status=updated");
        exit;
    } else {
        die("Gagal mengupdate produk: " . mysqli_error($koneksi));
    }
}
?>
