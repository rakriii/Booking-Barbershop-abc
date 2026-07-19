<?php
session_start();
include "../../backend/koneksi.php";

// Cek login
if (!isset($_SESSION['id_pengguna'])) {
    echo "<script>alert('Anda harus login terlebih dahulu!'); window.location='../../backend/login-proses.php';</script>";
    exit;
}

$id_pengguna = (int)$_SESSION['id_pengguna'];

// ================= CARD 1 : RIWAYAT BOOKING =================
$qBooking = mysqli_query($koneksi, "
    SELECT *
    FROM data_booking
    WHERE id_pengguna = $id_pengguna
    ORDER BY created_at DESC
");

// ================= CARD 2 : RIWAYAT PRODUK =================
$qProduk = mysqli_query($koneksi, "
    SELECT 
        t.id_transaksi,
        t.total,
        t.status_bayar,
        b.nama_barang,
        p.status_pengiriman
    FROM data_transaksi t
    JOIN data_barang b ON b.id_barang = t.id_barang
    LEFT JOIN data_pengiriman p ON p.id_transaksi = t.id_transaksi
    WHERE t.id_pengguna = $id_pengguna
    ORDER BY t.id_transaksi DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Saya</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<body>

<?php include "../navbar.php"; ?>

<div class="container mt-5 mb-5">

    <h2 class="mb-4 text-center">Riwayat Saya</h2>

    <!-- ================= CARD 1 : BOOKING ================= -->
    <div class="card shadow-sm mb-5">
        <div class="card-header bg-dark text-white">
            <strong>💈 Riwayat Booking Barbershop</strong>
        </div>

        <div class="card-body">
            <?php if (mysqli_num_rows($qBooking) == 0): ?>
                <div class="alert alert-info text-center">
                    Belum ada riwayat booking.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-striped align-middle text-center">
                        <thead class="table-light">
                            <tr>
                                <th>Invoice</th>
                                <th>Layanan</th>
                                <th>Tanggal</th>
                                <th>Jam</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php while ($row = mysqli_fetch_assoc($qBooking)): ?>
                            <?php
                            $invoice = 'INV-' . date('Ymd', strtotime($row['created_at'])) . '-' . $row['id_booking'];
                            ?>
                            <tr>
                                <td><strong><?= $invoice; ?></strong></td>
                                <td><?= htmlspecialchars($row['id_layanan']); ?></td>
                                <td><?= htmlspecialchars($row['tanggal']); ?></td>
                                <td><?= htmlspecialchars($row['jam']); ?></td>
                                <td>
                                    <?php if ($row['status'] == 'pending'): ?>
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    <?php elseif ($row['status'] == 'confirmed'): ?>
                                        <span class="badge bg-success">Dikonfirmasi</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Dibatalkan</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($row['status'] == 'pending'): ?>
                                        <a href="../../backend/cancel.php?id_booking=<?= $row['id_booking']; ?>"
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Yakin batalkan booking ini?')">
                                            Batalkan
                                        </a>
                                        <a href="bukti_booking.php?id_booking=<?= $row['id_booking']; ?>"
                                           class="btn btn-sm btn-primary">
                                            Bukti
                                        </a>
                                    <?php else: ?>
                                        <button class="btn btn-sm btn-secondary" disabled>
                                            Tidak tersedia
                                        </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- ================= CARD 2 : PRODUK ================= -->
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <strong>🛒 Riwayat Pembelian Produk</strong>
        </div>

        <div class="card-body">
            <?php if (mysqli_num_rows($qProduk) == 0): ?>
                <div class="alert alert-info text-center">
                    Belum ada pembelian produk.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle text-center">
                        <thead class="table-light">
                            <tr>
                                <th>Produk</th>
                                <th>Total</th>
                                <th>Status Bayar</th>
                                <th>Status Pengiriman</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php while ($p = mysqli_fetch_assoc($qProduk)): ?>
                            <tr>
                                <td><?= htmlspecialchars($p['nama_barang']); ?></td>
                                <td>Rp <?= number_format($p['total'], 0, ',', '.'); ?></td>
                                <td>
                                    <?php if ($p['status_bayar'] == 'dibayar'): ?>
                                        <span class="badge bg-success">Dibayar</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($p['status_pengiriman']): ?>
                                        <span class="badge bg-primary">
                                            <?= ucfirst($p['status_pengiriman']); ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">
                                            Belum dikirim
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

</div>

<?php include "../footer.php"; ?>

</body>
</html>
