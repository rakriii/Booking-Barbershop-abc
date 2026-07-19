<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
include "../../backend/koneksi.php";

if (!isset($_SESSION['id_pengguna'])) {
    echo "<script>alert('Anda harus login terlebih dahulu'); window.location='home.php';</script>";
    exit;
}

// Ambil transaksi yang sudah dibayar tapi BELUM dikirim
$qTrx = mysqli_query($koneksi, "
    SELECT t.id_transaksi, t.total
    FROM data_transaksi t
    LEFT JOIN data_pengiriman p 
        ON p.id_transaksi = t.id_transaksi
    WHERE t.id_pengguna = {$_SESSION['id_pengguna']}
      AND (
            (t.metode_bayar IN ('transfer','ewallet') AND t.status_bayar = 'dibayar')
            OR
            (t.metode_bayar = 'cash')
          )
      AND p.id_pengiriman IS NULL
");


if (mysqli_num_rows($qTrx) === 0) {
    echo "<script>alert('Tidak ada transaksi yang perlu dikirim'); window.location='home.php';</script>";
    exit;
}

$grandTotal = 0;
$transaksi_ids = [];

while ($t = mysqli_fetch_assoc($qTrx)) {
    $grandTotal += $t['total'];
    $transaksi_ids[] = $t['id_transaksi'];
}

// Simpan ke session agar dipakai di pengiriman_proses.php
$_SESSION['transaksi_kirim'] = $transaksi_ids;

// Ambil kota
$kotaRes = mysqli_query($koneksi, "
    SELECT id_kota, nama_kota, ongkir 
    FROM kota_pengiriman 
    ORDER BY nama_kota ASC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Pengiriman Produk</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>

<?php include "../navbar.php"; ?>

<div class="container my-5">
  <div class="card shadow">
    <div class="card-header bg-dark text-white text-center">
      <h4>🚚 Pengiriman Produk</h4>
    </div>

    <div class="card-body">
      <form action="../../backend/pengiriman_proses.php" method="POST">

        <input type="hidden" name="transaksi_ids" value="<?= implode(',', $transaksi_ids); ?>">

        <div class="mb-3">
          <label>Nama Penerima</label>
          <input type="text" name="nama_penerima" class="form-control" required>
        </div>

        <div class="mb-3">
          <label>No HP</label>
          <input type="text" name="no_hp" class="form-control" required>
        </div>

        <div class="mb-3">
          <label>Alamat</label>
          <textarea name="alamat" class="form-control" required></textarea>
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label>Kode Pos</label>
            <input type="text" name="kode_pos" class="form-control" required>
          </div>

          <div class="col-md-6 mb-3">
            <label>Kota</label>
            <select name="kota" class="form-select" required>
              <option value="">-- Pilih Kota --</option>
              <?php while($k = mysqli_fetch_assoc($kotaRes)): ?>
                <option value="<?= $k['id_kota']; ?>">
                  <?= $k['nama_kota']; ?> (Rp <?= number_format($k['ongkir'],0,',','.'); ?>)
                </option>
              <?php endwhile; ?>
            </select>
          </div>
        </div>

        <div class="mb-3">
          <label>Metode Pengiriman</label>
          <select name="metode_kirim" class="form-select" required>
            <option value="kurir">Kurir</option>
            <option value="ojol">Ojek Online</option>
            <option value="ambil">Ambil di Toko</option>
          </select>
        </div>

        <div class="alert alert-secondary">
          <strong>Total Belanja:</strong>
          <div class="fw-bold">Rp <?= number_format($grandTotal,0,',','.'); ?></div>
        </div>

        <div class="text-end">
          <button class="btn btn-dark">Simpan Pengiriman</button>
        </div>

      </form>
    </div>
  </div>
</div>

</body>
</html>
