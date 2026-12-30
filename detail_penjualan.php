<?php 
include 'koneksi.php'; 
$id = $_GET['id'];

// Query untuk data utama penjualan
$query_utama = mysqli_query($conn, "SELECT p.*, pl.nama_pelanggan, pl.no_telp_pelanggan, pl.alamat_pelanggan 
    FROM penjualan_produk p 
    JOIN pelanggan pl ON p.id_pelanggan = pl.id_pelanggan 
    WHERE p.id_penjualan = '$id'");
$data = mysqli_fetch_assoc($query_utama);

// Query untuk rincian produk yang dibeli
$query_detail = mysqli_query($conn, "SELECT dp.*, pr.nama_produk, pr.harga 
    FROM detail_penjualan dp 
    JOIN produk pr ON dp.id_produk = pr.id_produk 
    WHERE dp.id_penjualan = '$id'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Detail Transaksi #<?= $id ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { background-color: #fff5f8; font-family: 'Segoe UI', sans-serif; }
        .invoice-box {
            background: #fff;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(255, 105, 180, 0.1);
            margin-top: 30px;
        }
        .invoice-header { border-bottom: 2px dashed #ffe4ec; padding-bottom: 20px; margin-bottom: 20px; }
        .text-pink { color: #ff69b4; }
        .table-invoice thead { background-color: #fff0f5; color: #db7093; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>

<div class="container">
    <div class="no-print mt-4">
        <a href="penjualan_index.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
        <button onclick="window.print()" class="btn btn-info btn-sm float-right"><i class="fas fa-print"></i> Cetak </button>
    </div>

    <div class="invoice-box">
        <div class="invoice-header d-flex justify-content-between align-items-center">
            <div>
                <h2 class="text-pink font-weight-bold mb-0">AIRIN KLINIK</h2>
                <p class="text-muted small">Cantikmu, Prioritas Kami</p>
            </div>
            <div class="text-right">
                <h4 class="mb-0">INVOICE</h4>
                <span class="badge badge-pink text-pink" style="background: #fff0f5;">#<?= $data['id_penjualan'] ?></span>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-6">
                <h6 class="font-weight-bold text-muted">Pelanggan:</h6>
                <h5><?= $data['nama_pelanggan'] ?></h5>
                <p class="small text-muted"><?= $data['no_telp_pelanggan'] ?><br><?= $data['alamat_pelanggan'] ?></p>
            </div>
            <div class="col-6 text-right">
                <h6 class="font-weight-bold text-muted">Tanggal Transaksi:</h6>
                <h5><?= date('d F Y', strtotime($data['tgl_jual'])) ?></h5>
            </div>
        </div>

        <table class="table table-invoice">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th class="text-center">Harga Satuan</th>
                    <th class="text-center">Qty</th>
                    <th class="text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php while($item = mysqli_fetch_assoc($query_detail)): ?>
                <tr>
                    <td><?= $item['nama_produk'] ?></td>
                    <td class="text-center">Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                    <td class="text-center"><?= $item['jumlah'] ?></td>
                    <td class="text-right font-weight-bold text-pink">
                        Rp <?= number_format($item['sub_total'], 0, ',', '.') ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="text-right font-weight-bold">TOTAL BAYAR</td>
                    <td class="text-right font-weight-bold text-white bg-pink" style="background: #ff69b4; border-radius: 0 0 10px 0;">
                        Rp <?= number_format($data['total_jual'], 0, ',', '.') ?>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

</body>
</html>