<?php
session_start();

// Simpan role sebelum destroy
$role = $_SESSION['role'] ?? null;

// Hapus semua sesi
session_unset();
session_destroy();

// Tentukan redirect berdasarkan role terakhir
if ($role === 'admin') {
    header("Location: ../frontend/admin/login.php");
} else {
    header("Location: ../frontend/user/home.php");
}

exit;
?>
