<?php

session_start();
include "../../backend/koneksi.php";

// Cek apakah user sudah login
if (!isset($_SESSION['id_pengguna'])) {
    echo "<script>
            alert('Anda harus login terlebih dahulu!');
            window.location='login-proses.php';
          </script>";
    exit;
}

// Ambil id layanan dari URL (jika ada)
$id_layanan = isset($_GET['id']) ? intval($_GET['id']) : 0;
$layanan = null;

// Ambil detail layanan berdasarkan ID
if ($id_layanan > 0) {
    $query = mysqli_query($koneksi, "SELECT * FROM data_layanan WHERE id_layanan = $id_layanan");
    $layanan = mysqli_fetch_assoc($query);
}

// Ambil semua layanan untuk dropdown
$all_layanan = mysqli_query($koneksi, "SELECT * FROM data_layanan");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Booking - Barbershop</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap Online -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/style.css">

    <style>

/* CARD MONOKROM */
.card {
    border-radius: 20px !important;
    overflow: hidden;
    border: 1px solid #d1d1d1 !important;
    background: #ffffff;
}

/* Header monokrom elegan */
.card-header {
    padding: 18px 20px;
    font-weight: 700;
    font-size: 1.4rem;
    background: #111 !important;
    color: #fff !important;
}

/* Isi card clean */
.card-body {
    padding: 28px !important;
    background: #fafafa;
}

/* Label */
.form-label {
    font-weight: 600;
    color: #111;
}

/* Input */
.form-control, 
.form-select {
    border-radius: 12px;
    padding: 10px 14px;
    border: 1.5px solid #cfcfcf;
    background: #fff;
    transition: all 0.25s ease;
}

.form-control:focus,
.form-select:focus {
    border-color: #000;
    box-shadow: 0 0 0 4px rgba(0,0,0,0.15);
}

/* Tombol submit monokrom */
.btn-primary {
    background: #111 !important;
    border: none;
    padding: 12px;
    font-weight: 600;
    border-radius: 12px;
    transition: 0.25s;
}

.btn-primary:hover {
    transform: translateY(-2px);
    background: #000 !important;
    opacity: 0.9;
}

/* Slot container */
.slot-box {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(90px, 1fr));
    gap: 10px;
    margin-top: 10px;
}

/* Slot item */
.slot-item {
    padding: 10px 12px;
    background: #f1f1f1;
    border-radius: 12px;
    text-align: center;
    font-weight: 600;
    border: 1px solid #dcdcdc;
    cursor: pointer;
    transition: 0.25s;
    color: #111;
}

.slot-item:hover {
    background: #e5e5e5;
    border-color: #111;
}

/* Slot booked */
.slot-disabled {
    background: #e8e8e8;
    border-color: #b5b5b5;
    color: #777;
    cursor: not-allowed;
}

/* Slot selected */
.slot-selected {
    background: #111;
    color: white;
    border-color: #000;
}

/* Container padding */
.container {
    padding-top: 40px;
    padding-bottom: 40px;
}

</style>



</head>
<body class="d-flex flex-column min-vh-100">

    <!-- Navbar -->
    <?php include "../navbar.php"; ?>

    <main class="flex-grow-1 d-flex justify-content-center align-items-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-header bg-primary text-white text-center rounded-top-4">
                        <h3 class="mb-0">Form Booking</h3>
                    </div>
                    <div class="card-body p-4">
                        <form action="../../backend/booking-proses.php" method="POST">

                            <!-- Dropdown layanan -->
                            <div class="mb-3">
                                <label for="id_layanan" class="form-label">Pilih Layanan</label>
                                <select name="id_layanan" id="id_layanan" class="form-select" required>
                                    <option value="">-- Pilih Layanan --</option>
                                    <?php while ($row = mysqli_fetch_assoc($all_layanan)): ?>
                                        <option value="<?= $row['id_layanan']; ?>" 
                                            <?= ($layanan && $layanan['id_layanan'] == $row['id_layanan']) ? 'selected' : ''; ?>>
                                            <?= htmlspecialchars($row['nama_layanan']); ?> - Rp<?= number_format($row['harga'], 0, ',', '.'); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <!-- Tanggal booking -->
                            <div class="mb-3">
                                <label for="tanggal" class="form-label">Tanggal Booking</label>
                                <input type="date" name="tanggal" id="tanggal" class="form-control" required>
                            </div>

                            <!-- Jam booking -->
                            <div class="mb-3">
                                 <label class="form-label">Jam Booking</label>

                            <!-- Hidden input untuk mengirimkan jam ke backend -->
                                 <input type="hidden" name="jam" id="jam">

                            <!-- Tempat munculnya slot jam -->
                            <div id="slot-container" class="slot-box"></div>

                                 <small class="text-danger d-none" id="jam-error">Pilih salah satu jam!</small>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Konfirmasi Booking</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>


    <!-- Footer -->
    <?php include "../footer.php"; ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../../assets/js/script.js"></script>

    <script>
    const tanggalInput = document.getElementById("tanggal");
const jamInput = document.getElementById("jam");
const slotContainer = document.getElementById("slot-container");
const jamError = document.getElementById("jam-error");

tanggalInput.addEventListener("change", function () {
    const selectedDate = this.value;

    if (!selectedDate) return;

    fetch(`../../backend/get_slot.php?tanggal=${selectedDate}`)
        .then(res => res.json())
        .then(data => {
            slotContainer.innerHTML = "";
            jamInput.value = "";

            // Generate slot jam
            data.slots.forEach(slot => {
                const div = document.createElement("div");
                div.classList.add("slot-item");
                div.textContent = slot;

                // Jika sudah dibooking user lain
                if (data.booked.includes(slot)) {
                    div.classList.add("slot-disabled");
                } 
                else {
                    div.addEventListener("click", () => {

                        // Hapus selected sebelumnya
                        document.querySelectorAll(".slot-item").forEach(item => {
                            item.classList.remove("slot-selected");
                        });

                        // Pilih slot
                        div.classList.add("slot-selected");

                        // Input hidden untuk dikirim ke backend
                        jamInput.value = slot;

                        // Hilangkan error
                        jamError.classList.add("d-none");
                    });
                }

                slotContainer.appendChild(div);
            });
        });
});



    </script>


</body>
</html>
