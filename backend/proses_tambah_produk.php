<?php
session_start();
include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama  = $_POST['nama_barang'];
    $harga = $_POST['harga'];
    $stok  = $_POST['stok'];

    // Folder upload yang BENAR
    $folder = "../frontend/uploads/";

    // Pastikan folder bisa ditulis
    if (!is_dir($folder)) {
        die("Folder upload tidak ditemukan: $folder");
    }

    // Nama file unik
    $namaFile = time() . "_" . basename($_FILES['gambar']['name']);
    $lokasi = $folder . $namaFile;

    // Upload gambar
    if (move_uploaded_file($_FILES['gambar']['tmp_name'], $lokasi)) {

        // Simpan ke DB
        $sql = "INSERT INTO data_barang (nama_barang, harga, stok, gambar)
                VALUES ('$nama', '$harga', '$stok', '$namaFile')";

        if (mysqli_query($koneksi, $sql)) {
            header("Location: ../frontend/admin/tambah-produk.php?status=berhasil");
        exit;

        } else {
            echo "Gagal menyimpan data ke database.";
        }

    } else {
        echo "Upload gambar gagal. Lokasi upload: $lokasi";
    }
}
?>
