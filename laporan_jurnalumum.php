<?php
require 'koneksi.php';

// 1. Ambil filter dari URL (jika ada), jika tidak ada gunakan bulan dan tahun saat ini
$bulan_filter = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
$tahun_filter = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');

// 2. Query gabungan dengan GROUP BY pada bagian retur agar produk yang banyak digabung jadi satu nominal
$query = "
    SELECT * FROM (
        /* Jurnal Penjualan */
        SELECT 
            p.tanggal_pembayaran AS tanggal, 
            c.nama_akun, 
            jup.id_akun, 
            jup.nominal, 
            jup.posisi, 
            jup.id_pembayaran AS keterangan
        FROM jurnal_umum_penjualan jup
        JOIN coa c ON jup.id_akun = c.no_akun
        JOIN pembayaran p ON jup.id_pembayaran = p.id_pembayaran
        WHERE MONTH(p.tanggal_pembayaran) = '$bulan_filter' AND YEAR(p.tanggal_pembayaran) = '$tahun_filter'

        UNION ALL

        /* Jurnal Pembelian */
        SELECT 
            pb.tgl_beli AS tanggal, 
            c.nama_akun, 
            jumb.id_akun, 
            jumb.nominal, 
            jumb.posisi, 
            jumb.id_pembelian AS keterangan
        FROM jurnal_umum_pembelian jumb
        JOIN coa c ON jumb.id_akun = c.no_akun
        JOIN pembelian_produk pb ON jumb.id_pembelian = pb.id_pembelian
        WHERE MONTH(pb.tgl_beli) = '$bulan_filter' AND YEAR(pb.tgl_beli) = '$tahun_filter'

        UNION ALL

        /* Retur - Sisi Debit (Akun 412) - DIGROUP BY ID_RETUR */
        SELECT 
            r.tgl_retur AS tanggal, 
            c.nama_akun, 
            '412' AS id_akun, 
            SUM(dr.subtotal) AS nominal, 
            'D' AS posisi, 
            CONCAT('Retur ', r.id_retur) AS keterangan
        FROM detail_retur dr
        JOIN retur r ON dr.id_retur = r.id_retur
        JOIN coa c ON c.no_akun = '412'
        WHERE MONTH(r.tgl_retur) = '$bulan_filter' AND YEAR(r.tgl_retur) = '$tahun_filter'
        GROUP BY r.id_retur

        UNION ALL

        /* Retur - Sisi Kredit (Akun 111) - DIGROUP BY ID_RETUR */
        SELECT 
            r.tgl_retur AS tanggal, 
            c.nama_akun, 
            '111' AS id_akun, 
            SUM(dr.subtotal) AS nominal, 
            'K' AS posisi, 
            CONCAT('Retur ', r.id_retur) AS keterangan
        FROM detail_retur dr
        JOIN retur r ON dr.id_retur = r.id_retur
        JOIN coa c ON c.no_akun = '111'
        WHERE MONTH(r.tgl_retur) = '$bulan_filter' AND YEAR(r.tgl_retur) = '$tahun_filter'
        GROUP BY r.id_retur
    ) AS jurnal_gabungan
    ORDER BY tanggal ASC, keterangan ASC, posisi ASC
";

$result = mysqli_query($conn, $query);

$total_debit = 0;
$total_kredit = 0;

