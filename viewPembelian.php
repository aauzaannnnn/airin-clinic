<?php
include 'koneksi.php';

// Query untuk mengambil data pembelian
$query = "SELECT * FROM pembelian_produk ORDER BY tgl_beli DESC";
$data_pembelian = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pembelian - Airin Klinik</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { background-color: #fff5f8; font-family: 'Segoe UI', sans-serif; }
        .card { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(255, 20, 147, 0.1); }
        .card-header { background: #ff1493; color: white; border-radius: 20px 20px 0 0 !important; font-weight: bold; border: none; }
        .btn-pink { background: #ff1493; color: white; border-radius: 10px; font-weight: 600; border: none; transition: 0.3s; }
        .btn-pink:hover { background: #c71585; color: white; transform: translateY(-2px); }
        .btn-action { padding: 5px 15px; display: inline-flex; align-items: center; justify-content: center; border-radius: 10px; transition: 0.3s; font-size: 0.85rem; font-weight: 600; }
        .btn-detail { background: #e7f3ff; color: #007bff; border: 1px solid #007bff; }
        .btn-detail:hover { background: #007bff; color: white; text-decoration: none; }
        .table thead th { border: none; color: #ff1493; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px; text-align: center; }
        .id-badge { background: #fff0f5; color: #db7093; font-weight: bold; padding: 4px 12px; border-radius: 8px; font-family: monospace; }
        .back-link { color: #6c757d; text-decoration: none; font-weight: 500; transition: 0.3s; }
        .back-link:hover { color: #ff1493; text-decoration: none; }
        .price-text { color: #28a745; font-weight: bold; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="mb-4 d-flex justify-content-between">
        <a href="dashboard.php" class="back-link">
            <i class="fas fa-arrow-left mr-1"></i> Kembali ke Dashboard
        </a>
    </div>

    <div class="card">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h5 class="m-0"><i class="fas fa-shopping-cart mr-2"></i> Riwayat Pembelian Produk</h5>
            <a href="tambahPembelian.php" class="btn btn-light btn-sm font-weight-bold" style="border-radius: 8px; color: #ff1493;">
                <i class="fas fa-plus-circle mr-1"></i> Tambah Pembelian
            </a>
        </div>
        
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>ID Pembelian</th>
                            <th>Tanggal</th>
                            <th>Total (Rp)</th>
                            <th>Pegawai</th>
                            <th>Vendor</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($data_pembelian)) : ?>
                        <tr>
                            <td class="text-center">
                                <span class="id-badge"><?= $row['id_pembelian']; ?></span>
                            </td>
                            <td class="text-muted">
                                <i class="far fa-calendar-alt mr-1"></i> <?= date('d/m/Y', strtotime($row['tgl_beli'])); ?>
                            </td>
                            <td class="text-right price-text">
                                <?= number_format($row['total_beli'], 0, ',', '.'); ?>
                            </td>
                            <td>
                                <span class="badge badge-light p-2"><i class="fas fa-user-tie mr-1"></i> <?= $row['id_pegawai']; ?></span>
                            </td>
                            <td>
                                <span class="badge badge-light p-2"><i class="fas fa-truck mr-1"></i> <?= $row['kode_vendor']; ?></span>
                            </td>
                            <td class="text-center">
                                <a href="detailPembelian.php?id=<?= $row['id_pembelian']; ?>" class="btn-action btn-detail" title="Lihat Detail">
                                    <i class="fas fa-info-circle"></i>
                                </a>
                                <a href="hapusPembelian.php?id=<?= $row['id_pembelian']; ?>" 
                                    class="btn-action btn-delete" 
                                    onclick="return confirm('Yakin ingin menghapus data pembelian <?= $row['id_pembelian']; ?>?')" 
                                    title="Hapus Data">
                                     <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>

                        <?php if(mysqli_num_rows($data_pembelian) == 0) : ?>
                            <tr><td colspan="6" class="text-center text-muted py-5">Belum ada riwayat pembelian.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>