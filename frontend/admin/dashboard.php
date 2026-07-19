<?php
session_start();
include "../../backend/koneksi.php";

// Hanya admin yang boleh akses
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../user/home.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin - Barbershop</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php include "sidebar.php"; ?> <!-- Sidebar muncul di kiri -->

<div class="main-content">
  <div class="container-fluid mt-4">
      <h2 class="mb-4">Dashboard Admin</h2>
      <p>Selamat datang, <?= htmlspecialchars($_SESSION['nama']); ?>!</p>

      <!-- contoh konten dashboard -->
      <div class="row g-4">
          <div class="col-md-4">
              <div class="card shadow-sm text-center">
                  <div class="card-body">
                      <?php
                      $total_booking = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM data_booking"));
                      ?>
                      <h5 class="text-muted">Total Booking</h5>
                      <h3 class="fw-bold"><?= $total_booking['total']; ?></h3>
                  </div>
              </div>
          </div>
          <!-- Tambah card lain sesuai kebutuhan -->
      </div>
  </div>
</div>

</body>
</html>
