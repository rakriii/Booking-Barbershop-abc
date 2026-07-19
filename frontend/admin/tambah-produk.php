<?php
session_start();
include "../../backend/koneksi.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../user/home.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Produk</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php include "sidebar.php"; ?>

<div class="main-content p-4">
    <h3>Tambah Produk Baru</h3>

    <form action="../../backend/proses_tambah_produk.php" method="POST" enctype="multipart/form-data" class="mt-3">

        <div class="mb-3">
            <label>Nama Produk</label>
            <input type="text" name="nama_barang" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="harga" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stok" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Upload Gambar</label>
            <input type="file" name="gambar" class="form-control" accept="image/*" required>
        </div>

        <button type="submit" class="btn btn-primary">Tambah Produk</button>
    </form>

</div>

</body>
</html>
