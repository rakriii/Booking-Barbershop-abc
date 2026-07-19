<?php

session_start();
include "../../backend/koneksi.php";
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
  header("Location: http://localhost/SEMESTER6/frontend/admin/antrian.php");
exit;

  
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Antrian - Barbershop</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php include "sidebar.php"; ?>

<div class="main-content">
  <div class="container mt-4">

  <?php
// Ambil daftar booking
$query = mysqli_query($koneksi, "
    SELECT b.*, u.nama, l.nama_layanan 
    FROM data_booking b
    JOIN data_pengguna u ON b.id_pengguna = u.id_pengguna
    JOIN data_layanan l ON b.id_layanan = l.id_layanan
    ORDER BY b.tanggal ASC, b.jam ASC
");
?>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>#</th>
            <th>Pelanggan</th>
            <th>Layanan</th>
            <th>Tanggal</th>
            <th>Jam</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        <?php $no = 1; while($row = mysqli_fetch_assoc($query)): ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($row['nama']); ?></td>
            <td><?= htmlspecialchars($row['nama_layanan']); ?></td>
            <td><?= $row['tanggal']; ?></td>
            <td><?= substr($row['jam'], 0, 5); ?></td>

            <td>
                <span class="badge 
                    <?php 
                        if ($row['status'] == 'pending') echo 'bg-secondary';
                        else if ($row['status'] == 'confirmed') echo 'bg-primary';
                        else if ($row['status'] == 'done') echo 'bg-success';
                        else if ($row['status'] == 'cancel') echo 'bg-danger';
                    ?>">
                    <?= ucfirst($row['status']); ?>
                </span>
            </td>

            <td>
                <form action="../../backend/update_status.php" method="POST" class="d-flex gap-1">
                    <input type="hidden" name="id_booking" value="<?= $row['id_booking']; ?>">

                    <select name="status" class="form-select form-select-sm">
                        <option value="pending"   <?= $row['status']=='pending'?'selected':''; ?>>Pending</option>
                        <option value="confirmed" <?= $row['status']=='confirmed'?'selected':''; ?>>Confirmed</option>
                        <option value="done"      <?= $row['status']=='done'?'selected':''; ?>>Done</option>
                        <option value="cancel"    <?= $row['status']=='cancel'?'selected':''; ?>>Cancel</option>
                    </select>

                    <button type="submit" class="btn btn-sm btn-success">Simpan</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>


</body>
</html>