$bulan_nama = [
    '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
    '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
    '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Jurnal Umum - Airin Klinik</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { background-color: #fcf1f5; font-family: 'Segoe UI', sans-serif; }
        .container { background: white; padding: 30px; border-radius: 15px; margin-top: 30px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        .text-pink { color: #ff69b4; font-weight: bold; }
        .table thead { background-color: #ff69b4; color: white; }
        .kredit-row { padding-left: 40px; font-style: italic; }
        .filter-section { background: #fff0f5; padding: 20px; border-radius: 10px; margin-bottom: 20px; }
        .btn-back { color: #ff69b4; text-decoration: none; font-weight: 500; transition: 0.3s; }
        .btn-back:hover { color: #ff1493; }
        
        @media print {
            .filter-section, .no-print { display: none !important; }
            .container { box-shadow: none; margin-top: 0; width: 100%; max-width: 100%; }
        }
    </style>
</head>
<body>

<div class="container mb-5">

    <div class="text-center mb-4">
        <h2 class="text-pink">AIRIN KLINIK</h2>
        <h4>Laporan Jurnal Umum</h4>
        <p class="text-muted">Periode: <?= $bulan_nama[$bulan_filter] ?> <?= $tahun_filter ?></p>
        <div class="no-print">
            <button onclick="window.print()" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-print mr-1"></i> Cetak Laporan
            </button>
        </div>
    </div>

    <div class="filter-section no-print">
        <form method="GET" class="form-inline justify-content-center">
            <label class="mr-2 font-weight-bold">Bulan:</label>
            <select name="bulan" class="form-control mr-3">
                <?php foreach($bulan_nama as $val => $nama): ?>
                    <option value="<?= $val ?>" <?= $val == $bulan_filter ? 'selected' : '' ?>><?= $nama ?></option>
                <?php endforeach; ?>
            </select>

            <label class="mr-2 font-weight-bold">Tahun:</label>
            <select name="tahun" class="form-control mr-3">
                <?php 
                $thn_skrg = date('Y');
                for($i = $thn_skrg; $i >= $thn_skrg-5; $i--): ?>
                    <option value="<?= $i ?>" <?= $i == $tahun_filter ? 'selected' : '' ?>><?= $i ?></option>
                <?php endfor; ?>
            </select>

            <button type="submit" class="btn btn-primary px-4 shadow-sm">Tampilkan</button>
        </form>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr class="text-center">
                <th width="15%">Tanggal</th>
                <th width="45%">Keterangan / Akun</th>
                <th width="10%">Ref</th>
                <th width="15%">Debit (Rp)</th>
                <th width="15%">Kredit (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if(mysqli_num_rows($result) > 0):
                while($row = mysqli_fetch_assoc($result)) : 
            ?>
                <tr>
                    <td class="text-center"><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                    <td class="<?= $row['posisi'] == 'K' ? 'kredit-row' : '' ?>">
                        <?= $row['nama_akun'] ?>
                        <br><small class="text-muted">Ref: <?= $row['keterangan'] ?></small>
                    </td>
                    <td class="text-center"><?= $row['id_akun'] ?></td>
                    <td class="text-right">
                        <?= $row['posisi'] == 'D' ? number_format($row['nominal'], 0, ',', '.') : '-' ?>
                        <?php if($row['posisi'] == 'D') $total_debit += $row['nominal']; ?>
                    </td>
                    <td class="text-right">
                        <?= $row['posisi'] == 'K' ? number_format($row['nominal'], 0, ',', '.') : '-' ?>
                        <?php if($row['posisi'] == 'K') $total_kredit += $row['nominal']; ?>
                    </td>
                </tr>
            <?php 
                endwhile; 
            else:
            ?>
                <tr><td colspan="5" class="text-center py-4 text-muted"><em>Tidak ada transaksi pada periode ini.</em></td></tr>
            <?php endif; ?>
        </tbody>
        <tfoot class="font-weight-bold" style="background: #f8f9fa;">
            <tr>
                <td colspan="3" class="text-center">TOTAL</td>
                <td class="text-right text-success">Rp <?= number_format($total_debit, 0, ',', '.') ?></td>
                <td class="text-right text-danger">Rp <?= number_format($total_kredit, 0, ',', '.') ?></td>
            </tr>
        </tfoot>
    </table>

    <div class="mt-3 no-print">
        <?php if($total_debit > 0 && $total_debit == $total_kredit): ?>
            <div class="alert alert-success py-2 border-0 shadow-sm text-center">
                <i class="fas fa-check-circle mr-1"></i> <strong>Status:</strong> Jurnal Seimbang (Balanced)
            </div>
        <?php elseif($total_debit != $total_kredit): ?>
            <div class="alert alert-danger py-2 border-0 shadow-sm text-center">
                <i class="fas fa-exclamation-triangle mr-1"></i> <strong>Status:</strong> Jurnal Tidak Seimbang
            </div>
        <?php endif; ?>
    </div>

    <div class="text-center mt-5 no-print">
        <hr>
        <a href="dashboard.php" class="btn btn-secondary px-4 mr-2">
            <i class="fas fa-home mr-1"></i> Dashboard
        </a>
    </div>
</div>

</body>
</html>