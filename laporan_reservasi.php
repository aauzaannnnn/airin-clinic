<?php 
require 'koneksi.php'; 

// Ambil bulan dan tahun dari filter, jika tidak ada default ke bulan sekarang
$bulan_pilihan = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
$tahun_pilihan = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');

// Query untuk mendapatkan layanan terlaris berdasarkan periode bulan
$query_laris = "SELECT l.nama_layanan, COUNT(dl.id_layanan) as total_dipesan, l.harga
                FROM detail_layanan dl
                JOIN layanan l ON dl.id_layanan = l.id_layanan
                JOIN reservasi r ON dl.id_reservasi = r.id_reservasi
                WHERE MONTH(r.tgl_reservasi) = '$bulan_pilihan' 
                AND YEAR(r.tgl_reservasi) = '$tahun_pilihan'
                GROUP BY dl.id_layanan
                ORDER BY total_dipesan DESC";

$data_laporan = tampil($query_laris);

// Siapkan data untuk Grafik Chart.js
$label_layanan = [];
$jumlah_pesanan = [];
foreach($data_laporan as $row) {
    $label_layanan[] = $row['nama_layanan'];
    $jumlah_pesanan[] = $row['total_dipesan'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Reservasi - Airin Klinik</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { background-color: #fff0f5; font-family: 'Segoe UI', sans-serif; }
        .container { margin-top: 30px; padding-bottom: 50px; }
        .card { border: none; border-radius: 20px; box-shadow: 0 10px 25px rgba(255, 105, 180, 0.15); }
        .card-header { background: linear-gradient(135deg, #ff69b4, #ff1493); color: white; border-radius: 20px 20px 0 0 !important; text-align: center; }
        .pink-text { color: #ff1493; font-weight: bold; }
        .btn-pink { background-color: #ff69b4; color: white; border-radius: 10px; }
        .btn-pink:hover { background-color: #db7093; color: white; }
        .filter-box { background: white; padding: 20px; border-radius: 15px; margin-bottom: 20px; border: 1px solid #ffb6c1; }
        canvas { max-height: 400px; }
        
        /* CSS agar tombol dashboard dan print tidak ikut tercetak */
        @media print {
            .no-print, .btn-dashboard {
                display: none !important;
            }
            .card { box-shadow: none; border: 1px solid #eee; }
            body { background-color: white; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <div class="card-header p-4 position-relative">
            <h2 class="m-0">📊 Laporan & Grafik Reservasi</h2>
        </div>
        
        <div class="card-body p-4">
            <div class="filter-box no-print">
                <form method="GET" class="form-inline justify-content-center">
                    <a href="dashboard.php" class="btn btn-outline-danger mr-3" style="border-radius: 10px;">
                        <i class="fas fa-arrow-left"></i> kembali ke Dashboard
                    </a>

                    <label class="mr-2 pink-text">Pilih Periode:</label>
                    <select name="bulan" class="form-control mr-2">
                        <?php
                        $bulan = [
                            '01'=>'Januari', '02'=>'Februari', '03'=>'Maret', '04'=>'April', '05'=>'Mei', '06'=>'Juni',
                            '07'=>'Juli', '08'=>'Agustus', '09'=>'September', '10'=>'Oktober', '11'=>'November', '12'=>'Desember'
                        ];
                        foreach($bulan as $m => $name) {
                            $sel = ($m == $bulan_pilihan) ? 'selected' : '';
                            echo "<option value='$m' $sel>$name</option>";
                        }
                        ?>
                    </select>
                    <select name="tahun" class="form-control mr-2">
                        <?php
                        for($y=date('Y'); $y>=2022; $y--) {
                            $sel = ($y == $tahun_pilihan) ? 'selected' : '';
                            echo "<option value='$y' $sel>$y</option>";
                        }
                        ?>
                    </select>
                    <button type="submit" class="btn btn-pink">Tampilkan Data</button>
                    <button type="button" onclick="window.print()" class="btn btn-outline-secondary ml-2">
                        <i class="fas fa-print"></i> Print
                    </button>
                </form>
            </div>

            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="p-3 border rounded bg-white shadow-sm">
                        <h5 class="text-center pink-text mb-3">Grafik Layanan Terlaris</h5>
                        <canvas id="myChart"></canvas>
                    </div>
                </div>

                <div class="col-md-6 mb-4">
                    <div class="table-responsive">
                        <table class="table table-bordered bg-white">
                            <thead class="text-white" style="background-color: #ff69b4;">
                                <tr>
                                    <th>Layanan</th>
                                    <th class="text-center">Dipesan</th>
                                    <th class="text-right">Total (Rp)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $grand_total = 0;
                                if(empty($data_laporan)) : ?>
                                    <tr><td colspan="3" class="text-center">Data tidak tersedia pada periode ini.</td></tr>
                                <?php else : 
                                    foreach($data_laporan as $row) : 
                                        $subtotal = $row['total_dipesan'] * $row['harga'];
                                        $grand_total += $subtotal;
                                ?>
                                    <tr>
                                        <td><?= $row['nama_layanan']; ?></td>
                                        <td class="text-center"><?= $row['total_dipesan']; ?>x</td>
                                        <td class="text-right"><?= number_format($subtotal, 0, ',', '.'); ?></td>
                                    </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                            <tfoot class="bg-light font-weight-bold">
                                <tr>
                                    <td colspan="2" class="text-right">TOTAL PENDAPATAN</td>
                                    <td class="text-right pink-text"><?= number_format($grand_total, 0, ',', '.'); ?></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const ctx = document.getElementById('myChart').getContext('2d');
const myChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($label_layanan); ?>,
        datasets: [{
            label: 'Jumlah Pesanan',
            data: <?= json_encode($jumlah_pesanan); ?>,
            backgroundColor: 'rgba(255, 105, 180, 0.6)',
            borderColor: 'rgba(255, 20, 147, 1)',
            borderWidth: 2,
            borderRadius: 5
        }]
    },
    options: {
        indexAxis: 'y',
        scales: {
            x: { beginAtZero: true }
        },
        plugins: {
            legend: { display: false }
        }
    }
});
</script>

</body>
</html>