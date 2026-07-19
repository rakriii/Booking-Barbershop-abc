<?php
// frontend/user/pembayaran.php
session_start();
include "../../backend/koneksi.php";

if (!isset($_SESSION['id_pengguna'])) {
    echo "<script>alert('Anda harus login terlebih dahulu!'); window.location='home.php';</script>";
    exit;
}

if (!isset($_SESSION['checkout_meta']['transaction_ids'])) {
    echo "<script>alert('Tidak ada data checkout'); window.location='pemesanan.php';</script>";
    exit;
}

$grandTotal = $_SESSION['checkout_meta']['grand_total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Pembayaran</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>

<?php include "../navbar.php"; ?>

<div class="container my-5">
  <div class="card shadow rounded-4">
    <div class="card-header bg-dark text-white text-center">
      <h4>💳 Pembayaran</h4>
    </div>

    <div class="card-body">
      <div class="alert alert-secondary">
        <strong>Total Pembayaran:</strong>
        <h4 class="fw-bold">Rp <?= number_format($grandTotal,0,',','.'); ?></h4>
      </div>

      <form action="../../backend/pembayaran_proses.php" method="POST" enctype="multipart/form-data">

        <div class="mb-3">
          <label class="form-label">Metode Pembayaran</label>
          <select name="metode_bayar" id="metode_bayar" class="form-select" required>
            <option value="">-- Pilih --</option>
            <option value="cash">Cash / COD</option>
            <option value="transfer">Transfer Bank</option>
            <option value="ewallet">E-Wallet</option>
          </select>
        </div>

        <div class="mb-3 d-none" id="buktiBox">
          <label class="form-label">Upload Bukti Pembayaran</label>
          <input type="file" name="bukti_pembayaran" class="form-control" accept="image/*">
        </div>

        <div class="text-end">
          <button type="submit" class="btn btn-dark">Lanjut</button>
        </div>

      </form>
    </div>
  </div>
</div>

<script>
document.getElementById('metode_bayar').addEventListener('change', function () {
  const bukti = document.getElementById('buktiBox');
  if (this.value === 'transfer' || this.value === 'ewallet') {
    bukti.classList.remove('d-none');
  } else {
    bukti.classList.add('d-none');
  }
});
</script>

</body>
</html>
