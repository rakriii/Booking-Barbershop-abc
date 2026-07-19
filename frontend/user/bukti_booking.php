<?php
session_start();
include "../../backend/koneksi.php";

// Cek login
if (!isset($_SESSION['id_pengguna'])) {
    echo "<script>alert('Anda harus login terlebih dahulu!'); window.location='../user/home.php';</script>";
    exit;
}

// Cek apakah ada id_booking
if (!isset($_GET['id_booking']) || !is_numeric($_GET['id_booking'])) {
    echo "<script>alert('ID booking tidak valid.'); window.location='../user/home.php';</script>";
    exit;
}

$id_booking = intval($_GET['id_booking']);

// Ambil data booking (HAPUS created_at)
$query = "
    SELECT b.id_booking, b.tanggal, b.jam, b.status,
           u.nama, u.email,
           l.nama_layanan, l.harga
    FROM data_booking b
    JOIN data_pengguna u ON b.id_pengguna = u.id_pengguna
    JOIN data_layanan l ON b.id_layanan = l.id_layanan
    WHERE b.id_booking = $id_booking
";

$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);

// Jika booking tidak ditemukan
if (!$data) {
    echo "<script>alert('Data booking tidak ditemukan.'); window.location='../user/home.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Booking</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<body class="d-flex flex-column min-vh-100">

<?php include "../navbar.php"; ?>

<main class="flex-grow-1">
    <div class="container my-5">
        <div class="card shadow border-0 rounded-4">
            <div class="card-header text-center text-white rounded-top-4" style="background-color: #212529;">
                <h3 class="mb-0 fw-bold">🧾 Bukti Booking</h3>
            </div>

            <div class="card-body p-4">

                <ul class="list-group list-group-flush mb-4">
                    <li class="list-group-item"><strong>Nama:</strong> <?= htmlspecialchars($data['nama']); ?></li>
                    <li class="list-group-item"><strong>Email:</strong> <?= htmlspecialchars($data['email']); ?></li>
                    <li class="list-group-item"><strong>Layanan:</strong> <?= htmlspecialchars($data['nama_layanan']); ?></li>
                    <li class="list-group-item"><strong>Tanggal Booking:</strong> <?= htmlspecialchars($data['tanggal']); ?></li>
                    <li class="list-group-item"><strong>Jam Booking:</strong> <?= htmlspecialchars($data['jam']); ?></li>
                    <li class="list-group-item">
                        <strong>Status:</strong>
                        <span class="badge bg-warning text-dark"><?= ucfirst($data['status']); ?></span>
                    </li>
                    <li class="list-group-item"><strong>Harga:</strong> Rp <?= number_format($data['harga'], 0, ',', '.'); ?></li>
                </ul>

                <div class="alert alert-info text-center mt-3" style="font-size: 15px;">
                    <strong>ℹ️ Catatan:</strong> Harap datang ke barbershop <strong>15 menit sebelum waktu booking</strong> untuk menghindari antrean dan memastikan reservasi Anda tetap aktif.
                </div>


                <?php if ($data['status'] == 'pending'): ?>
                <div class="text-center">
                    <a href="../../backend/cancel.php?id_booking=<?= $data['id_booking']; ?>"
                       class="btn btn-danger px-4"
                       onclick="return confirm('Anda yakin ingin membatalkan booking ini?')">
                        ❌ Cancel Booking
                    </a>
                </div>
                <?php endif; ?>

                <div class="text-center mt-4">
                    <a href="../user/home.php" class="btn btn-primary px-4">🏠 Kembali ke Home</a>
                </div>

            </div>
        </div>
    </div>
</main>

<?php include "../footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
