<?php 
include "koneksi.php"; 

// 1. Inisialisasi Data Periode
$bulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');
$nama_bulan = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];

// 2. Query Data dengan Join yang Tepat
$query = mysqli_query($conn, "
    SELECT p.nama_produk, SUM(dr.jumlah) as total_qty, SUM(dr.subtotal) as total_rp
    FROM retur r
    JOIN detail_retur dr ON r.id_retur = dr.id_retur
    JOIN produk p ON dr.id_produk = p.id_produk
    WHERE MONTH(r.tgl_retur) = '$bulan' AND YEAR(r.tgl_retur) = '$tahun'
    GROUP BY p.id_produk
    ORDER BY total_qty DESC
");

$labels = [];
$data_qty = [];
$tabel_data = [];
$grand_total = 0;

while($row = mysqli_fetch_assoc($query)) {
    $labels[] = $row['nama_produk'];
    $data_qty[] = $row['total_qty'];
    $tabel_data[] = $row;
    $grand_total += $row['total_rp'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Retur Produk - Airin Klinik</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { background-color: #fff5f7; font-family: 'Segoe UI', sans-serif; }
        .container { margin-top: 40px; margin-bottom: 60px; }
        
        /* Card Styling */
        .card-custom { 
            border-radius: 20px; 
            border: none; 
            box-shadow: 0 10px 30px rgba(233, 30, 99, 0.1); 
            background: white;
            overflow: hidden;
        }
        .header-gradient { 
            background: linear-gradient(45deg, #e91e63, #ff80ab); 
            color: white; 
            padding: 25px; 
            text-align: center;
        }

        /* Filter Section */
        .filter-section { background: #fff; padding: 20px; border-bottom: 1px solid #ffe4ec; }
        .form-control { border-radius: 10px; border: 1px solid #ffc1d3; }
        .btn-pink { background-color: #e91e63; color: white; border-radius: 10px; font-weight: 600; padding: 8px 25px; transition: 0.3s; border: none; }
        .btn-pink:hover { background-color: #c2185b; color: white; transform: translateY(-2px); }
        .btn-outline-pink { border: 1.5px solid #e91e63; color: #e91e63; border-radius: 10px; font-weight: 600; }
        .btn-outline-pink:hover { background-color: #e91e63; color: white; }

        /* Table Styling */
        .table-pink thead { background-color: #fff0f5; color: #e91e63; border-bottom: 2px solid #e91e63; }
        .table-pink td { vertical-align: middle; }
        .total-row { background-color: #fff0f5; font-weight: bold; font-size: 1.1rem; color: #e91e63; }

        /* Chart Canvas */
        #chartRetur { max-height: 400px; padding: 10px; }

        @media print { 
            .no-print, .btn-back { display: none !important; } 
            body { background: white; }
            .card-custom { box-shadow: none; border: 1px solid #eee; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="mb-3 btn-back no-print">
        <a href="dashboard.php" class="text-secondary" style="text-decoration: none;">
            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>

    <div class="card card-custom">
        <div class="header-gradient">
            <h3 class="font-weight-bold mb-1"><i class="fas fa-chart-line mr-2"></i> Laporan Analisis Retur Produk</h3>
            <p class="mb-0 opacity-8">Periode: <?= $nama_bulan[(int)$bulan-1] ?> <?= $tahun ?></p>
        </div>

        <div class="filter-section no-print">
            <form method="GET" class="form-row align-items-center justify-content-center">
                <div class="col-auto"><span class="font-weight-bold text-muted">Filter Periode:</span></div>
                <div class="col-md-3">
                    <select name="bulan" class="form-control">
                        <?php foreach($nama_bulan as $key => $val): ?>
                            <?php $m = str_pad($key + 1, 2, "0", STR_PAD_LEFT); ?>
                            <option value="<?= $m ?>" <?= ($m == $bulan) ? "selected" : "" ?>><?= $val ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="tahun" class="form-control">
                        <?php 
                        $now = date('Y');
                        for($i = $now; $i >= $now-3; $i--): ?>
                            <option value="<?= $i ?>" <?= ($i == $tahun) ? "selected" : "" ?>><?= $i ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-pink shadow-sm"> Tampilkan </button>
                    <button type="button" onclick="window.print()" class="btn btn-outline-pink ml-2"><i class="fas fa-print"></i></button>
                </div>
            </form>
        </div>

        <div class="card-body p-4">
            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="p-3 border rounded shadow-sm bg-light" style="border-radius: 15px !important;">
                        <h6 class="text-center font-weight-bold mb-4" style="color:#e91e63;">
                            <i class="fas fa-poll-h mr-1"></i> Perbandingan Frekuensi Retur
                        </h6>
                        <canvas id="chartRetur"></canvas>
                    </div>
                </div>

                <div class="col-lg-6">
                    <h6 class="font-weight-bold mb-3" style="color:#e91e63;"><i class="fas fa-table mr-1"></i> Detail Rincian Produk</h6>
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered table-pink shadow-sm bg-white">
                            <thead class="text-center">
                                <tr>
                                    <th>Nama Produk</th>
                                    <th width="100">Qty</th>
                                    <th width="150">Total (Rp)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($tabel_data)): ?>
                                    <tr><td colspan="3" class="text-center text-muted py-5">Belum ada data retur untuk periode ini.</td></tr>
                                <?php else: ?>
                                    <?php foreach($tabel_data as $td): ?>
                                    <tr>
                                        <td class="font-weight-bold"><?= $td['nama_produk']; ?></td>
                                        <td class="text-center"><span class="badge badge-pill badge-secondary"><?= $td['total_qty']; ?> Pcs</span></td>
                                        <td class="text-right font-weight-bold"><?= number_format($td['total_rp'], 0, ',', '.'); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                            <tfoot>
                                <tr class="total-row">
                                    <td colspan="2" class="text-right">GRAND TOTAL</td>
                                    <td class="text-right">Rp <?= number_format($grand_total, 0, ',', '.'); ?></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <div class="alert alert-info py-2" style="border-radius: 10px; font-size: 0.85rem;">
                        <i class="fas fa-info-circle mr-1"></i> Data di atas adalah rekapan retur produk yang telah divalidasi oleh admin.
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="text-center mt-4 text-muted small">
        © 2025 Airin Klinik Beauty Management System
    </div>
</div>

<script>
    const ctx = document.getElementById('chartRetur').getContext('2d');
    
    // Gradient Background
    let gradient = ctx.createLinearGradient(0, 0, 400, 0);
    gradient.addColorStop(0, '#f48fb1');
    gradient.addColorStop(1, '#e91e63');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($labels); ?>,
            datasets: [{
                label: 'Jumlah Produk Diretur',
                data: <?php echo json_encode($data_qty); ?>,
                backgroundColor: gradient,
                borderColor: '#c2185b',
                borderWidth: 1,
                borderRadius: 8,
                barThickness: 25
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: { 
                    beginAtZero: true, 
                    ticks: { stepSize: 1, color: '#e91e63' },
                    grid: { display: false }
                },
                y: {
                    ticks: { font: { weight: 'bold' } },
                    grid: { color: '#f0f0f0' }
                }
            },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#e91e63',
                    titleFont: { size: 14 },
                    padding: 12
                }
            }
        }
    });
</script>

</body>
</html>