<?php 
include "koneksi.php"; 

if (!isset($_GET['id'])) {
    header("location: pelanggan_index.php");
    exit;
}

$id = $_GET['id'];
// Menggunakan $conn sesuai file koneksi utama
$query_ambil = mysqli_query($conn, "SELECT * FROM pelanggan WHERE id_pelanggan='$id'");
$data = mysqli_fetch_assoc($query_ambil);

if (isset($_POST['update'])) {
    // Ambil data dan amankan
    $nama = mysqli_real_escape_string($conn, $_POST['nama_pelanggan']);
    $jk = $_POST['jenis_kelamin'];
    $telp = $_POST['no_telp_pelanggan'];
    $email = $_POST['email_pelanggan'];
    $tgl_lahir = $_POST['tanggal_lahir'];
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat_pelanggan']);

    // Pastikan menggunakan $conn (bukan $koneksi)
    $sql_update = "UPDATE pelanggan SET
                    nama_pelanggan='$nama',
                    jenis_kelamin='$jk',
                    no_telp_pelanggan='$telp',
                    email_pelanggan='$email',
                    tanggal_lahir='$tgl_lahir',
                    alamat_pelanggan='$alamat'
                  WHERE id_pelanggan='$id'";

    if (mysqli_query($conn, $sql_update)) {
        echo "<script>alert('Data berhasil diperbarui!');window.location='pelanggan_index.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Pelanggan - Airin Klinik</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { background-color: #fff0f5; font-family: 'Segoe UI', sans-serif; }
        .container { max-width: 600px; margin-top: 50px; margin-bottom: 50px; }
        .card { border: none; border-radius: 20px; box-shadow: 0 10px 25px rgba(255, 105, 180, 0.15); }
        .card-header { 
            background: linear-gradient(45deg, #ff69b4, #ffb6c1); 
            color: white; border-radius: 20px 20px 0 0 !important; 
            text-align: center; padding: 20px;
        }
        .pink-text { color: #ff1493; font-weight: bold; }
        .form-control { border-radius: 10px; border: 1px solid #ffb6c1; }
        .form-control:focus { border-color: #ff69b4; box-shadow: 0 0 5px rgba(255, 105, 180, 0.5); }
        .btn-update { background-color: #ff69b4; color: white; border-radius: 10px; border: none; font-weight: bold; padding: 10px 25px; transition: 0.3s; }
        .btn-update:hover { background-color: #db7093; transform: translateY(-2px); }
        .btn-back { border-radius: 10px; padding: 10px 25px; }
        label { font-weight: 600; color: #d02090; }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <div class="card-header">
            <h4 class="m-0"><i class="fas fa-user-edit mr-2"></i> Edit Data Pelanggan</h4>
        </div>
        <div class="card-body p-4">
            <form method="POST">
                <div class="form-group">
                    <label>ID Pelanggan</label>
                    <input type="text" value="<?= $data['id_pelanggan'] ?>" class="form-control bg-light" readonly>
                    <small class="text-muted">* ID tidak dapat diubah</small>
                </div>

                <div class="form-group">
                    <label>Nama Pelanggan</label>
                    <input type="text" name="nama_pelanggan" class="form-control" value="<?= $data['nama_pelanggan'] ?>" required>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-control" required>
                                <option value="L" <?= ($data['jenis_kelamin'] == 'L' ? 'selected' : '') ?>>Laki-Laki</option>
                                <option value="P" <?= ($data['jenis_kelamin'] == 'P' ? 'selected' : '') ?>>Perempuan</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" class="form-control" value="<?= $data['tanggal_lahir'] ?>" required>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>No Telepon</label>
                    <input type="text" name="no_telp_pelanggan" class="form-control" value="<?= $data['no_telp_pelanggan'] ?>" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email_pelanggan" class="form-control" value="<?= $data['email_pelanggan'] ?>" required>
                </div>

                <div class="form-group">
                    <label>Alamat Lengkap</label>
                    <textarea name="alamat_pelanggan" class="form-control" rows="3" required><?= $data['alamat_pelanggan'] ?></textarea>
                </div>

                <hr>
                <div class="d-flex justify-content-between">
                    <a href="pelanggan_index.php" class="btn btn-secondary btn-back">
                        <i class="fas fa-arrow-left mr-1"></i> Batal
                    </a>
                    <button type="submit" name="update" class="btn btn-update">
                        <i class="fas fa-save mr-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
    <p class="text-center mt-4 text-muted small">© 2025 Airin Klinik Beauty Management</p>
</div>

</body>
</html>