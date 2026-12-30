<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $kode_vendor = $_GET['id'];

    $query = "SELECT * FROM vendor WHERE kode_vendor='$kode_vendor'";
    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_assoc($result);

    if (!$data) {
        header("Location: viewVendor.php");
        exit;
    }

    if (isset($_POST['update'])) {
        $nama   = $_POST['nama'];
        $alamat = $_POST['alamat'];

        $query_update = "UPDATE vendor 
                         SET nama='$nama', alamat='$alamat' 
                         WHERE kode_vendor='$kode_vendor'";

        if (mysqli_query($conn, $query_update)) {
            echo "<script> 
                    alert('Data vendor berhasil diperbarui! ✨'); 
                    window.location.href = 'viewVendor.php';
                  </script>";
            exit;
        } else {
            echo "<script> alert('Gagal update vendor'); </script>";
        }
    }
} else {
    header("Location: viewVendor.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Vendor - Airin Klinik</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
        body { background-color: #fff5f8; font-family: 'Segoe UI', sans-serif; }
        .card { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(255, 20, 147, 0.1); }
        .card-header { background: #ff1493; color: white; border-radius: 20px 20px 0 0 !important; font-weight: bold; border: none; }
        .btn-pink { background: #ff1493; color: white; border-radius: 12px; font-weight: 600; border: none; padding: 10px 25px; transition: 0.3s; }
        .btn-pink:hover { background: #c71585; color: white; transform: translateY(-2px); }
        .btn-cancel { background: #fff0f5; color: #db7093; border-radius: 12px; font-weight: 600; padding: 10px 25px; transition: 0.3s; text-decoration: none; }
        .btn-cancel:hover { background: #ffd1dc; color: #d02090; text-decoration: none; }
        .form-control { border-radius: 10px; border: 1px solid #ffdae9; padding: 12px; background-color: #f8f9fa; }
        .form-control:focus { background-color: #fff; border-color: #ff69b4; box-shadow: 0 0 0 0.2rem rgba(255, 105, 180, 0.25); }
        .back-link { color: #6c757d; text-decoration: none; font-weight: 500; transition: 0.3s; }
        .back-link:hover { color: #ff1493; text-decoration: none; }
        .readonly-input { background-color: #eee !important; cursor: not-allowed; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header py-3">
                    <h5 class="mb-0"><i class="fas fa-edit mr-2"></i> Edit Informasi Vendor</h5>
                </div>

                <div class="card-body p-4">
                    <form method="POST">
                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-secondary small text-uppercase">Kode Vendor (ID)</label>
                            <input type="text" class="form-control readonly-input" value="<?= $data['kode_vendor']; ?>" readonly>
                            <small class="text-muted text-italic">*Kode vendor tidak dapat diubah</small>
                        </div>

                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-secondary small text-uppercase">Nama Vendor / Perusahaan</label>
                            <input type="text" name="nama" class="form-control" value="<?= $data['nama']; ?>" required>
                        </div>

                        <div class="form-group mb-4">
                            <label class="font-weight-bold text-secondary small text-uppercase">Alamat Lengkap</label>
                            <textarea name="alamat" class="form-control" rows="3" required><?= $data['alamat']; ?></textarea>
                        </div>

                        <div class="mt-4 d-flex justify-content-between">
                            <a href="viewVendor.php" class="btn-cancel">
                                <i class="fas fa-arrow-left mr-1"></i> Kembali
                            </a>
                            <button type="submit" name="update" class="btn btn-pink">
                                <i class="fas fa-check-circle mr-1"></i> Perbarui Data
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