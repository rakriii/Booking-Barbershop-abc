

<?php
session_start();
include "../../backend/koneksi.php";

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


if (!isset($_GET['id_transaksi'])) {
    exit("ID transaksi tidak ditemukan");
}

$id = (int) $_GET['id_transaksi'];

$query = "
    SELECT 
    t.id_transaksi,
    t.total,
    t.metode_bayar,
    t.status_bayar,
    t.tanggal_bayar,
    t.bukti_bayar,

    p.nama_penerima,
    p.no_hp,
    p.alamat_pengiriman,
    p.metode_pengiriman,
    p.status_pengiriman,
    p.tanggal_kirim,
    p.tanggal_sampai,

    k.nama_kota
FROM data_transaksi t
LEFT JOIN data_pengiriman p ON p.id_transaksi = t.id_transaksi
LEFT JOIN kota_pengiriman k ON k.id_kota = p.id_kota
WHERE t.id_transaksi = $id
LIMIT 1;
";

$result = mysqli_query($koneksi, $query);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    exit("Data transaksi tidak ditemukan");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Pengiriman</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php include "sidebar.php"; ?>

<div class="main-content">
<div class="container mt-4">

<h3 class="mb-4">Detail Pengiriman - Transaksi #<?= $row['id_transaksi']; ?></h3>

<div class="row g-4">

<!-- Bukti Pembayaran -->
<div class="col-md-6">
<div class="card shadow-sm">
    <div class="card-header bg-dark text-white">Bukti Pembayaran</div>
    <div class="card-body text-center">
            <?php if (!empty($row['bukti_bayar'])): ?>
            <img src="../uploads/bukti_pembayaran/<?= htmlspecialchars($row['bukti_bayar']); ?>"
                class="img-fluid rounded">
        <?php else: ?>
            <span class="text-muted">Belum ada bukti pembayaran</span>
        <?php endif; ?>

    </div>
</div>
</div>

<!-- Data Pengiriman -->
<div class="col-md-6">
<div class="card shadow-sm">
    <div class="card-header bg-dark text-white">Data Penerima</div>
    <div class="card-body">
        <p><strong>Nama Penerima:</strong> <?= $row['nama_penerima']; ?></p>
        <p><strong>No. HP:</strong> <?= $row['no_hp']; ?></p>
        <p><strong>Alamat:</strong><br><?= nl2br($row['alamat_pengiriman']); ?></p>
        <p><strong>Kota:</strong> <?= $row['nama_kota']; ?></p>
    </div>
</div>
</div>

</div>

<!-- Status -->
<div class="row mt-4">
<div class="col-12">
<div class="card shadow-sm">
    <div class="card-header bg-secondary text-white">Status Pengiriman</div>
    <div class="card-body">
        <p><strong>Metode Pengiriman:</strong> <?= $row['metode_pengiriman']; ?></p>
        <p><strong>Status:</strong> <?= ucfirst($row['status_pengiriman']); ?></p>
        <p><strong>Tanggal Kirim:</strong> <?= $row['tanggal_kirim'] ?? '-'; ?></p>
        <p><strong>Tanggal Sampai:</strong> <?= $row['tanggal_sampai'] ?? '-'; ?></p>
    </div>
</div>
</div>
</div>

<a href="transaksi.php" class="btn btn-dark mt-4">Kembali</a>

</div>
</div>

</body>
</html>
