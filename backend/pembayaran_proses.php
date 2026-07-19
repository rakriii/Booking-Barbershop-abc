<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['id_pengguna'])) {
    exit("Akses ditolak");
}

if (empty($_SESSION['checkout_meta']['transaction_ids']) || empty($_SESSION['checkout_data'])) {
    exit("Data checkout tidak valid");
}

$transaction_ids = $_SESSION['checkout_meta']['transaction_ids'];
$checkout_items  = $_SESSION['checkout_data'];
$metode_bayar    = $_POST['metode_bayar'] ?? '';

if (!in_array($metode_bayar, ['cash', 'transfer', 'ewallet'])) {
    exit("Metode pembayaran tidak valid");
}

$nama_file = null;

/* ===============================
   UPLOAD BUKTI (NON-CASH)
   =============================== */
if ($metode_bayar !== 'cash') {

    if (!isset($_FILES['bukti_pembayaran']) || $_FILES['bukti_pembayaran']['error'] !== 0) {
        exit("Bukti pembayaran wajib diupload");
    }

    $folder = __DIR__ . "/../frontend/uploads/bukti_pembayaran/";
    if (!is_dir($folder)) {
        mkdir($folder, 0775, true);
    }

    $ext = strtolower(pathinfo($_FILES['bukti_pembayaran']['name'], PATHINFO_EXTENSION));
    $nama_file = "bukti_" . time() . "_" . rand(1000,9999) . "." . $ext;

    if (!move_uploaded_file($_FILES['bukti_pembayaran']['tmp_name'], $folder . $nama_file)) {
        exit("Gagal menyimpan bukti pembayaran");
    }
}

mysqli_begin_transaction($koneksi);

try {

    /* ===============================
       KURANGI STOK (WAJIB, SEMUA METODE)
       =============================== */
    foreach ($checkout_items as $item) {
        $id_barang = (int)$item['id_barang'];
        $jumlah    = (int)$item['jumlah'];

        mysqli_query($koneksi, "
            UPDATE data_barang
            SET stok = stok - $jumlah
            WHERE id_barang = $id_barang
              AND stok >= $jumlah
        ");

        if (mysqli_affected_rows($koneksi) === 0) {
            throw new Exception("Stok tidak mencukupi untuk {$item['nama_barang']}");
        }
    }

    /* ===============================
       UPDATE TRANSAKSI
       =============================== */
    $ids = implode(',', array_map('intval', $transaction_ids));
    $status_bayar   = ($metode_bayar === 'cash') ? 'pending' : 'dibayar';
    $tanggal_bayar  = ($metode_bayar === 'cash') ? 'NULL' : 'NOW()';

    mysqli_query($koneksi, "
        UPDATE data_transaksi SET
            metode_bayar   = '$metode_bayar',
            bukti_bayar    = " . ($nama_file ? "'$nama_file'" : "NULL") . ",
            status_bayar   = '$status_bayar',
            tanggal_bayar  = $tanggal_bayar
        WHERE id_transaksi IN ($ids)
    ");

    mysqli_commit($koneksi);

    unset($_SESSION['checkout_data'], $_SESSION['checkout_meta']);

    header("Location: ../frontend/user/pengiriman.php");
    exit;

} catch (Exception $e) {
    mysqli_rollback($koneksi);
    exit("Gagal pembayaran: " . $e->getMessage());
}
