<?php
include 'koneksi.php';

$mode = $_GET['mode'];
$status = isset($_GET['status']) ? $_GET['status'] : 'MATI'; // Default Mati kalau Auto

mysqli_query($koneksi, "UPDATE tb_kontrol SET mode='$mode', pump_status='$status' WHERE id=1");

header("Location: index.php"); // Kembali ke dashboard
?>