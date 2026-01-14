<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Garden Dashboard</title>
    <meta http-equiv="refresh" content="5"> 
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* --- STYLE DASAR (SAMA SEPERTI PRO) --- */
        :root {
            --primary-color: #00ff88;
            --bg-gradient: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            --card-bg: rgba(255, 255, 255, 0.05);
            --text-color: #ffffff;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: var(--bg-gradient);
            background-attachment: fixed;
            color: var(--text-color);
            margin: 0; padding: 20px;
            min-height: 100vh;
        }
        .header-area { text-align: center; margin-bottom: 30px; }
        .dashboard-title {
            font-weight: 800; font-size: 28px;
            background: -webkit-linear-gradient(#00ff88, #00b09b);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            margin: 0;
        }

        /* --- GRID LAYOUT --- */
        .container {
            display: grid;
            grid-template-columns: repeat(2, 1fr); /* 2 Kolom */
            gap: 20px;
            max-width: 800px; /* Lebih kecil karena tanpa grafik */
            margin: 0 auto;
        }

        /* --- KARTU --- */
        .card {
            background: var(--card-bg);
            backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 20px; padding: 20px;
            text-align: center;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.3);
        }
        .card-header {
            font-size: 12px; letter-spacing: 1.5px; opacity: 0.8; margin-bottom: 15px;
            border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 10px;
        }

        /* --- GAUGE (LINGKARAN) --- */
        .circular-chart { display: block; margin: 0 auto; max-width: 80%; max-height: 250px; }
        .circle-bg { fill: none; stroke: rgba(255,255,255,0.1); stroke-width: 2.5; }
        .circle-fill { 
            fill: none; stroke-width: 2.8; stroke-linecap: round; 
            transition: stroke-dasharray 1s ease;
            filter: drop-shadow(0 0 4px var(--primary-color));
        }
        .percentage { fill: #fff; font-weight: bold; font-size: 0.5em; text-anchor: middle; }

        /* --- TOMBOL NAVIGASI BESAR --- */
        .nav-btn {
            display: flex; align-items: center; justify-content: center; gap: 10px;
            background: linear-gradient(45deg, #11998e, #38ef7d);
            color: white; text-decoration: none;
            padding: 15px; border-radius: 15px;
            font-weight: bold; font-size: 16px;
            margin-top: 10px; transition: 0.3s;
            box-shadow: 0 4px 15px rgba(56, 239, 125, 0.4);
            grid-column: span 2; /* Lebar Penuh */
        }
        .nav-btn:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(56, 239, 125, 0.6); }

        /* --- TOMBOL KONTROL --- */
        .btn-toggle {
            display: block; width: 100%; padding: 12px; margin: 5px 0;
            border-radius: 10px; text-decoration: none; color: white; font-weight: 600;
            background: rgba(255,255,255,0.1); transition: 0.3s;
        }
        .active-on { background: linear-gradient(90deg, #ff416c, #ff4b2b); }
        .active-auto { background: linear-gradient(90deg, #00b09b, #96c93d); color:black;}

        /* Responsive */
        @media (max-width: 600px) { .container { grid-template-columns: 1fr; } .nav-btn { grid-column: span 1; } }
    </style>
</head>
<body>

    <?php
    include 'koneksi.php';
    $sensor = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM tb_monitoring ORDER BY id DESC LIMIT 1"));
    $kontrol = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM tb_kontrol WHERE id=1"));
    
    $tanah = isset($sensor['soil']) ? $sensor['soil'] : 0;
    $ph    = isset($sensor['ph']) ? $sensor['ph'] : 0;
    
    // Warna Dinamis
    $color_soil = ($tanah < 50) ? "#ff4757" : "#00ff88"; 
    ?>

    <div class="header-area">
        <h1 class="dashboard-title">SMART GARDEN <i class="fa-solid fa-leaf"></i></h1>
        <div style="font-size:12px; opacity:0.7;">DASHBOARD MONITORING</div>
    </div>

    <div class="container">
        
        <div class="card">
            <div class="card-header"><i class="fa-solid fa-droplet"></i> KELEMBAPAN</div>
            <svg viewBox="0 0 36 36" class="circular-chart">
                <path class="circle-bg" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                <path class="circle-fill" stroke="<?php echo $color_soil; ?>" stroke-dasharray="<?php echo $tanah; ?>, 100" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" transform="rotate(-90 18 18)" />
                <text x="18" y="20.35" class="percentage"><?php echo $tanah; ?>%</text>
            </svg>
            <div style="margin-top:10px; font-weight:bold; color:<?php echo $color_soil; ?>">
                <?php echo ($tanah < 50) ? "KERING ⚠️" : "BASAH ✅"; ?>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><i class="fa-solid fa-flask"></i> PH TANAH</div>
            <svg viewBox="0 0 36 36" class="circular-chart">
                <path class="circle-bg" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                <path class="circle-fill" stroke="#00d2ff" stroke-dasharray="<?php echo ($ph/14)*100; ?>, 100" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" transform="rotate(-90 18 18)" />
                <text x="18" y="20.35" class="percentage"><?php echo number_format($ph, 1); ?></text>
            </svg>
            <div style="margin-top:10px; font-weight:bold; color:#00d2ff;">NETRAL</div>
        </div>

        <div class="card" style="grid-column: span 2;">
            <div class="card-header"><i class="fa-solid fa-gamepad"></i> KONTROL POMPA</div>
            <div style="display:flex; gap:10px;">
                <div style="flex:1;">
                    <?php if($kontrol['mode'] == 'AUTO'): ?>
                        <a href="update.php?mode=MANUAL&status=OFF" class="btn-toggle active-auto"><i class="fa-solid fa-robot"></i> AUTO</a>
                    <?php else: ?>
                        <a href="update.php?mode=AUTO" class="btn-toggle"><i class="fa-solid fa-hand"></i> MANUAL</a>
                    <?php endif; ?>
                </div>
                <div style="flex:1;">
                    <?php if($kontrol['mode'] == 'MANUAL'): ?>
                        <?php if($kontrol['pump_status'] == 'ON'): ?>
                            <a href="update.php?mode=MANUAL&status=OFF" class="btn-toggle active-on"><i class="fa-solid fa-power-off"></i> MATIKAN</a>
                        <?php else: ?>
                            <a href="update.php?mode=MANUAL&status=ON" class="btn-toggle"><i class="fa-solid fa-bolt"></i> NYALAKAN</a>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="btn-toggle" style="opacity:0.5;"><i class="fa-solid fa-lock"></i> AUTO</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <a href="grafik.php" class="nav-btn">
            <i class="fa-solid fa-chart-line"></i> LIHAT GRAFIK & RIWAYAT PENYIRAMAN
        </a>

    </div>
</body>
</html>