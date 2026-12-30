<?php include 'koneksi.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Data Penjualan - Airin Klinik</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { background-color: #fff5f8; font-family: 'Segoe UI', Roboto, sans-serif; }
        .card-container { background: white; border-radius: 15px; box-shadow: 0 10px 25px rgba(255, 105, 180, 0.1); padding: 30px; margin-bottom: 50px; }
        .clinic-title { color: #ff69b4; font-weight: bold; letter-spacing: 1px; }
        .btn-pink { background-color: #ff69b4; color: white; border: none; border-radius: 20px; padding: 8px 20px; transition: 0.3s; }
        .btn-pink:hover { background-color: #e0559a; color: white; transform: translateY(-2px); }
        .table thead th { border-top: none; border-bottom: 2px solid #ffdae9; color: #ff69b4; text-transform: uppercase; font-size: 0.85rem; text-align: center; }
        .table td { vertical-align: middle; text-align: center; }
        .id-badge { background-color: #fff0f5; padding: 4px 10px; border-radius: 8px; font-family: monospace; color: #db7093; font-weight: bold; }
        .btn-action { width: 35px; height: 35px; display: inline-flex; align-items: center; justify-content: center; border-radius: 10px; transition: 0.3s; margin: 0 2px; }
        .btn-detail { background: #e3f2fd; color: #1e88e5; }
        .btn-detail:hover { background: #1e88e5; color: white; }
        .btn-hapus { background: #ffebee; color: #e53935; }
        .btn-hapus:hover { background: #e53935; color: white; }
        
        /* Gaya baru untuk link kembali */
        .back-link {
            display: inline-block;
            margin-top: 30px;
            margin-bottom: 15px;
            color: #6c757d;
            transition: 0.2s;
            font-weight: 500;
        }
        .back-link:hover {
            color: #ff69b4;
            text-decoration: none;
            transform: translateX(-5px);
        }
    </style>
</head>
<body>

<div class="container">
    <a href="dashboard.php" class="back-link">
        <i class="fas fa-arrow-left mr-1"></i> Kembali ke Dashboard
    </a>

    <div class="card-container">
        <div class="text-center mb-4">
            <h1 class="clinic-title">Airin Klinik</h1>
            <p class="text-muted">Riwayat Penjualan Produk</p>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <a href="tambah_penjualan.php" class="btn btn-pink shadow-sm">
                <i class="fas fa-plus-circle mr-1"></i> Tambah Penjualan
            </a>
            <a href="#" onclick="window.print()" class="btn btn-outline-secondary btn-sm" style="border-radius: 20px;">
                <i class="fas fa-print mr-1"></i> Cetak Halaman
            </a>
        </div>

        <?php if(isset($_GET['pesan'])): ?>
            <div class="alert alert-<?= ($_GET['pesan'] == 'hapus' ? 'warning' : 'success') ?> alert-dismissible fade show">
                <?= ($_GET['pesan'] == 'hapus' ? 'Data penjualan telah dihapus.' : 'Transaksi berhasil disimpan!') ?>
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID Transaksi</th>
                        <th>Tanggal</th>
                        <th class="text-left">Nama Pelanggan</th>
                        <th>Total Bayar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT penjualan_produk.*, pelanggan.nama_pelanggan 
                            FROM penjualan_produk 
                            JOIN pelanggan ON penjualan_produk.id_pelanggan = pelanggan.id_pelanggan
                            ORDER BY penjualan_produk.id_penjualan DESC";
                    
                    $result = mysqli_query($conn, $sql);
                    while($row = mysqli_fetch_array($result)) {
                    ?>
                    <tr>
                        <td><span class="id-badge"><?= $row['id_penjualan']; ?></span></td>
                        <td><?= date('d M Y', strtotime($row['tgl_jual'])); ?></td>
                        <td class="text-left font-weight-bold"><?= $row['nama_pelanggan']; ?></td>
                        <td class="font-weight-bold text-success">
                            Rp <?= number_format($row['total_jual'], 0, ',', '.'); ?>
                        </td>
                        <td>
                            <a href="detail_penjualan.php?id=<?= $row['id_penjualan']; ?>" class="btn-action btn-detail" title="Lihat Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="hapus_penjualan.php?id=<?= $row['id_penjualan']; ?>" 
                               class="btn-action btn-hapus" 
                               onclick="return confirm('Yakin ingin menghapus transaksi <?= $row['id_penjualan']; ?>?')" 
                               title="Hapus Transaksi">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>