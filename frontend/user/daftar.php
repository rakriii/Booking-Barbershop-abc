<?php
// frontend/user/daftar.php
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Daftar - Barbershop</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body style="background-color: #f8f9fa;">

  <div class="container d-flex align-items-center justify-content-center" style="min-height: 100vh;">
    <div class="card shadow-lg border-0 rounded-4" style="max-width: 500px; width: 100%;">
      <div class="card-header text-center text-white" style="background: linear-gradient(90deg, #1c1c1c, #2e2e2e);">
        <h4 class="fw-bold mb-0">Daftar Akun Barbershop</h4>
      </div>
      <div class="card-body p-4">
        <form action="../../backend/register-proses.php" method="POST">
          <div class="mb-3">
            <label for="nama" class="form-label">Nama Lengkap</label>
            <input type="text" name="nama" class="form-control rounded-pill" required>
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" class="form-control rounded-pill" required>
          </div>
          <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" class="form-control rounded-pill" required>
          </div>
          <div class="mb-3">
            <label for="confirm_password" class="form-label">Konfirmasi Password</label>
            <input type="password" name="confirm_password" class="form-control rounded-pill" required>
          </div>
          <button type="submit" class="btn w-100 text-white rounded-pill" style="background: #2e2e2e;">Daftar</button>
        </form>
        <p class="mt-3 text-center">Sudah punya akun? 
          <a href="home.php" class="fw-semibold text-decoration-none">Masuk di sini</a>
        </p>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
