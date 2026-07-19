<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


session_start();
include "koneksi.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    exit("Unauthorized");
}

$id = $_POST['id_transaksi'];

// buat baris default
mysqli_query($koneksi, "
    INSERT INTO data_pengiriman (id_transaksi, status_pengiriman)
    VALUES ('$id', 'pending')
");

header("Location: ../frontend/user/transaksi.php");
exit;
