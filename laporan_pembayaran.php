<?php 
include "koneksi.php"; 

$bln_nama = ["Januari","Februari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember"];

$bulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');

// 1. Mencari Metode Pembayaran Paling Banyak Digunakan
$query_top_metode = mysqli_query($conn, "
    SELECT jenis_pembayaran, COUNT(*) as total_penggunaan, SUM(jumlah_dibayar) as total_nominal
    FROM pembayaran 
    WHERE MONTH(tanggal_pembayaran) = '$bulan' AND YEAR(tanggal_pembayaran) = '$tahun'
    GROUP BY jenis_pembayaran
    ORDER BY total_penggunaan DESC LIMIT 1
");
$top_metode = mysqli_fetch_assoc($query_top_metode);

// 2. Data Statistik Ringkasan
$query_stats = mysqli_query($conn, "
    SELECT COUNT(id_pembayaran) as total_trx, SUM(jumlah_dibayar) as total_uang
    FROM pembayaran 
    WHERE MONTH(tanggal_pembayaran) = '$bulan' AND YEAR(tanggal_pembayaran) = '$tahun'
");
$stats = mysqli_fetch_assoc($query_stats);

// 3. Query Grafik (Metode Pembayaran: Tunai, QRIS, Kartu)
$query_metode = mysqli_query($conn, "
    SELECT jenis_pembayaran, SUM(jumlah_dibayar) as nominal 
    FROM pembayaran 
    WHERE MONTH(tanggal_pembayaran) = '$bulan' AND YEAR(tanggal_pembayaran) = '$tahun'
    GROUP BY jenis_pembayaran
");
$labels = [];
$chart_val = [];
while($m = mysqli_fetch_assoc($query_metode)){
    $labels[] = $m['jenis_pembayaran'];
    $chart_val[] = $m['nominal'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Laporan Pembayaran Bulanan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { background-color: #fff5f8; font-family: 'Segoe UI', sans-serif; }
        .card { border: none; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .pink-gradient { background: linear-gradient(45deg, #ff1493, #ff69b4); color: white; }
        .stat-card { transition: transform 0.3s; }
        .stat-card:hover { transform: translateY(-5px); }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="font-weight-bold" style="color: #ff1493;">Analisis Pembayaran</h3>
            <p class="text-muted">Periode: <?= $bln_nama[$bulan-1] ?> <?= $tahun ?></p>
        </div>
        <a href="dashboard.php" class="btn btn-outline-secondary shadow-sm">
            <i class="fas fa-arrow-left mr-2"></i> Kembali ke Dashboard
        </a>
    </div>

    <div class="card p-3 mb-4 shadow-sm border-0">
        <form method="GET" class="form-inline">
            <select name="bulan" class="form-control mr-2">
                <?php foreach($bln_nama as $i => $nama): ?>
                    <option value="<?= $i+1 ?>" <?= ($i+1 == $bulan) ? 'selected' : '' ?>><?= $nama ?></option>
                <?php endforeach; ?>
            </select>
            <select name="tahun" class="form-control mr-2">
                <?php for($t=2024; $t<=2026; $t++): ?>
                    <option value="<?= $t ?>" <?= ($t == $tahun) ? 'selected' : '' ?>><?= $t ?></option>
                <?php endfor; ?>
            </select>
            <button type="submit" class="btn text-white px-4" style="background-color: #ff1493;">Filter</button>
        </form>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card pink-gradient h-100 stat-card">
                <div class="card-body text-center d-flex flex-column justify-content-center">
                    <h6>Metode Terbanyak Bulan Ini</h6>
                    <?php if($top_metode): ?>
                        <h2 class="font-weight-bold"><?= strtoupper($top_metode['jenis_pembayaran']) ?></h2>
                        <hr class="bg-white">
                        <p class="mb-0">Digunakan sebanyak <b><?= $top_metode['total_penggunaan'] ?>x</b></p>
                        <small>Total: Rp <?= number_format($top_metode['total_nominal'], 0, ',', '.') ?></small>
                    <?php else: ?>
                        <h2 class="font-weight-bold">-</h2>
                        <p>Belum ada transaksi</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card bg-white h-100 stat-card border-left border-info" style="border-width: 5px !important;">
                <div class="card-body text-center d-flex flex-column justify-content-center">
                    <h6 class="text-muted">Total Dana Diterima</h6>
                    <h2 class="font-weight-bold text-info">Rp <?= number_format($stats['total_uang'] ?? 0, 0, ',', '.') ?></h2>
                    <p class="mb-0 text-muted">Dari <?= $stats['total_trx'] ?? 0 ?> Transaksi</p>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card bg-white h-100 stat-card">
                <div class="card-body">
                    <h6 class="text-muted text-center mb-3">Persentase Nominal</h6>
                    <div style="height: 180px;">
                        <canvas id="chartMetode"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



<script>
    const ctx = document.getElementById('chartMetode').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: <?= json_encode($labels); ?>,
            datasets: [{
                data: <?= json_encode($chart_val); ?>,
                backgroundColor: ['#ff1493', '#00cfd5', '#ffcd56'],
                borderWidth: 5,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { 
                legend: { position: 'bottom', labels: { boxWidth: 12, padding: 15 } }
            },
            cutout: '70%'
        }
    });
</script>

</body>
</html>