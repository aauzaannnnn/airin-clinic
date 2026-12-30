<?php 
include "koneksi.php"; 

// Query untuk mengambil data retur, pelanggan, dan menghitung total jumlah/subtotal
$query = mysqli_query($conn, 
    "SELECT r.id_retur, r.tgl_retur, p.nama_pelanggan, 
    SUM(dr.jumlah) AS total_item,
    SUM(dr.subtotal) AS total_nominal
    FROM retur r
    JOIN pelanggan p ON r.id_pelanggan = p.id_pelanggan
    JOIN detail_retur dr ON r.id_retur = dr.id_retur
    GROUP BY r.id_retur
    ORDER BY r.id_retur DESC"
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Data Retur - Airin Klinik</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { background-color: #fff0f5; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .container { margin-top: 50px; }
        
        /* Card Styling */
        .card { border: none; border-radius: 20px; box-shadow: 0 10px 20px rgba(255, 105, 180, 0.1); overflow: hidden; }
        .card-header { 
            background: linear-gradient(45deg, #ff69b4, #ffb6c1); 
            color: white; 
            border: none; 
            padding: 20px; 
            font-weight: bold; 
            text-align: center; 
        }

        /* Table Styling */
        .table thead { background-color: #ffd1dc; color: #d02090; }
        .table-hover tbody tr:hover { background-color: #fff9fb; }
        .pink-text { color: #ff1493; font-weight: bold; }
        
        /* Button Styling */
        .btn-tambah { background-color: #ff69b4; color: white; border-radius: 10px; font-weight: bold; transition: 0.3s; border: none; }
        .btn-tambah:hover { background-color: #db7093; color: white; transform: translateY(-2px); }
        .btn-detail { background-color: #ffe4e1; color: #d02090; border: none; border-radius: 8px; font-weight: bold; transition: 0.2s; }
        .btn-detail:hover { background-color: #ffb6c1; color: #d02090; }

        /* Badge for IDs and Counts */
        .badge-pink { background-color: #ffe4e1; color: #d02090; padding: 5px 12px; border-radius: 20px; font-size: 13px; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <div class="mb-3">
        <a href="dashboard.php" class="text-secondary" style="text-decoration: none;"><i class="fas fa-arrow-left"></i> Kembali ke Dashboard</a>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="m-0"><i class="fas fa-undo-alt mr-2"></i> Data Retur Airin Klinik</h3>
        </div>
        <div class="card-body p-4">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="pink-text m-0">Total Transaksi Retur: <?= mysqli_num_rows($query); ?></h5>
                <a href="retur_tambah.php" class="btn btn-tambah px-4 py-2">
                    <i class="fas fa-plus-circle mr-2"></i> Tambah Retur Baru
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-borderless table-hover">
                    <thead class="text-center">
                        <tr>
                            <th>ID Retur</th>
                            <th>Tanggal</th>
                            <th>Nama Pelanggan</th>
                            <th>Jumlah Item</th>
                            <th>Total Nominal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($data = mysqli_fetch_assoc($query)) { ?>
                        <tr>
                            <td class="text-center"><span class="badge-pink"><?= $data['id_retur']; ?></span></td>
                            <td class="text-center text-muted">
                                <i class="far fa-calendar-alt mr-1"></i> <?= date('d M Y', strtotime($data['tgl_retur'])); ?>
                            </td>
                            <td class="pink-text"><?= $data['nama_pelanggan']; ?></td>
                            <td class="text-center">
                                <span class="badge badge-light text-dark px-3 py-2" style="border-radius: 10px;">
                                    <?= $data['total_item']; ?> Pcs
                                </span>
                            </td>
                            <td class="font-weight-bold" style="color: #28a745;">
                                Rp <?= number_format($data['total_nominal'], 0, ',', '.'); ?>
                            </td>
                            <td class="text-center">
                                <a href="detail_retur_view.php?id=<?= $data['id_retur']; ?>" class="btn btn-detail btn-sm px-3">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="hapus_retur.php?id=<?= $data['id_retur']; ?>" class="btn btn-sm px-3" style="background-color: #ffd1dc; color: #d02090; border-radius: 8px; font-weight: bold;" 
                                onclick="return confirm('Apakah kamu yakin ingin menghapus data retur ini? Stok produk akan dikurangi kembali.')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php } ?>
                        
                        <?php if(mysqli_num_rows($query) == 0) : ?>
                            <tr><td colspan="6" class="text-center text-muted py-5">Belum ada data retur yang tercatat.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="text-center mt-4 text-muted">
        <small>© 2026 Airin Klinik </small>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>