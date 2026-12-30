<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar COA - Airin Klinik</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { background-color: #fff5f8; font-family: 'Segoe UI', sans-serif; }
        .card { border-radius: 15px; border: none; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .card-header { background: #ff1493 !important; color: white !important; font-weight: bold; border-radius: 15px 15px 0 0 !important; }
        .btn-pink { background: #ff1493; color: white; border-radius: 8px; }
        .btn-pink:hover { background: #c71585; color: white; }
        .table thead { background-color: #fce4ec; }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="m-0">DATA CHART OF ACCOUNT (COA)</h4>
            <div>
                <a href="dashboard.php" class="btn btn-outline-light btn-sm mr-2">
                    <i class="fas fa-arrow-left"></i> kembali ke Dashboard
                </a>
                <a href="tambahcoa.php" class="btn btn-light btn-sm">
                    <i class="fas fa-plus"></i> Tambah Akun
                </a>
            </div>
        </div>
        <div class="card-body">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No. Akun</th>
                        <th>Nama Akun</th>
                        <th>Header Akun</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = mysqli_query($conn, "SELECT * FROM coa ORDER BY no_akun ASC");
                    while($row = mysqli_fetch_assoc($sql)) {
                    ?>
                    <tr>
                        <td><?= $row['no_akun']; ?></td>
                        <td><?= $row['nama_akun']; ?></td>
                        <td><?= $row['header_akun'] ?? '-'; ?></td>
                        <td class="text-center">
                            <a href="editcoa.php?id=<?= $row['no_akun']; ?>" class="btn btn-warning btn-sm text-white">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="hapuscoa.php?id=<?= $row['no_akun']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">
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
</body>
</html>