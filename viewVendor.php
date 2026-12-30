<?php
include 'koneksi.php';

$query = "SELECT * FROM vendor";
$data_vendor = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Vendor - Airin Klinik</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { background-color: #fff5f8; font-family: 'Segoe UI', sans-serif; }
        .card { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(255, 20, 147, 0.1); }
        .card-header { background: #ff1493; color: white; border-radius: 20px 20px 0 0 !important; font-weight: bold; border: none; }
        .btn-pink { background: #ff1493; color: white; border-radius: 10px; font-weight: 600; border: none; transition: 0.3s; }
        .btn-pink:hover { background: #c71585; color: white; transform: translateY(-2px); }
        .btn-action { width: 35px; height: 35px; display: inline-flex; align-items: center; justify-content: center; border-radius: 10px; transition: 0.3s; margin: 0 2px; }
        .btn-edit { background: #fff3cd; color: #856404; }
        .btn-edit:hover { background: #ffeeba; text-decoration: none; }
        .btn-delete { background: #f8d7da; color: #721c24; }
        .btn-delete:hover { background: #f5c6cb; text-decoration: none; }
        .table thead th { border: none; color: #ff1493; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px; text-align: center; }
        .id-badge { background: #fff0f5; color: #db7093; font-weight: bold; padding: 4px 12px; border-radius: 8px; font-family: monospace; }
        .back-link { color: #6c757d; text-decoration: none; font-weight: 500; transition: 0.3s; }
        .back-link:hover { color: #ff1493; text-decoration: none; }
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
            <h5 class="m-0"><i class="fas fa-truck mr-2"></i> Daftar Vendor Penyuplai</h5>
            <a href="tambahVendor.php" class="btn btn-light btn-sm font-weight-bold" style="border-radius: 8px; color: #ff1493;">
                <i class="fas fa-plus-circle mr-1"></i> Tambah Vendor
            </a>
        </div>
        
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Vendor</th>
                            <th>Alamat </th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($data_vendor)) : ?>
                        <tr>
                            <td class="text-center">
                                <span class="id-badge"><?= $row['kode_vendor']; ?></span>
                            </td>
                            <td>
                                <b class="text-dark"><?= $row['nama']; ?></b>
                            </td>
                            <td class="text-muted">
                                <i class="fas fa-map-marker-alt mr-1 small"></i> <?= $row['alamat']; ?>
                            </td>
                            <td class="text-center">
                                <a href="editVendor.php?id=<?= $row['kode_vendor']; ?>" class="btn-action btn-edit" title="Edit Data">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="hapusVendor.php?id=<?= $row['kode_vendor']; ?>" 
                                   class="btn-action btn-delete" 
                                   onclick="return confirm('Yakin ingin menghapus vendor <?= $row['nama']; ?>?')" 
                                   title="Hapus Vendor">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>

                        <?php if(mysqli_num_rows($data_vendor) == 0) : ?>
                            <tr><td colspan="4" class="text-center text-muted py-5">Belum ada data vendor.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="mt-4 border-top pt-3">
                <a href="viewPembelian.php" class="text-secondary small font-weight-bold">
                    <i class="fas fa-shopping-cart mr-1"></i> Lihat Riwayat Pembelian Produk
                </a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>