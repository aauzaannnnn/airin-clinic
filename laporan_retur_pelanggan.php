<?php 
include "koneksi.php"; 

// 1. PERBAIKAN: Definisikan array nama bulan di paling atas agar tidak error "Undefined Variable"
$bln_nama = ["Januari","Februari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember"];

// Ambil bulan & tahun dari URL atau gunakan default bulan/tahun sekarang
$bulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');

// 2. Query data retur pelanggan
$query_pelanggan = "
    SELECT pl.nama_pelanggan,
           SUM(dr.jumlah) AS total_qty,
           SUM(dr.subtotal) AS total_rp
    FROM retur r
    JOIN pelanggan pl ON r.id_pelanggan = pl.id_pelanggan
    JOIN detail_retur dr ON r.id_retur = dr.id_retur
    WHERE MONTH(r.tgl_retur) = '$bulan'
      AND YEAR(r.tgl_retur) = '$tahun'
    GROUP BY pl.id_pelanggan
    ORDER BY total_rp DESC
";

$exec = mysqli_query($conn, $query_pelanggan);
$pel_data = [];
$labels = [];
$chart_val = [];

if ($exec && mysqli_num_rows($exec) > 0) {
    while($row = mysqli_fetch_assoc($exec)) {
        $pel_data[] = $row;
        $labels[] = $row['nama_pelanggan'];
        $chart_val[] = (int)$row['total_rp'];
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Visual - Airin Klinik</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { background-color: #fff5f7; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #444; }
        .container { margin-top: 30px; margin-bottom: 50px; }
        
        /* Card & Header */
        .report-card { background: white; border-radius: 20px; border: none; box-shadow: 0 10px 30px rgba(255, 105, 180, 0.15); overflow: hidden; }
        .report-header { background: linear-gradient(135deg, #ff69b4 0%, #ffb6c1 100%); padding: 30px; color: white; text-align: center; }

        /* Filter Box */
        .filter-box { background: #ffffff; padding: 20px; border-bottom: 1px solid #ffe4e8; }
        .form-control { border-radius: 10px; border: 1px solid #ffd1dc; }
        .btn-pink { background: #ff1493; color: white; border-radius: 10px; font-weight: 600; padding: 0 20px; border: none; height: 38px; }
        .btn-pink:hover { background: #c71585; color: white; }

        /* Chart & Table Area */
        .chart-box { position: relative; height: 300px; width: 100%; }
        .custom-table { border: 1px solid #ffe4e8; border-radius: 10px; }
        .custom-table thead { background: #fff0f5; color: #d02090; }
        
        .rank-number { 
            width: 25px; height: 25px; background: #ffd1dc; color: #d02090; 
            display: inline-flex; align-items: center; justify-content: center; 
            border-radius: 50%; font-weight: bold; font-size: 0.75rem; 
        }

        @media print {
            .filter-box, .btn-back { display: none !important; }
            .report-card { box-shadow: none; border: 1px solid #ddd; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="mb-3 btn-back">
        <a href="dashboard.php" class="text-secondary" style="text-decoration: none;">
            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>

    <div class="report-card">
        <div class="report-header">
            <h2 class="font-weight-bold mb-1">DATA INSIGHT RETUR</h2>
            <p class="mb-0">Periode: <?= $bln_nama[(int)$bulan-1] ?> <?= $tahun ?></p>
        </div>

        <div class="filter-box">
            <form method="GET" class="form-row justify-content-center">
                <div class="col-md-3 mb-2">
                    <select name="bulan" class="form-control">
                        <?php foreach($bln_nama as $i=>$nama): ?>
                            <?php $v = str_pad($i+1,2,"0",STR_PAD_LEFT); ?>
                            <option value="<?= $v ?>" <?= ($v == $bulan) ? 'selected' : '' ?>><?= $nama ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2 mb-2">
                    <select name="tahun" class="form-control">
                        <?php for($y=date('Y'); $y>=date('Y')-5; $y--): ?>
                            <option value="<?= $y ?>" <?= ($y == $tahun) ? 'selected' : '' ?>><?= $y ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-auto">
                    <button type="submit" class="btn btn-pink shadow-sm"><i class="fas fa-search mr-1"></i> Tampilkan </button>
                    <button type="button" onclick="window.print()" class="btn btn-outline-secondary ml-2" style="border-radius: 10px;"><i class="fas fa-print"></i></button>
                </div>
            </form>
        </div>

        <div class="card-body p-4">
            <?php if(empty($pel_data)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-chart-bar fa-4x mb-3" style="color: #ffd1dc;"></i>
                    <h5 class="text-muted">Tidak ada data retur pada periode ini.</h5>
                </div>
            <?php else: ?>
                <div class="row">
                    <div class="col-lg-6 mb-4">
                        <div class="p-3 border rounded h-100 shadow-sm bg-light">
                            <h6 class="text-center font-weight-bold mb-4" style="color:#d02090;">Visualisasi Proporsi Nominal (Rp)</h6>
                            <div class="chart-box">
                                <canvas id="chartPelanggan"></canvas>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 mb-4">
                        <h6 class="font-weight-bold mb-3" style="color:#d02090;"><i class="fas fa-award mr-2"></i>Pelanggan Retur Terbanyak</h6>
                        <div class="table-responsive">
                            <table class="table table-hover custom-table bg-white">
                                <thead>
                                    <tr class="text-center">
                                        <th>Rank</th>
                                        <th class="text-left">Nama</th>
                                        <th>Qty</th>
                                        <th class="text-right">Total (Rp)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($pel_data as $index => $row): ?>
                                    <tr>
                                        <td class="text-center"><span class="rank-number"><?= $index+1 ?></span></td>
                                        <td class="font-weight-bold" style="font-size: 0.9rem;"><?= $row['nama_pelanggan'] ?></td>
                                        <td class="text-center"><span class="badge badge-light"><?= $row['total_qty'] ?></span></td>
                                        <td class="text-right font-weight-bold text-dark">
                                            <?= number_format($row['total_rp'],0,',','.') ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    const ctx = document.getElementById('chartPelanggan').getContext('2d');
    
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: <?= json_encode($labels); ?>,
            datasets: [{
                data: <?= json_encode($chart_val); ?>,
                backgroundColor: ['#ff1493', '#ff69b4', '#ffb6c1', '#db7093', '#c71585', '#ff85a2'],
                borderWidth: 2,
                borderColor: '#ffffff',
                hoverOffset: 15
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { usePointStyle: true, padding: 15, font: { size: 11 } }
                }
            }
        }
    });
</script>

</body>
</html>