<?php
session_start();
include "../../backend/koneksi.php";

// Hanya admin yang boleh akses
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../user/home.php");
    exit;
}

// Ambil transaksi produk (id_booking NULL = transaksi pembelian barang)
$query = "
    SELECT 
        t.*, 
        u.nama AS nama_pengguna,
        b.nama_barang,
        p.status_pengiriman,
        p.metode_pengiriman,
        p.tanggal_kirim,
        k.nama_kota
    FROM data_transaksi t
    LEFT JOIN data_pengguna u ON t.id_pengguna = u.id_pengguna
    LEFT JOIN data_barang b ON t.id_barang = b.id_barang
    LEFT JOIN data_pengiriman p ON p.id_transaksi = t.id_transaksi
    LEFT JOIN kota_pengiriman k ON k.id_kota = p.id_kota
    WHERE t.id_booking IS NULL
    ORDER BY t.tanggal_bayar DESC
";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Transaksi Produk - Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php include "sidebar.php"; ?>

<div class="main-content">
  <div class="container-fluid mt-4">

      <h2 class="mb-4">Transaksi Produk</h2>

      <div class="card shadow border-0 rounded-3">
        <div class="card-header bg-dark text-white rounded-top-3">
            <h5 class="mb-0">Daftar Transaksi Produk</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Pembeli</th>
                            <th>Produk</th>
                            <th>Total</th>
                            <th>Metode Bayar</th>
                            <th>Detail</th>
                            <th>Status Bayar</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                            <tr>
                                <td><?= $row['id_transaksi']; ?></td>
                                <td><?= htmlspecialchars($row['nama_pengguna']); ?></td>
                                <td><?= htmlspecialchars($row['nama_barang']); ?></td>
                                <td>Rp <?= number_format($row['total'], 0, ',', '.'); ?></td>

                                <td>
                                    <span class="badge bg-primary"><?= $row['metode_bayar']; ?></span>
                                </td>

                                <td>
                                        <a href="detail_pengiriman.php?id_transaksi=<?= $row['id_transaksi']; ?>" 
                                        class="btn btn-sm btn-outline-dark">
                                        Detail
                                        </a>
                                    </td>
                                <td>
                                    <?php if ($row['status_bayar'] == "dibayar"): ?>
                                        <span class="badge bg-success">Dibayar</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Belum</span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                <?php if ($row['status_pengiriman'] !== null): ?>
                                    <form action="../../backend/update_status_kirim.php" method="POST" class="d-flex gap-2">
                                        <input type="hidden" name="id_transaksi" value="<?= $row['id_transaksi']; ?>">

                                        <select name="status_pengiriman" class="form-select form-select-sm">
                                            <option value="pending"        <?= $row['status_pengiriman']=='pending'?'selected':'' ?>>Pending</option>
                                            <option value="diproses"       <?= $row['status_pengiriman']=='diproses'?'selected':'' ?>>Diproses</option>
                                            <option value="dikirim"        <?= $row['status_pengiriman']=='dikirim'?'selected':'' ?>>Dikirim</option>
                                            <option value="siap_diambil"   <?= $row['status_pengiriman']=='siap_diambil'?'selected':'' ?>>Siap Diambil</option>
                                            <option value="selesai"        <?= $row['status_pengiriman']=='selesai'?'selected':'' ?>>Selesai</option>
                                            <option value="gagal"          <?= $row['status_pengiriman']=='gagal'?'selected':'' ?>>Gagal</option>
                                        </select>

                                        <button class="btn btn-sm btn-dark">Update</button>
                                    </form>

                                
                                <?php endif; ?>
                            </td>

                                <td><?= $row['tanggal_bayar']; ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-muted py-3">Belum ada transaksi produk.</td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
      </div>

  </div>
</div>

</body>
</html>
