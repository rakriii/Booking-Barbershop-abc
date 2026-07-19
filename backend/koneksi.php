<?php
// Konfigurasi database
$host     = "localhost";    // server database (default: localhost)
$user     = "root";         // username MySQL (default: root di XAMPP/MAMP)
$password = "";             // password MySQL (default kosong di XAMPP)
$db       = "barbershop";   // nama database kamu

// Membuat koneksi
$koneksi = mysqli_connect($host, $user, $password, $db);

// Mengecek koneksi
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Jika berhasil
// echo "Koneksi berhasil"; // Bisa aktifkan untuk testing
?>

