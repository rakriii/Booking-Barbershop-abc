<?php
// backend/register-proses.php
include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $email    = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);
    $confirm  = mysqli_real_escape_string($koneksi, $_POST['confirm_password']);

    // Cek konfirmasi password
    if ($password !== $confirm) {
        echo "<script>alert('Password tidak sama!'); window.history.back();</script>";
        exit;
    }

    // Enkripsi password
    $hashed = password_hash($password, PASSWORD_DEFAULT);

    // Query insert
    $query = "INSERT INTO data_pengguna (nama, email, password) VALUES ('$nama', '$email', '$hashed')";
    if (mysqli_query($koneksi, $query)) {
        // Redirect ke halaman home setelah berhasil daftar
        header("Location: ../frontend/user/home.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
} else {
    echo "Akses tidak valid!";
}
?>
