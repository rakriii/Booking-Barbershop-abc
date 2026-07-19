<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include 'koneksi.php';

// 1. Pastikan user sudah login
if (!isset($_SESSION['id_pengguna'])) {
    echo "<script>alert('Anda harus login terlebih dahulu!'); window.location='../frontend/user/home.php';</script>";
    exit;
}

// 2. Pastikan method POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "<script>alert('Akses tidak sah!'); window.location='../frontend/user/home.php';</script>";
    exit;
}

$id_pengguna = $_SESSION['id_pengguna'];
$id_layanan  = isset($_POST['id_layanan']) ? intval($_POST['id_layanan']) : 0;
$tanggal     = $_POST['tanggal'];
$jam         = $_POST['jam'];
$status      = "pending";

// 3. Validasi input kosong
if ($id_layanan <= 0 || empty($tanggal) || empty($jam)) {
    echo "<script>alert('Lengkapi semua data booking!'); window.location='../frontend/user/booking.php';</script>";
    exit;
}

// 4. Cek tanggal dan jam tidak boleh ke belakang
$today  = date("Y-m-d");
$now    = date("H:i");

// Tanggal masa lalu → tidak boleh
if ($tanggal < $today) {
    echo "<script>alert('Tanggal booking tidak boleh ke belakang!'); window.history.back();</script>";
    exit;
}

// Tanggal hari ini, jam harus >= jam sekarang
if ($tanggal == $today && $jam < $now) {
    echo "<script>alert('Jam booking sudah lewat! Pilih waktu lain.'); window.history.back();</script>";
    exit;
}

// 5. Cek tabrakan booking (orang lain di waktu yang sama)
$cekTabrakan = mysqli_query($koneksi,
    "SELECT * FROM data_booking
     WHERE tanggal = '$tanggal' AND jam = '$jam'"
);

if (mysqli_num_rows($cekTabrakan) > 0) {
    echo "<script>alert('Waktu ini sudah dibooking oleh pelanggan lain! Pilih jam lain.'); window.history.back();</script>";
    exit;
}

// 6. Simpan booking
$query = "INSERT INTO data_booking (id_pengguna, id_layanan, tanggal, jam, status)
          VALUES ('$id_pengguna', '$id_layanan', '$tanggal', '$jam', '$status')";
$result = mysqli_query($koneksi, $query);

if ($result) {
    $id_booking = mysqli_insert_id($koneksi);
    header("Location: ../frontend/user/bukti_booking.php?id_booking=" . $id_booking);
    exit;
} else {
    echo "Error SQL: " . mysqli_error($koneksi);
    echo "<script>alert('Booking gagal, coba lagi!'); window.location='../frontend/user/booking.php';</script>";
}
?>
