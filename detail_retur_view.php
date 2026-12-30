<?php
// 1. Sertakan file koneksi database
include 'koneksi.php';

// Cek apakah ID Retur ada di URL
if (!isset($_GET['id'])) {
    die("Error: ID Retur tidak ditemukan.");
}

// Ambil dan bersihkan ID Retur (Gunakan $conn sesuai file pertama)
$id_retur = mysqli_real_escape_string($conn, $_GET['id']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Retur Produk - Airin Klinik</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { background-color: #fff0f5; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .container { margin-top: 50px; margin-bottom: 50px; }
        
        /* Card Styling */
        .card { border: none; border-radius: 20px; box-shadow: 0 10px 20px rgba(255, 105, 180, 0.1); overflow: hidden; }
        .card-header { 
            background: linear-gradient(45deg, #ff69b4, #ffb6c1); 
            color: white; 
            border: none; 
            padding: 20px; 
            font-weight: bold; 
        }

        /* Info Styling */
        .info-label { color: #ff1493; font-weight: bold; font-size: 0.9rem; margin-bottom: 2px; }
        .info-value { color: #555; font-size: 1.1rem; margin-bottom: 15px; }

        /* Table Styling */
        .table thead { background-color: #ffd1dc; color: #d02090; }
        .table-hover tbody tr:hover { background-color: #fff9fb; }
        .pink-text { color: #ff1493; font-weight: bold; }
        
        /* Footer Table */
        .total-row { background-color: #fff0f5 !important; color: #d02090; font-size: 1.1rem; }

        /* Button Styling */
        .btn-kembali { background-color: #ff69b4; color: white; border-radius: 10px; font-weight: bold; transition: 0.3s; border: none; }
        .btn-kembali:hover { background-color: #db7093; color: white; transform: translateX(-5px); }
        
        .badge-id { background-color: rgba(255, 255, 255, 0.2); color: white; padding: 5px 15px; border-radius: 15px; font-size: 0.9rem; }
    </style>
</head>
<body>

<div class="container">
    <div class="mb-3">
        <a href="retur_index.php" class="text-secondary" style="text-decoration: none;">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar Retur
        </a>
    </div>

    <?php
    // Query untuk mengambil data utama Retur dan Pelanggan
    $query_header = "
        SELECT r.id_retur, r.tgl_retur, p.nama_pelanggan, p.id_pelanggan, p.no_telp_pelanggan
        FROM retur r
        JOIN pelanggan p ON r.id_pelanggan = p.id_pelanggan
        WHERE r.id_retur = '$id_retur'
    ";
    
    $result_header = mysqli_query($conn, $query_header);
    $data_header = mysqli_fetch_assoc($result_header);

    if ($data_header) {
    ?>
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="m-0"><i class="fas fa-file-invoice mr-2"></i> Detail Retur Produk</h3>
                <span class="badge-id">ID: <?php echo $data_header['id_retur']; ?></span>
            </div>
            <div class="card-body p-4">
                <div class="row mb-4 border-bottom pb-3">
                    <div class="col-md-4">
                        <div class="info-label"><i class="fas fa-calendar-day mr-1"></i> Tanggal Retur</div>
                        <div class="info-value"><?php echo date('d F Y', strtotime($data_header['tgl_retur'])); ?></div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-label"><i class="fas fa-user mr-1"></i> Nama Pelanggan</div>
                        <div class="info-value"><?php echo $data_header['nama_pelanggan']; ?> <small class="text-muted">(#<?php echo $data_header['id_pelanggan']; ?>)</small></div>
                    </div>
                    <div class="col-md-4 text-md-right">
                        <div class="info-label"><i class="fas fa-phone mr-1"></i> Kontak</div>
                        <div class="info-value"><?php echo $data_header['no_telp_pelanggan']; ?></div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-borderless table-hover">
                        <thead class="text-center">
                            <tr>
                                <th width="5%">No</th>
                                <th>ID Penjualan</th>
                                <th>Nama Produk</th>
                                <th>Jumlah</th>
                                <th class="text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query_detail = "
                                SELECT dr.id_penjualan, pr.nama_produk, dr.jumlah, dr.subtotal
                                FROM detail_retur dr
                                JOIN produk pr ON dr.id_produk = pr.id_produk
                                WHERE dr.id_retur = '$id_retur'
                            ";
                            $result_detail = mysqli_query($conn, $query_detail);
                            $no = 1;
                            $total_retur = 0;

                            while ($data_detail = mysqli_fetch_assoc($result_detail)) {
                                $total_retur += $data_detail['subtotal'];
                            ?>
                            <tr>
                                <td class="text-center font-weight-bold text-muted"><?php echo $no++; ?></td>
                                <td class="text-center"><span class="badge badge-light"><?php echo $data_detail['id_penjualan']; ?></span></td>
                                <td class="pink-text"><?php echo htmlspecialchars($data_detail['nama_produk']); ?></td>
                                <td class="text-center"><?php echo number_format($data_detail['jumlah']); ?> Pcs</td>
                                <td class="text-right font-weight-bold">Rp <?php echo number_format($data_detail['subtotal'], 0, ',', '.'); ?></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                        <tfoot>
                            <tr class="total-row">
                                <td colspan="4" class="text-right font-weight-bold py-3">TOTAL NILAI RETUR :</td>
                                <td class="text-right font-weight-bold py-3" style="font-size: 1.3rem;">
                                    Rp <?php echo number_format($total_retur, 0, ',', '.'); ?>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="mt-4 text-right">
                    <button onclick="window.print()" class="btn btn-outline-secondary px-4 mr-2">
                        <i class="fas fa-print mr-2"></i> Cetak Detail
                    </button>
                    <a href="retur_index.php" class="btn btn-kembali px-4 py-2">
                        Selesai & Tutup
                    </a>
                </div>
            </div>
        </div>
    <?php
    } else {
        echo "<div class='alert alert-danger border-0 shadow-sm' style='border-radius:15px;'>
                <i class='fas fa-exclamation-circle mr-2'></i> Data Retur dengan ID <strong>$id_retur</strong> tidak ditemukan.
              </div>";
    }
    mysqli_close($conn);
    ?>

    <div class="text-center mt-4 text-muted">
        <small>© 2025 Management Airin Klinik Beauty</small>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>