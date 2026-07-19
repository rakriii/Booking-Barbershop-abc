<?php
session_start();
include "../../backend/koneksi.php"; // koneksi ke database
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Barbershop - Home</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap Online (CDN) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Custom CSS -->
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<body>

<!-- Navbar -->
<?php include "../navbar.php"; ?>

<!-- Hero Section -->
<div class="hero-section text-white text-center">
  <div class="overlay d-flex flex-column justify-content-center align-items-center">
    <h1 class="display-4 fw-bold">Selamat Datang di Barbershop</h1>
    <p class="lead">Gaya klasik, penampilan elegan</p>

    <?php if (isset($_SESSION['id_pengguna'])): ?>
      <!-- Sudah login -->
      <a href="booking.php" class="btn btn-primary btn-lg mt-3">Booking Sekarang</a>
    <?php else: ?>
      <!-- Belum login, munculkan modal -->
      <a href="#" class="btn btn-primary btn-lg mt-3" data-bs-toggle="modal" data-bs-target="#loginModal">
        Booking Sekarang
      </a>
    <?php endif; ?>
  </div>
</div>

<!-- Layanan Section -->
<div class="container my-5">
  <h2 class="text-center mb-4">Layanan Kami</h2>
  <div class="row justify-content-center">
    
    <!-- Haircut -->
    <div class="col-md-3 mb-4">
      <div class="card layanan-card text-center shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Haircut</h5>
          <p class="card-text">Potongan rambut rapi dan sesuai gaya Anda.</p>
          <p class="text-primary fw-bold">Rp50.000</p>
          <?php if (isset($_SESSION['id_pengguna'])): ?>
            <a href="booking.php?id_layanan=1" class="btn btn-outline-primary">Booking</a>
          <?php else: ?>
            <a href="booking.php" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#loginModal">Booking</a>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- Hair Coloring -->
    <div class="col-md-3 mb-4">
      <div class="card layanan-card text-center shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Hair Coloring</h5>
          <p class="card-text">Pewarnaan rambut dengan kualitas terbaik.</p>
          <p class="text-primary fw-bold">Rp150.000</p>
          <?php if (isset($_SESSION['id_pengguna'])): ?>
            <a href="booking.php?id_layanan=2" class="btn btn-outline-primary">Booking</a>
          <?php else: ?>
            <a href="#" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#loginModal">Booking</a>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- Keramas -->
    <div class="col-md-3 mb-4">
      <div class="card layanan-card text-center shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Keramas</h5>
          <p class="card-text">Perawatan cuci rambut yang menyegarkan.</p>
          <p class="text-primary fw-bold">Rp30.000</p>
          <?php if (isset($_SESSION['id_pengguna'])): ?>
            <a href="booking.php?id_layanan=3" class="btn btn-outline-primary">Booking</a>
          <?php else: ?>
            <a href="#" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#loginModal">Booking</a>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- Creambath -->
    <div class="col-md-3 mb-4">
      <div class="card layanan-card text-center shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Creambath</h5>
          <p class="card-text">Perawatan rambut agar sehat dan berkilau.</p>
          <p class="text-primary fw-bold">Rp100.000</p>
          <?php if (isset($_SESSION['id_pengguna'])): ?>
            <a href="booking.php?id_layanan=4" class="btn btn-outline-primary">Booking</a>
          <?php else: ?>
            <a href="#" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#loginModal">Booking</a>
          <?php endif; ?>
        </div>
      </div>
    </div>

  </div>
</div>

<!-- Footer -->
<?php include "../footer.php"; ?>

<!-- Modal Login -->
<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="../../backend/login-proses.php" method="POST">
        <div class="modal-header">
          <h5 class="modal-title" id="loginModalLabel">Login</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" name="email" required>
          </div>
          <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" name="password" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Login</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Custom JS -->
<script src="../../assets/js/script.js"></script>
</body>
</html>
