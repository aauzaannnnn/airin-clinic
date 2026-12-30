<?php
include 'koneksi.php';

if (isset($_POST['submit'])) {

    $kode_vendor = $_POST['kode_vendor'];
    $nama        = $_POST['nama'];
    $alamat      = $_POST['alamat'];

    $query = "INSERT INTO vendor (kode_vendor, nama, alamat)
              VALUES ('$kode_vendor', '$nama', '$alamat')";

    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('Vendor berhasil ditambahkan! ✨');
                window.location.href = 'viewVendor.php';
              </script>";
        exit;
    } else {
        echo "<script>
                alert('Gagal menambahkan vendor. Pastikan Kode Vendor belum digunakan.');
                window.history.back();
              </script>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Vendor - Airin Klinik</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
        body { background-color: #fff5f8; font-family: 'Segoe UI', sans-serif; }
        .card { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(255, 20, 147, 0.1); }
        .card-header { background: #ff1493; color: white; border-radius: 20px 20px 0 0 !important; font-weight: bold; border: none; }
        .btn-pink { background: #ff1493; color: white; border-radius: 12px; font-weight: 600; border: none; padding: 10px 25px; transition: 0.3s; }
        .btn-pink:hover { background: #c71585; color: white; transform: translateY(-2px); }
        .btn-cancel { background: #fff0f5; color: #db7093; border-radius: 12px; font-weight: 600; padding: 10px 25px; transition: 0.3s; text-decoration: none; display: inline-block; }
        .btn-cancel:hover { background: #ffd1dc; color: #d02090; text-decoration: none; }
        .form-control { border-radius: 10px; border: 1px solid #ffdae9; padding: 12px; }
        .form-control:focus { border-color: #ff69b4; box-shadow: 0 0 0 0.2rem rgba(255, 105, 180, 0.25); }
        .back-link { color: #6c757d; text-decoration: none; font-weight: 500; transition: 0.3s; }
        .back-link:hover { color: #ff1493; text-decoration: none; }
    </style>
</head>
<body>

<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h5 class="mb-0"><i class="fas fa-plus-circle mr-2"></i> Tambah Vendor Baru</h5>
                </div>

                <div class="card-body p-4">
                    <form method="POST">
                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-secondary small text-uppercase">Kode Vendor</label>
                            <input type="text" name="kode_vendor" class="form-control" placeholder="Contoh: VND001" required>
                        </div>

                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-secondary small text-uppercase">Nama Vendor / Perusahaan</label>
                            <input type="text" name="nama" class="form-control" placeholder="Masukkan nama vendor..." required>
                        </div>

                        <div class="form-group mb-4">
                            <label class="font-weight-bold text-secondary small text-uppercase">Alamat Lengkap</label>
                            <textarea name="alamat" class="form-control" rows="3" placeholder="Masukkan alamat mitra vendor..." required></textarea>
                        </div>

                        <div class="mt-4 d-flex justify-content-between">
                            <a href="viewVendor.php" class="btn-cancel">
                                <i class="fas fa-times mr-1"></i> Batal
                            </a>
                            <button type="submit" name="submit" class="btn btn-pink">
                                <i class="fas fa-save mr-1"></i> Simpan Vendor
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <div class="text-center mt-4 text-muted small">
                © 2025 Airin Klinik Beauty Management
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>