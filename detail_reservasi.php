<?php
include "koneksi.php";

// Ambil ID dari URL
$id = $_GET['id_reservasi'];

// Panggil fungsi untuk mendapatkan data detail
$data = GetDataDetailReservasi($id);

// Jika data benar-benar kosong (ID tidak valid)
if (empty($data)) {
    echo "<script>alert('Data tidak ditemukan!'); window.location.href='view_reservasi.php';</script>";
    exit;
}

// Data pertama digunakan untuk info umum (Nama Pelanggan & Tanggal)
$info = $data[0];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Detail Reservasi - Airin Klinik</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .card { border: none; box-shadow: 0 0 20px rgba(255,105,180,0.15); border-radius: 15px; }
        .pink-text { color: #ff69b4; font-weight: bold; }
        .btn-pink { background-color: #ff69b4; color: white; border-radius: 20px; font-weight: 600; transition: 0.3s; }
        .btn-pink:hover { background-color: #e0559a; color: white; transform: translateY(-2px); }
        .table thead th { border-top: none; color: #6c757d; font-size: 0.9rem; text-transform: uppercase; }
        .total-row { background-color: #fff0f6; }
    </style>
</head>
<body>
<div class="container mt-5">
    <div class="card p-4 mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="pink-text m-0">Detail Reservasi #<?= $info['id_reservasi']; ?></h4>
        </div>

        <div class="row mb-4">
            <div class="col-md-6">
                <p class="text-muted mb-1">Nama Pelanggan</p>
                <h5><?= $info['nama_pelanggan']; ?></h5>
            </div>
            <div class="col-md-6 text-md-right">
                <p class="text-muted mb-1">Tanggal Reservasi</p>
                <h5><?= date('d F Y', strtotime($info['tgl_reservasi'])); ?></h5>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Layanan yang Diambil</th>
                        <th class="text-right">Harga</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $total = 0; 
                    $ada_layanan = false;
                    foreach($data as $layanan) : 
                        // Jika nama_layanan null karena LEFT JOIN (belum ada rincian)
                        if (!empty($layanan['nama_layanan'])) :
                            $ada_layanan = true;
                            $total += $layanan['harga']; 
                    ?>
                        <tr>
                            <td><?= $layanan['nama_layanan']; ?></td>
                            <td class="price-text"><?= "Rp " . number_format($layanan["harga"], 0, ',', '.'); ?></td>
                        </tr>
                    <?php 
                        endif;
                    endforeach; 

                    if (!$ada_layanan) : ?>
                        <tr>
                            <td colspan="2" class="text-center py-4 text-muted">
                                <em>Belum ada layanan yang dipilih untuk reservasi ini.</em>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
                <?php if ($ada_layanan) : ?>
                <tfoot>
                    <tr class="total-row">
                        <th class="pink-text">TOTAL ESTIMASI</th>
                        <th class="text-right pink-text"><?= "Rp " . number_format($total, 0, ',', '.'); ?></th>
                    </tr>
                </tfoot>
                <?php endif; ?>
            </table>
        </div>

        <div class="mt-4 border-top pt-3">
            <a href="view_reservasi.php" class="btn btn-outline-secondary btn-sm px-4">Kembali ke Daftar Reservasi</a>
        </div>
    </div>
</div>
</body>
</html>
