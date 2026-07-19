<?php
include "koneksi.php";

$email = "admin@barbershop.com";
$password_plain = "admin12345";
$hash = password_hash($password_plain, PASSWORD_DEFAULT);

$query = "UPDATE data_pengguna SET password='$hash' WHERE email='$email'";

if (mysqli_query($koneksi, $query)) {
    echo "✅ Password admin berhasil diubah ke bentuk hash.";
} else {
    echo "❌ Error: " . mysqli_error($koneksi);
}
?>
