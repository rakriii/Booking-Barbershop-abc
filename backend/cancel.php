<?php
// frontend/cancel.php
session_start();
include "koneksi.php";

// ===============================================
// 🔄 AUTO CANCEL: batalkan booking pending > 15 menit
// ===============================================
mysqli_query($koneksi, "
  UPDATE data_booking
  SET status = 'cancel'
  WHERE status = 'pending'
  AND TIMESTAMPDIFF(MINUTE, created_at, NOW()) >= 15
");

// ===============================================
// 🧭 CEK LOGIN
// ===============================================
if (!isset($_SESSION['id_pengguna'])) {
    echo "<script>alert('Anda harus login terlebih dahulu!'); window.location='../frontend/user/home.php';</script>";
    exit;
}

// ===============================================
// 🔍 VALIDASI id_booking
// ===============================================
if (!isset($_GET['id_booking']) || !is_numeric($_GET['id_booking'])) {
    echo "<script>alert('ID Booking tidak valid.'); window.location='../frontend/user/home.php';</script>";
    exit;
}

$id_booking = intval($_GET['id_booking']);

// ===============================================
// 📦 AMBIL DATA BOOKING
// ===============================================
$query = "SELECT id_booking, id_pengguna, status FROM data_booking WHERE id_booking = $id_booking";
$result = mysqli_query($koneksi, $query);
$booking = mysqli_fetch_assoc($result);

if (!$booking) {
    echo "<script>alert('Data booking tidak ditemukan.'); window.location='../frontend/user/home.php';</script>";
    exit;
}

// ===============================================
// 🔒 PASTIKAN BOOKING MILIK USER LOGIN
// ===============================================
if ($booking['id_pengguna'] != $_SESSION['id_pengguna']) {
    echo "<script>alert('Anda tidak berhak membatalkan booking ini.'); window.location='../frontend/user/home.php';</script>";
    exit;
}

// ===============================================
// 🚫 CEK STATUS BOOKING
// ===============================================
if ($booking['status'] != 'pending') {
    echo "<script>alert('Booking tidak bisa dibatalkan karena status sudah " . ucfirst($booking['status']) . ".'); window.location='../frontend/user/home.php';</script>";
    exit;
}

// ===============================================
// ✅ UPDATE STATUS MENJADI CANCEL (MANUAL)
// ===============================================
$update = "UPDATE data_booking SET status = 'cancel' WHERE id_booking = $id_booking";
if (mysqli_query($koneksi, $update)) {
    echo "<script>alert('Booking berhasil dibatalkan.'); window.location='../frontend/user/pembayaran.php?id_booking=$id_booking';</script>";
} else {
    echo "<script>alert('Terjadi kesalahan saat membatalkan booking.'); window.location='../frontend/user/home.php';</script>";
}
?>
