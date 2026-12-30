<?php
require "koneksi.php";
$data = mysqli_query($conn,"SELECT * FROM produk");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Produk - Airin Klinik</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { background-color: #fff5f8; font-family: 'Segoe UI', sans-serif; }
        .container { margin-top: 40px; }
        
        /* Card Styling */
        .card-custom {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(255, 105, 180, 0.15);
            background: #fff;
            overflow: hidden;
        }

        .header-pink {
            background: linear-gradient(135deg, #ff69b4 0%, #ffb6c1 100%);
            padding: 25px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Table Styling */
        .table-custom { margin-bottom: 0; }
        .table-custom thead {
            background-color: #fff0f5;
            color: #d02090;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
        }
        .table-custom th { border: none !important; padding: 15px; }
        .table-custom td { vertical-align: middle !important; padding: 15px; border-top: 1px solid #ffe4ec; }

        /* Badge for Category */
        .badge-kategori {
            background-color: #ffe4ec;
            color: #ff1493;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        /* Buttons Custom */
        .btn-header {
            border-radius: 10px;
            font-weight: bold;
            padding: 8px 18px;
            transition: 0.3s;
            border: none;
            display: inline-flex;
            align-items: center;
            text-decoration: none !important;
        }
        
        .btn-tambah {
            background: #fff;
            color: #ff1493 !important;
        }
        
        .btn-kembali {
            background: rgba(255, 255, 255, 0.2);
            color: white !important;
            margin-right: 10px;
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .btn-header:hover { transform: scale(1.05); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }

        .btn-aksi {
            width: 35px;
            height: 35px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            margin: 0 2px;
            transition: 0.3s;
        }
        .btn-ubah { background-color: #fff0f5; color: #ff69b4; border: 1px solid #ffd1dc; }
        .btn-ubah:hover { background-color: #ff69b4; color: white !important; }
        .btn-hapus { background-color: #fff0f5; color: #dc3545; border: 1px solid #f8d7da; }
        .btn-hapus:hover { background-color: #dc3545; color: white !important; }
        
        .stok-low { color: #dc3545; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <div class="card card-custom">
        <div class="header-pink">
            <h4 class="mb-0 font-weight-bold"><i class="fas fa-box mr-2"></i> Inventori Produk</h4>
            <div>
                <a href="dashboard.php" class="btn-header btn-kembali">
                    <i class="fas fa-arrow-left mr-2"></i> Dashboard
                </a>
                <a href="tambahProduk.php" class="btn-header btn-tambah shadow-sm">
                    <i class="fas fa-plus-circle mr-2"></i> Tambah Produk
                </a>
            </div>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover table-custom">
                <thead>
                    <tr class="text-center">
                        <th>ID</th>
                        <th class="text-left">Nama Produk</th>
                        <th>Harga</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row=mysqli_fetch_assoc($data)): ?>
                    <tr class="text-center">
                        <td class="text-muted small font-weight-bold"><?= $row['id_produk'] ?></td>
                        <td class="text-left font-weight-bold text-dark"><?= $row['nama_produk'] ?></td>
                        <td class="text-right">
                            <span class="text-secondary font-weight-bold">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></span>
                        </td>
                        <td>
                            <span class="badge-kategori"><?= $row['kategori'] ?></span>
                        </td>
                        <td>
                            <span class="<?= ($row['stok'] < 5) ? 'stok-low' : '' ?>">
                                <?= $row['stok'] ?> <small class="text-muted">Pcs</small>
                            </span>
                        </td>
                        <td>
                            <a href="editProduk.php?id=<?= $row['id_produk'] ?>" class="btn-aksi btn-ubah" title="Ubah Data">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="hapusProduk.php?id=<?= $row['id_produk'] ?>" 
                               class="btn-aksi btn-hapus" 
                               onclick="return confirm('Yakin ingin menghapus produk ini?');" 
                               title="Hapus Produk">
                                 <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    
                    <?php if(mysqli_num_rows($data) == 0): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">Belum ada produk terdaftar.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="text-center mt-3 mb-5">
        <small class="text-muted">© 2026 Airin Klinik </small>
    </div>
</div>

</body>
</html>