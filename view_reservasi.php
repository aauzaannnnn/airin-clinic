<?php
require 'koneksi.php';

// Ambil data reservasi dengan urutan terbaru
$query = "
    SELECT 
        id_reservasi,
        tgl_reservasi,
        id_pelanggan,
        id_pegawai,
        status_reservasi
    FROM reservasi
    ORDER BY id_reservasi desc
";

// Pastikan variabel koneksi menggunakan $conn sesuai file koneksireservasi.php Anda
$reservasi = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Data Reservasi - Airin Klinik</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            background-color: #fff;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        }
        .clinic-title {
            color: #ff69b4; /* Pink Airin Klinik */
            font-weight: bold;
            margin-top: 40px;
            margin-bottom: 5px;
            letter-spacing: 1px;
        }
        .sub-title {
            color: #6c757d;
            margin-bottom: 40px;
            font-size: 1rem;
        }
        .btn-pink {
            background-color: #ff69b4;
            color: white;
            border: none;
            border-radius: 20px;
            padding: 8px 20px;
            transition: 0.3s;
        }
        .btn-pink:hover {
            background-color: #e0559a;
            color: white;
        }
        /* Style untuk tombol dashboard */
        .btn-outline-pink {
            color: #ff69b4;
            border: 2px solid #ff69b4;
            border-radius: 20px;
            padding: 8px 20px;
            transition: 0.3s;
            background-color: transparent;
        }
        .btn-outline-pink:hover {
            background-color: #ff69b4;
            color: white;
            text-decoration: none;
        }
        .table thead th {
            border-top: none;
            border-bottom: 2px solid #ffdae9;
            color: #ff69b4;
            text-transform: uppercase;
            font-size: 0.85rem;
        }
        .table td {
            vertical-align: middle;
            border-top: 1px solid #f8f9fa;
        }
        .action-link {
            color: #ff69b4;
            font-weight: 500;
        }
        .action-link:hover {
            color: #e0559a;
            text-decoration: none;
        }
        .id-badge {
            background-color: #f8f9fa;
            padding: 4px 8px;
            border-radius: 5px;
            font-family: monospace;
            color: #6c757d;
        }
    </style>
</head>

<body>
<div class="container text-center">
    <h1 class="clinic-title">Airin Klinik</h1>
    <p class="sub-title">Daftar Antrean Reservasi Pelanggan</p>

    <div class="d-flex justify-content-between mb-4">
        <a href="dashboard.php" class="btn btn-outline-pink shadow-sm">
            <i class="fas fa-home"></i> Dashboard
        </a>
        
        <a href="form_reservasi.php" class="btn btn-pink shadow-sm">
            <i class="fas fa-plus"></i> Tambah Reservasi
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover text-left">
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID Reservasi</th>
                    <th>Tanggal</th>
                    <th>ID Pelanggan</th>
                    <th>ID Pegawai</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $no = 1;
            if (mysqli_num_rows($reservasi) > 0):
                while ($row = mysqli_fetch_assoc($reservasi)):
            ?>
                <tr>
                    <td class="text-muted"><?= $no++ ?></td>
                    <td><span class="id-badge"><?= $row['id_reservasi'] ?></span></td>
                    <td><?= date('d M Y', strtotime($row['tgl_reservasi'])) ?></td>
                    <td><?= $row['id_pelanggan'] ?></td>
                    <td><?= $row['id_pegawai'] ?></td>
                    <td>
                        <span class="badge badge-light border text-secondary px-3 py-2">
                            <?= $row['status_reservasi'] ?>
                        </span>
                    </td>
                    <td class="text-center">
                        <a href="detail_reservasi.php?id_reservasi=<?= $row['id_reservasi'] ?>" class="action-link">Detail</a>
                        <span class="text-light mx-1">|</span>
                        <a href="hapusreservasi.php?id=<?= $row['id_reservasi']; ?>" 
                           onclick="return confirm('Yakin ingin menghapus data ini?');" 
                           class="action-link text-secondary">Hapus</a>
                    </td>
                </tr>
            <?php
                endwhile;
            else:
            ?>
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">
                        Belum ada data reservasi yang tercatat.
                    </td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/js/bootstrap.min.js"></script>
</body>
</html>