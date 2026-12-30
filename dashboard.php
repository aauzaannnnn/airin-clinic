<?php 
require 'koneksi.php'; 

// --- STATISTIK ---
// 1. Reservasi Hari Ini
$tgl_sekarang = date('Y-m-d');
$res_hari_ini = tampil("SELECT COUNT(*) as total FROM reservasi WHERE tgl_reservasi = '$tgl_sekarang'")[0]['total'];

// 2. Total Pelanggan
$total_pelanggan = tampil("SELECT COUNT(*) as total FROM pelanggan")[0]['total'];

// 3. Jumlah Layanan Tersedia
$total_layanan = tampil("SELECT COUNT(*) as total FROM layanan")[0]['total'];

// 4. Total Produk/Stok
$total_produk = tampil("SELECT COUNT(*) as total FROM produk")[0]['total'];

// --- DATA TABEL ---
// Ambil 5 Reservasi Terbaru
$reservasi_terbaru = tampil("SELECT r.id_reservasi, p.nama_pelanggan, r.tgl_reservasi, r.status_reservasi 
                             FROM reservasi r 
                             JOIN pelanggan p ON r.id_pelanggan = p.id_pelanggan 
                             ORDER BY r.tgl_reservasi DESC LIMIT 5");

// Ambil 5 Layanan Terpopuler (berdasarkan jumlah dipesan)
$layanan_populer = tampil("SELECT l.nama_layanan, COUNT(dl.id_layanan) as total 
                           FROM detail_layanan dl 
                           JOIN layanan l ON dl.id_layanan = l.id_layanan 
                           GROUP BY dl.id_layanan 
                           ORDER BY total DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Premium - Airin Klinik</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        :root {
            --pink-primary: #ff69b4;
            --pink-dark: #ff1493;
            --pink-soft: #fff0f5;
            --sidebar-width: 260px;
        }

        body { background-color: #fcf1f5; font-family: 'Segoe UI', Roboto, sans-serif; overflow-x: hidden; }

        /* Sidebar Styling */
        #sidebar { 
            width: var(--sidebar-width); 
            height: 100vh; 
            position: fixed; 
            background: white; 
            box-shadow: 4px 0 10px rgba(0,0,0,0.03);
            z-index: 1000;
            /* Perbaikan Scroll Sidebar */
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: #ffb6c1 transparent;
        }

        /* Custom Scrollbar untuk Sidebar (Chrome/Safari/Edge) */
        #sidebar::-webkit-scrollbar {
            width: 6px;
        }
        #sidebar::-webkit-scrollbar-thumb {
            background-color: #ffb6c1;
            border-radius: 10px;
        }

        .sidebar-header { padding: 30px 20px; text-align: center; border-bottom: 1px solid #f8f9fa; }
        .sidebar-header h4 { color: var(--pink-primary); font-weight: 800; letter-spacing: 1px; }
        
        .nav-link { 
            padding: 12px 25px; 
            color: #6c757d; 
            font-weight: 500; 
            transition: 0.2s;
            display: flex;
            align-items: center;
        }
        .nav-link i { width: 30px; font-size: 1.1rem; }
        .nav-link:hover, .nav-link.active { 
            background: var(--pink-soft); 
            color: var(--pink-dark); 
            border-right: 4px solid var(--pink-dark);
            text-decoration: none;
        }
        .menu-heading { 
            padding: 20px 25px 5px; 
            font-size: 0.7rem; 
            text-transform: uppercase; 
            color: #adb5bd; 
            font-weight: 700; 
        }

        /* Spasi bawah agar menu terakhir tidak terpotong */
        .nav.flex-column { padding-bottom: 40px; }

        /* Main Content */
        #content { margin-left: var(--sidebar-width); width: calc(100% - var(--sidebar-width)); padding: 40px; }

        /* Cards */
        .card-stat { 
            border: none; 
            border-radius: 20px; 
            padding: 25px; 
            transition: 0.3s;
            background: white;
            box-shadow: 0 10px 20px rgba(255, 105, 180, 0.05);
        }
        .card-stat:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(255, 105, 180, 0.1); }
        .icon-box { 
            width: 55px; height: 55px; 
            border-radius: 15px; 
            display: flex; align-items: center; justify-content: center; 
            font-size: 1.5rem;
        }
        .bg-pink-gradient { background: linear-gradient(45deg, var(--pink-primary), #ff85c0); color: white; }
        
        .table-custom { border: none; border-radius: 15px; overflow: hidden; background: white; }
        .table-custom thead { background: var(--pink-soft); color: var(--pink-dark); }
        .badge-status { border-radius: 8px; padding: 6px 12px; font-size: 0.75rem; }
        .text-pink { color: var(--pink-primary); }
    </style>
</head>
<body>

<div id="sidebar">
    <div class="sidebar-header">
        <h4>AIRIN <span style="font-weight: 300;">KLINIK</span></h4>
        <span class="badge badge-pill badge-light text-muted">Admin Panel</span>
    </div>
    
    <div class="nav flex-column mt-3">
        <a href="dashboard.php" class="nav-link active"><i class="fas fa-th-large"></i> Dashboard</a>
        
        <div class="menu-heading">Operasional</div>
        <a href="view_reservasi.php" class="nav-link"><i class="fas fa-calendar-alt"></i> Reservasi</a>
        <a href="tampilLayanan.php" class="nav-link"><i class="fas fa-concierge-bell"></i> Layanan Jasa</a>
        <a href="tampilProduk.php" class="nav-link"><i class="fas fa-box"></i> Produk & Stok</a>
        
        <div class="menu-heading">Transaksi</div>
        <a href="penjualan_index.php" class="nav-link"><i class="fas fa-shopping-bag"></i> Penjualan</a>
        <a href="viewPembelian.php" class="nav-link"><i class="fas fa-cart-arrow-down"></i> Pembelian</a>
        <a href="viewpembayaran.php" class="nav-link"><i class="fas fa-money-bill-wave"></i> Pembayaran</a>
        <a href="retur_index.php" class="nav-link"><i class="fas fa-undo"></i> Retur Produk </a>
        
        <div class="menu-heading">Laporan</div>
        <a href="laporan_reservasi.php" class="nav-link"><i class="fas fa-chart-pie"></i> Laporan Reservasi</a>
        <a href="laporan_pembelian.php" class="nav-link"><i class="fas fa-chart-line"></i> Analisis Pembelian</a>
        <a href="laporan_penjualan.php" class="nav-link"><i class="fas fa-chart-line"></i> Analisis Penjualan</a>
        <a href="laporan_retur_pelanggan.php" class="nav-link"><i class="fas fa-undo"></i> Laporan Retur</a>
        <a href="laporan_pembayaran.php" class="nav-link"><i class="fas fa-file-invoice-dollar"></i> Analisis Pembayaran</a>
        <a href="laporan_jurnalumum.php" class="nav-link"><i class="fas fa-book"></i> Laporan Jurnal Umum</a>
        
        <div class="menu-heading">Sistem</div>
        <a href="pelanggan_index.php" class="nav-link"><i class="fas fa-truck"></i>Daftar Pelanggan</a>
        <a href="viewVendor.php" class="nav-link"><i class="fas fa-truck"></i> Vendor</a>
        <a href="tampilcoa.php" class="nav-link"><i class="fas fa-book"></i> COA</a>
        <a href="login.php" class="nav-link text-danger"><i class="fas fa-sign-out-alt"></i> Keluar</a>
    </div>
</div>

<div id="content">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="font-weight-bold">Halo, Admin! ✨</h2>
            <p class="text-muted">Inilah ringkasan aktivitas klinik hari ini.</p>
        </div>
        <button class="btn btn-white shadow-sm rounded-pill px-4 py-2" onclick="location.reload()">
            <i class="fas fa-sync-alt mr-2 text-pink"></i> Refresh Data
        </button>
    </div>

    <div class="row mb-5">
        <div class="col-md-3">
            <div class="card-stat">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted small text-uppercase">Reservasi Hari Ini</h6>
                        <h3 class="font-weight-bold mb-0"><?= $res_hari_ini ?></h3>
                    </div>
                    <div class="icon-box bg-pink-gradient"><i class="fas fa-calendar-check"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-stat">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted small text-uppercase">Total Layanan</h6>
                        <h3 class="font-weight-bold mb-0"><?= $total_layanan ?></h3>
                    </div>
                    <div class="icon-box" style="background: #e3f2fd; color: #2196f3;"><i class="fas fa-spa"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-stat">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted small text-uppercase">Stok Produk</h6>
                        <h3 class="font-weight-bold mb-0"><?= $total_produk ?></h3>
                    </div>
                    <div class="icon-box" style="background: #fff8e1; color: #ffc107;"><i class="fas fa-boxes"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-stat">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted small text-uppercase">Pelanggan</h6>
                        <h3 class="font-weight-bold mb-0"><?= $total_pelanggan ?></h3>
                    </div>
                    <div class="icon-box" style="background: #f3e5f5; color: #9c27b0;"><i class="fas fa-users"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8 mb-4">
            <div class="card table-custom shadow-sm p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="font-weight-bold">📅 Reservasi Terbaru</h5>
                    <a href="view_reservasi.php" class="btn btn-sm btn-light text-pink">Lihat Semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Pelanggan</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($reservasi_terbaru as $res): ?>
                            <tr>
                                <td class="font-weight-bold">#<?= $res['id_reservasi'] ?></td>
                                <td><?= $res['nama_pelanggan'] ?></td>
                                <td><?= date('d M Y', strtotime($res['tgl_reservasi'])) ?></td>
                                <td>
                                    <span class="badge badge-status bg-pink-soft text-pink">
                                        <?= $res['status_reservasi'] ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4 mb-4">
            <div class="card table-custom shadow-sm p-4">
                <h5 class="font-weight-bold mb-4">🏆 Layanan Terlaris</h5>
                <ul class="list-unstyled">
                    <?php 
                    $colors = ['#ff1493', '#ff69b4', '#ff85c0', '#ffa3d1', '#ffc2e2'];
                    $i = 0;
                    foreach($layanan_populer as $lp): 
                    ?>
                    <li class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="small font-weight-bold"><?= $lp['nama_layanan'] ?></span>
                            <span class="badge badge-pill bg-light text-muted"><?= $lp['total'] ?>x</span>
                        </div>
                        <div class="progress" style="height: 8px; border-radius: 10px;">
                            <div class="progress-bar" role="progressbar" 
                                 style="width: <?= ($lp['total']*10) ?>%; background-color: <?= $colors[$i % 5] ?>;"></div>
                        </div>
                    </li>
                    <?php $i++; endforeach; ?>
                </ul>
                <div class="text-center mt-2">
                    <a href="tampilLayanan.php" class="btn btn-sm btn-outline-pink btn-block" style="border-color: var(--pink-primary); color: var(--pink-primary); border-radius: 10px;">Kelola Semua Layanan</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>