<!-- frontend/admin/sidebar.php -->
<style>
/* Sidebar Styling */
.sidebar {
  height: 100vh;
  width: 250px;
  position: fixed;
  top: 0;
  left: 0;
  background-color: #212529;
  color: #fff;
  padding-top: 1rem;
}

.sidebar a {
  color: #ddd;
  text-decoration: none;
  display: block;
  padding: 12px 20px;
  border-radius: 8px;
  margin: 5px 10px;
  transition: all 0.2s ease-in-out;
}

.sidebar a:hover,
.sidebar a.active {
  background-color: #0d6efd;
  color: #fff;
}

.sidebar h4 {
  color: #fff;
  text-align: center;
  margin-bottom: 2rem;
}
.main-content {
  margin-left: 260px; /* Geser konten agar tidak tertutup sidebar */
  padding: 20px;
}
</style>

<div class="sidebar">
  <h4>Admin Panel</h4>
  <a href="dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">Dashboard</a>
  <a href="antrian.php" class="<?= basename($_SERVER['PHP_SELF']) == 'antrian.php' ? 'active' : '' ?>">Antrian</a>
  <a href="produk.php" class="<?= basename($_SERVER['PHP_SELF']) == 'produk.php' ? 'active' : '' ?>">Produk</a>
  <a href="transaksi.php" class="<?= basename($_SERVER['PHP_SELF']) == 'transaksi.php' ? 'active' : '' ?>">Transaksi</a>
  <hr style="border-color: rgba(255,255,255,0.2);">
  <a href="../../backend/logout.php" class="text-danger">Logout</a>
</div>
