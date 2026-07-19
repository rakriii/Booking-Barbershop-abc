<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


session_start();
include "../../backend/koneksi.php";

// Cek role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../user/home.php");
    exit;
}

// Ambil semua produk
$produk = mysqli_query($koneksi, "SELECT * FROM data_barang ORDER BY id_barang DESC");

// Hitung total produk
$totalProduk = mysqli_num_rows($produk);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Daftar Produk</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<?php include "sidebar.php"; ?>

<div class="main-content p-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Produk Tersedia</h3>

        <!-- Tombol tambah produk -->
        <a href="tambah-produk.php" class="btn btn-primary">Tambah Produk</a>
    </div>

    <!-- Box jumlah produk -->
    <div class="alert alert-info">
        Total Produk Saat Ini: <strong><?php echo $totalProduk; ?></strong>
    </div>

    <!-- Jika ada status -->
    <?php if (isset($_GET['status'])): ?>
        <div class="alert alert-success">
            <?php 
                if ($_GET['status'] === 'berhasil') echo "Produk berhasil ditambahkan!";
                if ($_GET['status'] === 'updated') echo "Produk berhasil diperbarui!";
                if ($_GET['status'] === 'deleted') echo "Produk berhasil dihapus!";
            ?>
        </div>
    <?php endif; ?>

    <!-- Tabel produk -->
    <div class="card shadow-sm">
        <div class="card-body">
            
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr class="text-center">
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th width="180px">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php 
                    $no = 1;
                    if ($totalProduk > 0):
                        foreach ($produk as $row):
                    ?>
                    <tr class="text-center">

                        <td><?php echo $no++; ?></td>

                        <td>
                            <img src="../uploads/<?php echo $row['gambar']; ?>" 
                                 style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px;">
                        </td>

                        <td><?php echo $row['nama_barang']; ?></td>
                        <td>Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
                        <td><?php echo $row['stok']; ?></td>

                        <td>

                            <!-- Edit -->
                            <a href="edit-produk.php?id_barang=<?php echo $row['id_barang']; ?>" 
                            class="btn btn-warning btn-sm">Edit</a>

                            <!-- Hapus -->
                            <a href="../../backend/hapus_produk.php?id_barang=<?php echo $row['id_barang']; ?>"
                            onclick="return confirm('Yakin ingin menghapus produk ini?');"
                            class="btn btn-danger btn-sm">
                            Hapus
                            </a>

                        </td>
                    </tr>

                    <?php 
                        endforeach;
                    else:
                    ?>

                    <tr>
                        <td colspan="6" class="text-center text-muted">
                            Belum ada produk.
                        </td>
                    </tr>

                    <?php endif; ?>
                </tbody>
            </table>

        </div>
    </div>

</div>

</body>
</html>
