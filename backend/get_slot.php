<?php
header("Content-Type: application/json");
include "koneksi.php";

if (!isset($_GET['tanggal'])) {
    echo json_encode(["error" => "tanggal wajib"]);
    exit;
}

$tanggal = $_GET['tanggal'];

// Validasi tanggal agar tidak bisa booking mundur
$today = date("Y-m-d");
if ($tanggal < $today) {
    echo json_encode([
        "error" => "Tanggal tidak valid. Anda tidak dapat booking hari sebelumnya."
    ]);
    exit;
}

// slot dari jam 08.00 - 21.00
$slots = [];
for ($i = 8; $i <= 21; $i++) {
    $time = str_pad($i, 2, "0", STR_PAD_LEFT) . ":00";
    $slots[] = $time;
}

// Ambil booking yang sudah ada
$query = mysqli_query($koneksi, "SELECT jam FROM data_booking WHERE tanggal='$tanggal'");
$booked = [];

while ($row = mysqli_fetch_assoc($query)) {
    $booked[] = substr($row['jam'], 0, 5); // Format: 08:00
}

echo json_encode([
    "slots" => $slots,
    "booked" => $booked
]);
