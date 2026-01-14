<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grafik & Riwayat Data</title>
    <meta http-equiv="refresh" content="10">
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        /* TEMA PRO (Sama seperti Dashboard) */
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            background-attachment: fixed;
            color: #fff; margin: 0; padding: 20px;
        }

        .container { max-width: 1000px; margin: 0 auto; }
        
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .btn-back {
            text-decoration: none; color: white; background: rgba(255,255,255,0.1);
            padding: 10px 20px; border-radius: 10px; font-weight: bold; transition: 0.3s;
        }
        .btn-back:hover { background: rgba(255,255,255,0.2); }

        .card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 20px; padding: 20px;
            margin-bottom: 25px; /* Jarak antar kartu */
        }

        /* TABEL RIWAYAT */
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 12px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        th { background: rgba(0, 255, 136, 0.2); color: #00ff88; }
        tr:hover { background: rgba(255,255,255,0.05); }

        /* TOMBOL HAPUS */
        .btn-reset {
            background: #ff4757; color: white; border: none; padding: 10px 15px;
            border-radius: 8px; cursor: pointer; font-weight: bold;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="header">
            <a href="index.php" class="btn-back"><i class="fa-solid fa-arrow-left"></i> KEMBALI</a>
            <h2 style="margin:0;">GRAFIK & RIWAYAT</h2>
        </div>

        <?php
        include 'koneksi.php';

        // Logic Hapus
        if(isset($_POST['reset'])) {
            mysqli_query($koneksi, "TRUNCATE TABLE tb_monitoring");
            echo "<script>window.location='grafik.php';</script>";
        }

        // AMBIL DATA DATABASE (10 Terakhir)
        $q_data = mysqli_query($koneksi, "SELECT * FROM tb_monitoring ORDER BY id DESC LIMIT 10");
        
        // Tampung data ke array dulu agar bisa dipakai berkali-kali (Tabel & Grafik)
        $data_list = [];
        while($row = mysqli_fetch_assoc($q_data)) {
            $data_list[] = $row;
        }

        // Siapkan Array untuk JS Grafik (Perlu di-reverse agar urutan waktu kiri->kanan)
        $labels = []; 
        $dataSoil = [];
        $dataPh = [];

        $reversed_data = array_reverse($data_list);
        
        foreach($reversed_data as $d) {
            $jam = substr($d['waktu'], 11, 5); // Ambil Jam:Menit saja
            $labels[] = '"' . $jam . '"';
            $dataSoil[] = $d['soil'];
            $dataPh[] = $d['ph'];
        }
        ?>

        <div class="card">
            <h3 style="margin-top:0; border-bottom:1px solid rgba(255,255,255,0.1); padding-bottom:10px; color:#00ff88;">
                <i class="fa-solid fa-droplet"></i> GRAFIK KELEMBAPAN TANAH (%)
            </h3>
            <div style="height: 300px;">
                <canvas id="soilChart"></canvas>
            </div>
        </div>

        <div class="card">
            <h3 style="margin-top:0; border-bottom:1px solid rgba(255,255,255,0.1); padding-bottom:10px; color:#00d2ff;">
                <i class="fa-solid fa-flask"></i> GRAFIK PH TANAH
            </h3>
            <div style="height: 300px;">
                <canvas id="phChart"></canvas>
            </div>
        </div>

        <div class="card">
            <div style="display:flex; justify-content:space-between; align-items:center;">
                <h3 style="margin:0;"><i class="fa-solid fa-list"></i> RIWAYAT DATA (10 Terakhir)</h3>
                <form method="POST" onsubmit="return confirm('Hapus SEMUA riwayat data?');">
                    <button type="submit" name="reset" class="btn-reset"><i class="fa-solid fa-trash"></i> HAPUS SEMUA</button>
                </form>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>WAKTU</th>
                        <th>KELEMBAPAN</th>
                        <th>PH TANAH</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Loop tabel dari array data_list (urutan DESC / terbaru diatas)
                    foreach($data_list as $row) {
                        echo "<tr>";
                        echo "<td>" . $row['waktu'] . "</td>";
                        echo "<td>" . $row['soil'] . "%</td>";
                        echo "<td>" . $row['ph'] . "</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // --- KONFIGURASI UMUM ---
        const commonOptions = {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { grid: { color: 'rgba(255,255,255,0.1)' }, ticks: { color: '#fff' }, beginAtZero: true },
                x: { grid: { display: false }, ticks: { color: '#fff' } }
            }
        };

        // --- 1. CHART SOIL (HIJAU) ---
        const ctxSoil = document.getElementById('soilChart').getContext('2d');
        const gradSoil = ctxSoil.createLinearGradient(0, 0, 0, 400);
        gradSoil.addColorStop(0, 'rgba(0, 255, 136, 0.5)');
        gradSoil.addColorStop(1, 'rgba(0, 255, 136, 0)');

        new Chart(ctxSoil, {
            type: 'line',
            data: {
                labels: [<?php echo implode(",", $labels); ?>],
                datasets: [{
                    label: 'Kelembapan (%)',
                    data: [<?php echo implode(",", $dataSoil); ?>],
                    borderColor: '#00ff88',
                    backgroundColor: gradSoil,
                    borderWidth: 2,
                    pointBackgroundColor: '#fff',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                ...commonOptions,
                scales: {
                    ...commonOptions.scales,
                    y: { ...commonOptions.scales.y, max: 100 } // Max 100%
                }
            }
        });

        // --- 2. CHART PH (BIRU) ---
        const ctxPh = document.getElementById('phChart').getContext('2d');
        const gradPh = ctxPh.createLinearGradient(0, 0, 0, 400);
        gradPh.addColorStop(0, 'rgba(0, 210, 255, 0.5)');
        gradPh.addColorStop(1, 'rgba(0, 210, 255, 0)');

        new Chart(ctxPh, {
            type: 'line',
            data: {
                labels: [<?php echo implode(",", $labels); ?>],
                datasets: [{
                    label: 'pH Tanah',
                    data: [<?php echo implode(",", $dataPh); ?>],
                    borderColor: '#00d2ff',
                    backgroundColor: gradPh,
                    borderWidth: 2,
                    pointBackgroundColor: '#fff',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                ...commonOptions,
                scales: {
                    ...commonOptions.scales,
                    y: { ...commonOptions.scales.y, max: 14 } // Max pH 14
                }
            }
        });
    </script>
</body>
</html>