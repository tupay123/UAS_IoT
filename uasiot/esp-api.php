<?php
include 'koneksi.php';

// 1. TERIMA DATA DARI ESP32
if (isset($_GET['soil']) && isset($_GET['ph'])) {
    $soil = $_GET['soil'];
    $ph   = $_GET['ph'];

    // Simpan ke riwayat database
    mysqli_query($koneksi, "INSERT INTO tb_monitoring (soil, ph) VALUES ('$soil', '$ph')");
}

// 2. BACA MODE DARI DATABASE (Buat balesan ke ESP32)
$result = mysqli_query($koneksi, "SELECT * FROM tb_kontrol WHERE id=1");
$data   = mysqli_fetch_assoc($result);

// Balas ke ESP32 dengan format sederhana: "MODE#STATUS"
// Contoh output: "AUTO" atau "MANUAL_ON" atau "MANUAL_OFF"
if ($data['mode'] == 'AUTO') {
    echo "AUTO";
} else {
    // Kalau Manual, kirim perintah sesuai tombol (ON/OFF)
    echo "MANUAL_" . $data['pump_status']; 
}
?>