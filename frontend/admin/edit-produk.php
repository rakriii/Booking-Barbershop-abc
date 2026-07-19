<?php
// Debug error
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include "../../backend/koneksi.php";

// Cek ID
if (!isset($_GET['id_barang'])) {
    echo "ID produk tidak ditemukan.";
    exit;
}

$id = intval($_GET['id_barang']);

// Ambil data produk
$result = mysqli_query($koneksi, "SELECT * FROM data_barang WHERE id_barang = $id");
$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo "Produk tidak ditemukan.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<?php include "sidebar.php"; ?>

<div class="main-content p-4">

    <h3 class="mb-3">Edit Produk</h3>

    <form action="../../backend/proses_edit_produk.php" method="POST" enctype="multipart/form-data">

        <input type="hidden" name="id_barang" value="<?= $data['id_barang'] ?>">

        <div class="mb-3">
            <label>Nama Produk</label>
            <input type="text" name="nama_barang" class="form-control" value="<?= $data['nama_barang'] ?>" required>
        </div>

        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="harga" class="form-control" value="<?= $data['harga'] ?>" required>
        </div>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stok" class="form-control" value="<?= $data['stok'] ?>" required>
        </div>

        <div class="mb-3">
            <label>Gambar Saat Ini:</label><br>
            <img src="../uploads/<?= $data['gambar'] ?>" width="150" class="rounded mb-2">
        </div>

        <div class="mb-3">
            <label>Ganti Gambar (Opsional)</label>
            <input type="file" name="gambar" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="produk.php" class="btn btn-secondary">Kembali</a>
    </form>

</div>
</body>
</html>
