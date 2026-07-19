<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$current_page = basename($_SERVER['PHP_SELF']);
$show_cart_badge = in_array($current_page, ['pemesanan.php', 'keranjang.php']);


// Hitung total item di keranjang
$total_item = 0;
if (!empty($_SESSION['keranjang'])) {
    foreach ($_SESSION['keranjang'] as $item) {
        $total_item += $item['jumlah'];
    }
}
?>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark shadow-sm" style="background: linear-gradient(90deg, #1c1c1c, #2e2e2e);">
  <div class="container">
    <a class="navbar-brand fw-bold fs-4 text-uppercase" href="home.php">✂ Barbershop ABC</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-lg-center">
        <li class="nav-item mx-2">
          <a class="nav-link position-relative" href="home.php">Home</a>
        </li>
        <li class="nav-item mx-2">
          <a class="nav-link position-relative" href="pemesanan.php">Product</a>
        </li>

        <!-- Order → jika belum login, buka modal login -->
        <li class="nav-item mx-2">
          <?php if (!isset($_SESSION['nama'])): ?>
            <a class="nav-link position-relative" href="#" data-bs-toggle="modal" data-bs-target="#loginModal">Order</a>
          <?php else: ?>
            <a class="nav-link position-relative" href="../user/riwayat.php">Order</a>
          <?php endif; ?>
        </li>

        <?php if ($show_cart_badge): ?>
            <!-- Keranjang -->
            <li class="nav-item mx-2">
              <a class="nav-link position-relative" href="" data-bs-toggle="modal" data-bs-target="#keranjangModal">
                <i class="fa fa-shopping-cart fa-lg"></i>
                <?php if ($total_item > 0): ?>
                  <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                    <?= $total_item; ?>
                  </span>
                <?php endif; ?>
              </a>
            </li>
        <?php endif; ?>

        <?php if (isset($_SESSION['nama'])): ?>
          <!-- Jika sudah login -->
          <li class="nav-item mx-2">
            <span class="nav-link text-white fw-semibold">👋 Halo, <?= htmlspecialchars($_SESSION['nama']); ?></span>
          </li>
          <li class="nav-item mx-2">
            <a class="btn btn-danger px-3 py-1 rounded-pill" href="../../backend/logout.php">Logout</a>
          </li>
        <?php else: ?>
          <!-- Jika belum login -->
          <li class="nav-item mx-2">
            <a class="btn btn-outline-light px-3 py-1 rounded-pill" href="#" data-bs-toggle="modal" data-bs-target="#loginModal">Login</a>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<?php if (!isset($_SESSION['nama'])): ?>
<!-- Modal Login -->
<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-3 shadow-lg">
      <div class="modal-header" style="background: #1c1c1c; color: #fff;">
        <h5 class="modal-title fw-semibold" id="loginModalLabel">Login User</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form action="../../backend/login-proses.php" method="POST">
          <div class="mb-3">
            <label for="email" class="form-label">Email:</label>
            <input type="email" class="form-control rounded-pill" name="email" required>
          </div>
          <div class="mb-3">
            <label for="password" class="form-label">Password:</label>
            <input type="password" class="form-control rounded-pill" name="password" required>
          </div>
          <button type="submit" class="btn w-100 text-white rounded-pill" style="background: #2e2e2e;">Login</button>
        </form>
        <p class="mt-3 text-center">Belum punya akun? 
          <a href="daftar.php" class="text-decoration-none fw-semibold">Daftar di sini</a>
        </p>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>

<!-- CSS Hover -->
<style>
  .navbar-nav .nav-link {
    color: #ddd !important;
    transition: all 0.3s ease-in-out;
  }
  .navbar-nav .nav-link:hover {
    color: #fff !important;
  }
  .navbar-nav .nav-link::after {
    content: "";
    position: absolute;
    width: 0%;
    height: 2px;
    background-color: #fff;
    left: 0;
    bottom: 0;
    transition: width 0.3s ease-in-out;
  }
  .navbar-nav .nav-link:hover::after {
    width: 100%;
  }
</style>
