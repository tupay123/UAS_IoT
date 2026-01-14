<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Data - Smart Garden</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f0f2f5; padding: 20px; text-align: center; }
        .container { max-width: 900px; margin: auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        h2 { color: #00695c; margin-bottom: 20px; }
        .table thead { background-color: #009688; color: white; }
    </style>
</head>
<body>

    <div class="container">
        <h2>📜 Riwayat Data & Penyiraman</h2>
        
        <div class="table-responsive">
            <table class="table table-striped table-hover table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Waktu (Tanggal & Jam)</th>
                        <th>Kelembaban (%)</th>
                        <th>pH Tanah</th>
                        <th>Status Pompa (Estimasi)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    include 'koneksi.php';
                    
                    // Ambil semua data diurutkan dari yang paling baru
                    $query = mysqli_query($koneksi, "SELECT * FROM tb_monitoring ORDER BY id DESC LIMIT 50");
                    
                    $no = 1;
                    while($row = mysqli_fetch_array($query)){
                        // Logika sederhana: Kalau tanah < 50%, berarti saat itu Pompa NYALA   
                        $status_pompa = ($row['soil'] < 50) ? "<span class='badge bg-primary'>MENYIRAM</span>" : "<span class='badge bg-secondary'>MATI</span>";
                        
                        echo "<tr>";
                        echo "<td>" . $no++ . "</td>";
                        echo "<td>" . $row['waktu'] . "</td>";
                        echo "<td>" . $row['soil'] . "%</td>";
                        echo "<td>" . number_format($row['ph'], 1) . "</td>";
                        echo "<td>" . $status_pompa . "</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <br>
        <a href="index.php" class="btn btn-success">🏠 KEMBALI KE DASHBOARD</a>
        <a href="grafik.php" class="btn btn-danger">📈 LIHAT GRAFIK</a>
    </div>

</body>
</html>