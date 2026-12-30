<?php
// Koneksi ke database
require 'koneksi.php';

// Ambil data dari tabel layanan
$layanan = tampil("SELECT * FROM layanan");
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Daftar Layanan - Airin Klinik</title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
      body {
        background-color: #fff0f5; /* Soft Pink Background */
        font-family: 'Segoe UI', sans-serif;
        padding-top: 40px;
        padding-bottom: 50px;
      }

      /* Container Styling */
      .main-card {
        background: white;
        border: none;
        border-radius: 25px;
        box-shadow: 0 15px 35px rgba(255, 105, 180, 0.1);
        overflow: hidden;
      }

      /* Header Styling */
      .custom-header {
        background: linear-gradient(135deg, #ff69b4, #ffb6c1);
        padding: 30px;
        color: white;
        text-align: center;
      }
      .custom-header h2 { font-weight: 700; letter-spacing: 1px; }

      /* Button Styling */
      .btn-tambah {
        background-color: #ff69b4;
        color: white;
        border-radius: 15px;
        padding: 10px 25px;
        font-weight: 600;
        transition: 0.3s;
        border: none;
      }
      .btn-tambah:hover {
        background-color: #db7093;
        color: white;
        transform: scale(1.02);
      }

      /* Table Styling */
      .table { margin-bottom: 0; }
      .table thead th {
        background-color: #fff9fb;
        border: none;
        color: #ff1493;
        text-transform: uppercase;
        font-size: 0.85rem;
        padding: 20px;
      }
      .table td {
        vertical-align: middle;
        padding: 18px;
        border-top: 1px solid #fff0f5;
        color: #555;
      }
      .table tbody tr:hover { background-color: #fffcfd; }

      /* Component Styling */
      .price-box {
        color: #ff1493;
        font-weight: bold;
        background: #fff0f5;
        padding: 6px 15px;
        border-radius: 10px;
        display: inline-block;
      }
      .duration-badge {
        color: #6c757d;
        background: #f8f9fa;
        padding: 5px 12px;
        border-radius: 8px;
        font-size: 0.9rem;
        border: 1px solid #eee;
      }
      .action-icon {
        font-size: 1.1rem;
        transition: 0.2s;
        margin: 0 8px;
      }
      .edit-icon { color: #ff69b4; }
      .delete-icon { color: #dc3545; }
      .action-icon:hover { opacity: 0.7; transform: translateY(-2px); }
    </style>
  </head>
  <body>

    <div class="container">
      <div class="mb-4 d-flex justify-content-between align-items-center">
        <a href="dashboard.php" class="text-secondary" style="text-decoration: none;">
            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
        </a>
      </div>

      <div class="main-card">
        <div class="custom-header">
          <h2><i class="fas fa-spa"></i> Data Layanan Perawatan</h2>
        </div>

        <div class="p-4">
          <div class="d-flex justify-content-between align-items-center mb-4">
            <a href="tambahLayanan.php" class="btn btn-tambah shadow-sm">
                <i class="fas fa-plus mr-2"></i> Tambah Layanan
            </a>
          </div>

          <div class="table-responsive">
            <table class="table">
              <thead class="text-center">
                <tr>
                  <th>No</th>
                  <th>ID</th>
                  <th class="text-left">Nama Layanan</th>
                  <th>Durasi</th>
                  <th>Harga Satuan</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody class="text-center">
                <?php $i = 1; foreach($layanan as $row): ?>
                <tr>
                  <td class="text-muted"><?= $i++; ?></td>
                  <td><span class="text-secondary small">#<?= $row["id_layanan"]; ?></span></td>
                  <td class="text-left font-weight-bold"><?= $row["nama_layanan"]; ?></td>
                  <td>
                    <span class="duration-badge">
                        <i class="far fa-clock mr-1"></i> <?= $row["durasi"]; ?> menit
                    </span>
                  </td>
                  <td>
                    <span class="price-box">
                        Rp <?= number_format($row["harga"], 0, ',', '.'); ?>
                    </span>
                  </td>
                  <td>
                    <a href="ubahLayanan.php?id=<?= $row['id_layanan']; ?>" class="action-icon edit-icon" title="Edit">
                        <i class="fas fa-edit"></i>
                    </a>
                    <a href="hapusLayanan.php?id=<?= $row['id_layanan']; ?>" class="action-icon delete-icon" title="Hapus" onclick="return confirm('Yakin ingin menghapus layanan ini?');">
                        <i class="fas fa-trash-alt"></i>
                    </a>
                  </td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <p class="text-center mt-4 text-muted small">
        © 2025 Airin Klinik Beauty 
      </p>
    </div>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/js/bootstrap.min.js"></script>
  </body>
</html>