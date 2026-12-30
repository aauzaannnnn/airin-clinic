<?php
include 'koneksi.php';

// Query mengambil data pembayaran dan join ke pelanggan melalui penjualan_produk
$query = "SELECT p.*, pp.id_pelanggan, pl.nama_pelanggan 
          FROM pembayaran p
          JOIN penjualan_produk pp ON p.id_penjualan = pp.id_penjualan
          JOIN pelanggan pl ON pp.id_pelanggan = pl.id_pelanggan
          ORDER BY p.tanggal_pembayaran DESC";
$data_pembayaran = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pembayaran - Airin Klinik</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { background-color: #fff5f8; font-family: 'Segoe UI', sans-serif; }
        .card { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(255, 20, 147, 0.1); }
        .card-header { background: #ff1493; color: white; border-radius: 20px 20px 0 0 !important; font-weight: bold; }
        .id-badge { background: #fff0f5; color: #db7093; font-weight: bold; padding: 4px 12px; border-radius: 8px; font-family: monospace; }
        .price-text { color: #28a745; font-weight: bold; }
        .btn-action { padding: 5px 15px; border-radius: 10px; transition: 0.3s; font-size: 0.85rem; font-weight: 600; }
        .btn-detail { background: #e7f3ff; color: #007bff; border: 1px solid #007bff; }
        .btn-delete { background: #ffebee; color: #dc3545; border: 1px solid #dc3545; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="mb-4">
        <a href="dashboard.php" class="text-muted"><i class="fas fa-arrow-left"></i> Kembali ke dashboard</a>
    </div>

    <div class="card">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h5 class="m-0"><i class="fas fa-money-bill-wave mr-2"></i> Riwayat Pembayaran Penjualan</h5>
            <a href="tambah_pembayaran.php" class="btn btn-light btn-sm font-weight-bold" style="color: #ff1493;">
                <i class="fas fa-plus-circle"></i> Tambah Pembayaran
            </a>
        </div>
        
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="text-center text-uppercase" style="font-size: 0.8rem; color: #ff1493;">
                        <tr>
                            <th>ID Bayar</th>
                            <th>Tanggal</th>
                            <th>Metode</th>
                            <th>Total Tagihan</th>
                            <th>Pelanggan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($data_pembayaran)) : ?>
                        <tr>
                            <td class="text-center"><span class="id-badge"><?= $row['id_pembayaran']; ?></span></td>
                            <td><?= date('d/m/Y', strtotime($row['tanggal_pembayaran'])); ?></td>
                            <td class="text-center"><span class="badge badge-info"><?= $row['jenis_pembayaran']; ?></span></td>
                            <td class="text-right price-text">Rp <?= number_format($row['jumlah_bayar'], 0, ',', '.'); ?></td>
                            <td><i class="fas fa-user mr-1"></i> <?= $row['nama_pelanggan']; ?></td>
                            <td class="text-center">
                                <a href="detail_pembayaran.php?id=<?= $row['id_pembayaran']; ?>" class="btn-action btn-detail"><i class="fas fa-info-circle"></i></a>
                                <a href="hapus_pembayaran.php?id=<?= $row['id_pembayaran']; ?>" class="btn-action btn-delete" onclick="return confirm('Hapus data pembayaran ini?')"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>