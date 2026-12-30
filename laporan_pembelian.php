<?php
include 'koneksi.php';

// 1. Query Produk yang paling banyak dibeli
$query_produk = "SELECT p.nama_produk, SUM(dp.jumlah) as total_qty, SUM(dp.sub_total) as total_biaya 
                 FROM detail_pembelian dp
                 JOIN produk p ON dp.id_produk = p.id_produk
                 GROUP BY dp.id_produk
                 ORDER BY total_qty DESC LIMIT 5";
$result_produk = mysqli_query($conn, $query_produk);

// 2. Query Vendor yang paling banyak menyuplai
$query_vendor = "SELECT v.nama as nama_vendor, COUNT(pb.id_pembelian) as frekuensi, SUM(pb.total_beli) as total_nilai
                 FROM pembelian_produk pb
                 JOIN vendor v ON pb.kode_vendor = v.kode_vendor
                 GROUP BY pb.kode_vendor
                 ORDER BY frekuensi DESC LIMIT 5";
$result_vendor = mysqli_query($conn, $query_vendor);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Analisis Pembelian - Airin Klinik</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { background-color: #fff5f8; font-family: 'Segoe UI', sans-serif; }
        .card { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(255, 20, 147, 0.1); margin-bottom: 30px; }
        .card-header { background: #ff1493; color: white; border-radius: 20px 20px 0 0 !important; font-weight: bold; padding: 15px 25px; }
        .table thead th { border: none; color: #ff1493; text-transform: uppercase; font-size: 0.85rem; }
        .badge-pink { background: #fff0f5; color: #ff1493; font-weight: bold; border: 1px solid #ffb6c1; }
        .text-pink { color: #ff1493; }
        .highlight-row { background-color: #fff0f5; font-weight: bold; }
        
        /* Mencegah tombol muncul saat diprint */
        @media print {
            .no-print { display: none !important; }
            .container { width: 100%; max-width: 100%; }
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="no-print mb-4">
        <a href="dashboard.php" class="text-pink font-weight-bold text-decoration-none">
            <i class="fas fa-chevron-left"></i> Kembali ke Dashboard
        </a>
    </div>

    <div class="text-center mb-5">
        <h2 class="text-pink font-weight-bold">LAPORAN ANALISIS PEMBELIAN</h2>
        <p class="text-muted">Ringkasan Statistik Stok dan Penyuplai Airin Klinik</p>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-box-open mr-2"></i> 5 Produk Terbanyak Dibeli
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Nama Produk</th>
                                    <th class="text-center">Total Qty</th>
                                    <th class="text-right">Total Biaya</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $no = 1;
                                while($row = mysqli_fetch_assoc($result_produk)): 
                                    $class = ($no == 1) ? 'highlight-row' : '';
                                ?>
                                <tr class="<?= $class ?>">
                                    <td>
                                        <?php if($no == 1) echo '<i class="fas fa-crown text-warning mr-1"></i>'; ?>
                                        <?= $row['nama_produk'] ?>
                                    </td>
                                    <td class="text-center"><span class="badge badge-pill badge-pink"><?= number_format($row['total_qty'],0,',','.') ?></span></td>
                                    <td class="text-right text-muted small">Rp <?= number_format($row['total_biaya'],0,',','.') ?></td>
                                </tr>
                                <?php $no++; endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card">
                <div class="card-header" style="background: #db7093;">
                    <i class="fas fa-truck-loading mr-2"></i> 5 Vendor Penyuplai Teraktif
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Nama Vendor</th>
                                    <th class="text-center">Jml Transaksi</th>
                                    <th class="text-right">Total Tagihan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $no = 1;
                                while($row = mysqli_fetch_assoc($result_vendor)): 
                                    $class = ($no == 1) ? 'highlight-row' : '';
                                ?>
                                <tr class="<?= $class ?>">
                                    <td><?= $row['nama_vendor'] ?></td>
                                    <td class="text-center"><span class="badge badge-pill badge-secondary"><?= $row['frekuensi'] ?>x</span></td>
                                    <td class="text-right text-muted small">Rp <?= number_format($row['total_nilai'],0,',','.') ?></td>
                                </tr>
                                <?php $no++; endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center mt-4 no-print">
        <button onclick="window.print()" class="btn btn-pink btn-sm rounded-pill px-4 shadow-sm">
            <i class="fas fa-print mr-1"></i> Cetak Laporan
        </button>
    </div>
</div>

</body>
</html>