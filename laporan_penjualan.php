<?php 
include "koneksi.php"; 

$bln_nama = ["Januari","Februari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember"];

$bulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');

// 1. Query Produk Terlaris (Penjualan Produk Tertinggi secara Qty)
$query_top_produk = mysqli_query($conn, "
    SELECT pr.nama_produk, SUM(dp.jumlah) as total_qty
    FROM detail_penjualan dp
    JOIN penjualan_produk pj ON dp.id_penjualan = pj.id_penjualan
    JOIN produk pr ON dp.id_produk = pr.id_produk
    WHERE MONTH(pj.tgl_jual) = '$bulan' AND YEAR(pj.tgl_jual) = '$tahun'
    GROUP BY pr.id_produk
    ORDER BY total_qty DESC LIMIT 1
");
$top_produk = mysqli_fetch_assoc($query_top_produk);

// 2. Query Data Penjualan Per Pelanggan (Untuk Tabel & Grafik)
$query_sales = "
    SELECT pl.nama_pelanggan,
           SUM(dp.jumlah) AS total_qty,
           SUM(dp.sub_total) AS total_rp
    FROM penjualan_produk pj
    JOIN pelanggan pl ON pj.id_pelanggan = pl.id_pelanggan
    JOIN detail_penjualan dp ON pj.id_penjualan = dp.id_penjualan
    WHERE MONTH(pj.tgl_jual) = '$bulan' AND YEAR(pj.tgl_jual) = '$tahun'
    GROUP BY pl.id_pelanggan
    ORDER BY total_rp DESC
";

$exec = mysqli_query($conn, $query_sales);
$sales_data = [];
$labels = [];
$chart_val = [];

while ($row = mysqli_fetch_assoc($exec)) {
    $sales_data[] = $row;
    $labels[] = $row['nama_pelanggan'];
    $chart_val[] = $row['total_rp'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan - Airin Klinik</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { background-color: #fff5f8; font-family: 'Segoe UI', sans-serif; }
        .card { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(255, 20, 147, 0.1); }
        .card-header { background: #ff1493; color: white; border-radius: 20px 20px 0 0 !important; font-weight: bold; border: none; }
        .btn-pink { background: #ff1493; color: white; border-radius: 10px; font-weight: 600; border: none; }
        .btn-pink:hover { background: #c71585; color: white; }
        .back-link { color: #6c757d; text-decoration: none; font-weight: 500; }
        .back-link:hover { color: #ff1493; text-decoration: none; }
        
        /* Styling untuk Highlight Produk Tertinggi */
        .top-product-box {
            background: linear-gradient(45deg, #ff1493, #ff69b4);
            color: white;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 25px;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="mb-4">
        <a href="dashboard.php" class="back-link">
            <i class="fas fa-arrow-left mr-1"></i> Kembali ke Dashboard
        </a>
    </div>

    <div class="card">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h5 class="m-0"><i class="fas fa-file-invoice-dollar mr-2"></i> Laporan Penjualan</h5>
            <span class="badge badge-light px-3 py-2" style="border-radius: 10px; color: #ff1493;">
                Periode: <?= $bln_nama[$bulan-1] ?> <?= $tahun ?>
            </span>
        </div>
        
        <div class="card-body p-4">
            <form method="GET" class="row mb-4 justify-content-center">
                <div class="col-md-3 mb-2">
                    <select name="bulan" class="form-control border-0 shadow-sm">
                        <?php foreach($bln_nama as $index => $nama): ?>
                            <option value="<?= $index+1 ?>" <?= ($index+1 == $bulan) ? 'selected' : '' ?>><?= $nama ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2 mb-2">
                    <input type="number" name="tahun" class="form-control border-0 shadow-sm" value="<?= $tahun ?>">
                </div>
                <div class="col-md-2 mb-2">
                    <button type="submit" class="btn btn-pink btn-block">Filter</button>
                </div>
            </form>

            <?php if(empty($sales_data)): ?>
                <div class="text-center py-5">
                    <p class="text-muted">Tidak ada data transaksi pada periode ini.</p>
                </div>
            <?php else: ?>
                
                <?php if($top_produk): ?>
                <div class="top-product-box shadow-sm">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <i class="fas fa-crown fa-3x"></i>
                        </div>
                        <div class="col">
                            <h6 class="mb-1 text-uppercase">Produk Terlaris Bulan Ini</h6>
                            <h3 class="mb-0 font-weight-bold"><?= $top_produk['nama_produk'] ?></h3>
                        </div>
                        <div class="col-auto text-right">
                            <h2 class="mb-0"><?= $top_produk['total_qty'] ?></h2>
                            <small>Unit Terjual</small>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <div class="row mt-4">
                    <div class="col-lg-5 text-center">
                        <h6 class="font-weight-bold text-muted mb-3">Distribusi Penjualan (Rp)</h6>
                        <div style="height: 250px;">
                            <canvas id="chartSales"></canvas>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <table class="table table-hover mt-3">
                            <thead class="text-secondary">
                                <tr>
                                    <th>Pelanggan</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-right">Total Belanja</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($sales_data as $row): ?>
                                <tr>
                                    <td><b class="text-dark"><?= $row['nama_pelanggan'] ?></b></td>
                                    <td class="text-center"><?= $row['total_qty'] ?></td>
                                    <td class="text-right text-danger font-weight-bold">
                                        Rp <?= number_format($row['total_rp'], 0, ',', '.') ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    const ctx = document.getElementById('chartSales').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: <?= json_encode($labels); ?>,
            datasets: [{
                data: <?= json_encode($chart_val); ?>,
                backgroundColor: ['#ff1493', '#ff69b4', '#ffb6c1', '#db7093', '#c71585'],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: { legend: { display: false } }
        }
    });
</script>

</body>
</html>