<?php
// frontend/user/pemesanan.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include "../../backend/koneksi.php";

// --- Ambil semua produk dari database ---
$query = "SELECT * FROM data_barang";
$result = mysqli_query($koneksi, $query);

// --- Inisialisasi keranjang ---
if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

// --- Handle aksi keranjang ---
if (isset($_GET['aksi'])) {
    $aksi = $_GET['aksi'];

    // Tambah ke keranjang
    if ($aksi == "tambah" && isset($_GET['id_barang'])) {
        $id_barang = intval($_GET['id_barang']);
        $q = mysqli_query($koneksi, "SELECT * FROM data_barang WHERE id_barang=$id_barang LIMIT 1");
        $barang = mysqli_fetch_assoc($q);

        if ($barang) {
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
        }
        header("Location: pemesanan.php");
        exit;
    }

    // Hapus barang
    if ($aksi == "hapus" && isset($_GET['id_barang'])) {
        $id_barang = intval($_GET['id_barang']);
        unset($_SESSION['keranjang'][$id_barang]);
        header("Location: pemesanan.php");
        exit;
    }

    // Update jumlah
    if ($aksi == "update" && isset($_POST['jumlah'])) {
        foreach ($_POST['jumlah'] as $id_barang => $jumlah) {
            $id_barang = intval($id_barang);
            $jumlah = intval($jumlah);
            if ($jumlah > 0 && isset($_SESSION['keranjang'][$id_barang])) {
                $_SESSION['keranjang'][$id_barang]['jumlah'] = $jumlah;
            }
        }
        header("Location: pemesanan.php");
        exit;
    }

    // Checkout
    if ($aksi == "checkout") {
        // Pastikan masih ada item di keranjang
        if (!isset($_SESSION['keranjang']) || empty($_SESSION['keranjang'])) {
            echo "<script>alert('Keranjang masih kosong!'); window.location='pemesanan.php';</script>";
            exit;
        }

        // Pastikan user login
        if (!isset($_SESSION['id_pengguna'])) {
            echo "<script>alert('Anda harus login terlebih dahulu!'); window.location='home.php';</script>";
            exit;
        }

        $id_pengguna = $_SESSION['id_pengguna'];
        $grandTotal = 0;
        $transaction_ids = [];

        // Simpan tiap item ke data_transaksi
        foreach ($_SESSION['keranjang'] as $item) {
            $id_barang = intval($item['id_barang']);
            $jumlah    = intval($item['jumlah']);
            $total     = floatval($item['harga']) * $jumlah;
            $grandTotal += $total;

            $sql = "INSERT INTO data_transaksi 
                (id_pengguna, id_booking, id_barang, total, metode_bayar, status_bayar, tanggal_bayar) 
                VALUES 
                ('$id_pengguna', NULL, '$id_barang', '$total', 'Cash', 'pending', NULL)";

            if (mysqli_query($koneksi, $sql)) {
                $transaction_ids[] = mysqli_insert_id($koneksi);
            } else {
                // jika ada error insert, abort dan beri tahu user
                error_log("Gagal insert transaksi: " . mysqli_error($koneksi));
                echo "<script>alert('Terjadi kesalahan saat menyimpan transaksi. Coba lagi.'); window.location='pemesanan.php';</script>";
                exit;
            }

            }

        // Simpan ringkasan checkout ke session agar pembayaran.php bisa menampilkannya
        $_SESSION['checkout_data'] = $_SESSION['keranjang'];
        $_SESSION['checkout_meta'] = [
            'grand_total' => $grandTotal,
            'transaction_ids' => $transaction_ids,
            'created_at' => date('Y-m-d H:i:s')
        ];

        // Kosongkan keranjang belanja
        unset($_SESSION['keranjang']);

        // Redirect ke halaman pembayaran untuk produk
        header("Location: pembayaran.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Barbershop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body class="bg-light d-flex flex-column min-vh-100">

    <!-- Navbar -->
    <?php include "../navbar.php"; ?>

    <!-- Konten utama -->
    <main class="flex-grow-1">
        <div class="container my-5">
            <h2 class="text-center mb-4">Product Barbershop</h2>
            <div class="row">
                <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                    <div class="col-md-3 mb-4">
                        <div class="card shadow-sm h-100">
                            <img src="../uploads/<?= htmlspecialchars($row['gambar']); ?>" 
                                 class="card-img-top" 
                                 alt="<?= htmlspecialchars($row['nama_barang']); ?>" 
                                 style="height:200px; object-fit:cover;">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title"><?= htmlspecialchars($row['nama_barang']); ?></h5>
                                <p class="card-text text-muted">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></p>
                                <p class="card-text">Stok: <?= htmlspecialchars($row['stok']); ?></p>
                                <div class="mt-auto">
                                        <?php if (isset($_SESSION['nama'])): ?>
                                            <!-- Jika user sudah login -->
                                            <a href="pemesanan.php?aksi=tambah&id_barang=<?= $row['id_barang']; ?>" 
                                            class="btn btn-primary w-100">
                                                <i class="fa fa-cart-plus"></i> Tambah ke Keranjang
                                            </a>
                                        <?php else: ?>
                                            <!-- Jika user belum login -->
                                            <button type="button" class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#loginModal">
                                                <i class="fa fa-sign-in-alt"></i> Login untuk Membeli
                                            </button>
                                        <?php endif; ?>
                                    </div>

                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </main>

    <!-- Modal Keranjang -->
<div class="modal fade" id="keranjangModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content shadow-lg border-0 rounded-4">
      
      <form action="pemesanan.php?aksi=update" method="POST">
        <div class="modal-header bg-dark text-white rounded-top-4">
          <h5 class="modal-title"><i class="fa fa-shopping-cart"></i> Keranjang Belanja</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <?php if (empty($_SESSION['keranjang'])) : ?>
              <div class="text-center py-4">
                  <i class="fa fa-shopping-basket fa-3x text-muted mb-3"></i>
                  <p class="text-muted">Keranjang kosong</p>
              </div>
          <?php else: ?>
              <div class="table-responsive">
                <table class="table align-middle text-center">
                    <thead class="table-light">
                        <tr>
                            <th>Gambar</th>
                            <th>Nama</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Total</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $grandTotal = 0;
                        foreach ($_SESSION['keranjang'] as $item): 
                            $total = $item['harga'] * $item['jumlah'];
                            $grandTotal += $total;
                        ?>
                        <tr>
                            <td><img src="../uploads/<?= htmlspecialchars($item['gambar']); ?>" class="img-fluid rounded" width="60"></td>
                            <td><?= htmlspecialchars($item['nama_barang']); ?></td>
                            <td>Rp <?= number_format($item['harga'], 0, ',', '.'); ?></td>
                            <td>
                                <input type="number" name="jumlah[<?= $item['id_barang']; ?>]" 
                                       value="<?= $item['jumlah']; ?>" 
                                       min="1" class="form-control text-center" style="width:80px;">
                            </td>
                            <td>Rp <?= number_format($total, 0, ',', '.'); ?></td>
                            <td>
                                <a href="pemesanan.php?aksi=hapus&id_barang=<?= $item['id_barang']; ?>" 
                                   class="btn btn-outline-danger btn-sm">
                                   <i class="fa fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <tr class="table-dark">
                            <td colspan="4" class="text-end fw-bold">Total</td>
                            <td colspan="2" class="fw-bold">Rp <?= number_format($grandTotal, 0, ',', '.'); ?></td>
                        </tr>
                    </tbody>
                </table>
              </div>
          <?php endif; ?>
        </div>

        <div class="modal-footer bg-light rounded-bottom-4">
          <?php if (!empty($_SESSION['keranjang'])) : ?>
              <button type="submit" class="btn btn-success">
                <i class="fa fa-sync"></i> Update Keranjang
              </button>

              <!-- Checkout: gunakan formaction untuk mengarahkan POST ke pemesanan.php?aksi=checkout -->
              <button type="submit" formaction="pemesanan.php?aksi=checkout" class="btn btn-primary">
                 <i class="fa fa-credit-card"></i> Checkout
              </button>

          <?php endif; ?>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        </div>
      </form>

    </div>
  </div>
</div>


    <!-- Footer -->
    <?php include "../footer.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../../assets/js/script.js"></script>


</body>
</html>
