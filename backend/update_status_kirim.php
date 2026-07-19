<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    exit("Unauthorized");
}

$id = $_POST['id_transaksi'];
$status = $_POST['status_pengiriman'];

if (!$id || !$status) exit("Invalid data");

mysqli_query($koneksi, "
    UPDATE data_pengiriman 
    SET status_pengiriman = '$status'
    WHERE id_transaksi = '$id'
");

header("Location: ../frontend/admin/transaksi.php");
exit;
