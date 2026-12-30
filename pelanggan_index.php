<?php 
include "koneksi.php";

$pelanggan = mysqli_query($conn, "SELECT * FROM pelanggan ORDER BY id_pelanggan ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Data Pelanggan - Airin Klinik</title>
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
        .btn-edit {  color: #d02090; border: none; border-radius: 8px; }
        .btn-edit:hover { background-color: #ffb6c1; }
        .btn-hapus {  color: #dc3545; border: none; border-radius: 8px; }
        .btn-hapus:hover { background-color: #f8d7da; }

        /* Badge for Gender */
        .badge-gender { background-color: #ffe4e1; color: #d02090; padding: 5px 12px; border-radius: 20px; font-size: 12px; }
    </style>
</head>
<body>

<div class="container">
    <div class="mb-3">
        <a href="dashboard.php" class="text-secondary" style="text-decoration: none;"><i class="fas fa-arrow-left"></i> Kembali ke Dashboard</a>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="m-0">Daftar Pelanggan Airin Klinik</h3>
        </div>
        <div class="card-body p-4">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="pink-text m-0">Total Pelanggan: <?= mysqli_num_rows($pelanggan); ?></h5>
                <a href="pelanggan_tambah.php" class="btn btn-tambah px-4 py-2">
                    <i class="fas fa-user-plus mr-2"></i> Tambah Pelanggan Baru
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-borderless">
                    <thead class="text-center">
                        <tr>
                            <th>ID</th>
                            <th>Nama Lengkap</th>
                            <th>Gender</th>
                            <th>No. Telepon</th>
                            <th>Email</th>
                            <th>Alamat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($p = mysqli_fetch_assoc($pelanggan)) { ?>
                        <tr>
                            <td class="text-center font-weight-bold"><?= $p['id_pelanggan'] ?></td>
                            <td class="pink-text"><?= $p['nama_pelanggan'] ?></td>
                            <td class="text-center">
                                <span class="badge-gender"><?= $p['jenis_kelamin'] ?></span>
                            </td>
                            <td><i class="fas fa-phone-alt mr-2 text-muted" style="font-size: 12px;"></i><?= $p['no_telp_pelanggan'] ?></td>
                            <td><i class="fas fa-envelope mr-2 text-muted" style="font-size: 12px;"></i><?= $p['email_pelanggan'] ?></td>
                            <td><small class="text-muted"><?= $p['alamat_pelanggan'] ?></small></td>
                            <td class="text-center">
                                <a href="pelanggan_edit.php?id=<?= $p['id_pelanggan'] ?>" class="btn btn-edit btn-sm mr-1">Edit</a>
                                <a href="pelanggan_hapus.php?id=<?= $p['id_pelanggan'] ?>" class="btn btn-hapus btn-sm" onclick="return confirm('Yakin ingin menghapus data pelanggan ini?');"> Hapus</a>
                            </td>
                        </tr>
                        <?php } ?>
                        
                        <?php if(mysqli_num_rows($pelanggan) == 0) : ?>
                            <tr><td colspan="7" class="text-center text-muted py-5">Belum ada data pelanggan terdaftar.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="text-center mt-4 text-muted">
        <small>© 2025 Management Airin Klinik Beauty</small>
    </div>
</div>

</body>
</html>