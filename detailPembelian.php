<?php
include 'koneksi.php';

if (!isset($_GET['id'])) {
    echo "<script>alert('ID Pembelian tidak ditemukan'); window.location.href='viewPembelian.php';</script>";
    exit;
}

$id_pembelian = $_GET['id'];

// Query Header dengan Join untuk mendapatkan nama vendor dan pegawai
$qHeader = mysqli_query($conn, "SELECT 
        pb.id_pembelian,
        pb.tgl_beli,
        pb.total_beli,
        v.kode_vendor,
        v.nama AS nama_vendor,
        p.id_pegawai,
        p.nama_pegawai
    FROM pembelian_produk pb
    JOIN vendor v ON pb.kode_vendor = v.kode_vendor
    JOIN pegawai p ON pb.id_pegawai = p.id_pegawai
    WHERE pb.id_pembelian = '$id_pembelian'
");

if (mysqli_num_rows($qHeader) == 0) {
    echo "<script>alert('Data tidak ditemukan'); window.location.href='viewPembelian.php';</script>";
    exit;
}

$header = mysqli_fetch_assoc($qHeader);

// Query Detail Produk
$qDetail = mysqli_query($conn, "SELECT pr.nama_produk,
        dp.jumlah,
        dp.sub_total
    FROM detail_pembelian dp
    JOIN produk pr ON dp.id_produk = pr.id_produk
    WHERE dp.id_pembelian = '$id_pembelian'
");

$total_hitung = 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pembelian - Airin Klinik</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { background-color: #fff5f8; font-family: 'Segoe UI', sans-serif; }
        .card { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(255, 20, 147, 0.1); overflow: hidden; }
        .card-header { background: #ff1493; color: white; font-weight: bold; border: none; padding: 20px; }
        .info-label { color: #db7093; font-weight: bold; font-size: 0.85rem; text-transform: uppercase; margin-bottom: 2px; }
        .info-value { color: #333; font-weight: 600; font-size: 1.05rem; margin-bottom: 15px; }
        .id-badge { background: #fff0f5; color: #db7093; font-weight: bold; padding: 5px 15px; border-radius: 10px; border: 1px solid #ffb6c1; }
        .table thead th { border: none; color: #ff1493; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px; }
        .back-link { color: #6c757d; text-decoration: none; font-weight: 500; transition: 0.3s; }
        .back-link:hover { color: #ff1493; text-decoration: none; }
        .total-row { background-color: #fff0f5; color: #ff1493; font-weight: bold; font-size: 1.1rem; }
        .product-name { color: #333; font-weight: 500; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="mb-4">
        <a href="viewPembelian.php" class="back-link">
            <i class="fas fa-arrow-left mr-1"></i> Kembali ke Daftar Pembelian
        </a>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="m-0"><i class="fas fa-file-invoice mr-2"></i> Detail Transaksi</h5>
            <span class="id-badge"><?= $header['id_pembelian']; ?></span>
        </div>
        
        <div class="card-body p-4">
            <div class="row mb-4 border-bottom pb-3">
                <div class="col-md-4">
                    <div class="info-label">Tanggal Transaksi</div>
                    <div class="info-value"><i class="far fa-calendar-alt text-muted mr-2"></i><?= date('d F Y', strtotime($header['tgl_beli'])); ?></div>
                </div>
                <div class="col-md-4">
                    <div class="info-label">Vendor / Supplier</div>
                    <div class="info-value"><i class="fas fa-truck text-muted mr-2"></i><?= $header['nama_vendor']; ?> <small class="text-muted">(<?= $header['kode_vendor']; ?>)</small></div>
                </div>
                <div class="col-md-4">
                    <div class="info-label">Admin / Pegawai</div>
                    <div class="info-value"><i class="fas fa-user-tie text-muted mr-2"></i><?= $header['nama_pegawai']; ?></div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th width="80" class="text-center">No</th>
                            <th>Nama Produk</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($qDetail)) : 
                            $total_hitung += $row['sub_total'];
                        ?>
                        <tr>
                            <td class="text-center text-muted"><?= $no++; ?></td>
                            <td class="product-name"><?= $row['nama_produk']; ?></td>
                            <td class="text-center"><?= $row['jumlah']; ?> pcs</td>
                            <td class="text-right font-weight-bold">Rp <?= number_format($row['sub_total'], 0, ',', '.'); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                    <tfoot>
                        <tr class="total-row">
                            <td colspan="3" class="text-right">TOTAL KESELURUHAN</td>
                            <td class="text-right border-top-0">Rp <?= number_format($header['total_beli'], 0, ',', '.'); ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <?php if(mysqli_num_rows($qDetail) == 0) : ?>
                <div class="text-center py-4">
                    <img src="https://illustrations.popsy.co/pink/waiting.svg" style="width: 150px;" alt="Empty">
                    <p class="text-muted mt-3">Tidak ada detail produk untuk transaksi ini.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="text-center mt-4">
        <button onclick="window.print()" class="btn btn-outline-secondary btn-sm px-4">
            <i class="fas fa-print mr-1"></i> Cetak Bukti
        </button>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>