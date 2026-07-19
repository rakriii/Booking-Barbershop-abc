<?php
include "koneksi.php";

$id_booking = $_POST['id_booking'];
$status = $_POST['status'];

mysqli_query($koneksi, "
    UPDATE data_booking
    SET status = '$status'
    WHERE id_booking = $id_booking
");

echo "<script>
        alert('Status berhasil diperbarui');
        window.location='/semester6/frontend/admin/antrian.php';
      </script>";
?>
