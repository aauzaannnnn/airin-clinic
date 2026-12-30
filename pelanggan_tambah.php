<?php 
include "koneksi.php";

// Logika Penomoran Otomatis (PLG001, PLG002, dst)
$query = mysqli_query($conn, "SELECT id_pelanggan FROM pelanggan ORDER BY id_pelanggan DESC LIMIT 1");
$data  = mysqli_fetch_assoc($query);

if ($data) {
    $no = substr($data['id_pelanggan'], 3, 3);
    $no++;
    $idBaru = "ACM" . str_pad($no, 3, "0", STR_PAD_LEFT);
} else {
    $idBaru = "ACM001"; 
}

if (isset($_POST['simpan'])) {
    // Amankan data input
    $id_pel       = mysqli_real_escape_string($conn, $_POST['id_pelanggan']);
    $nama_pel     = mysqli_real_escape_string($conn, $_POST['nama_pelanggan']);
    $jk           = $_POST['jenis_kelamin'];
    $telp         = $_POST['no_telp_pelanggan'];
    $email        = $_POST['email_pelanggan'];
    $tgl_lahir    = $_POST['tanggal_lahir'];
    $alamat       = mysqli_real_escape_string($conn, $_POST['alamat_pelanggan']);

    // Gunakan $conn sesuai variabel di koneksi.php
    $sql = "INSERT INTO pelanggan (id_pelanggan, nama_pelanggan, jenis_kelamin, no_telp_pelanggan, alamat_pelanggan, tanggal_lahir, email_pelanggan) 
            VALUES ('$id_pel', '$nama_pel', '$jk', '$telp', '$alamat', '$tgl_lahir', '$email')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Pelanggan berhasil ditambahkan! ✨');
                window.location='pelanggan_index.php';
              </script>";
    } else {
        echo "Gagal menyimpan: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Tambah Pelanggan - Airin Klinik</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { background-color: #fff0f5; font-family: 'Segoe UI', sans-serif; }
        .container { max-width: 600px; margin-top: 50px; margin-bottom: 50px; }
        .card { border: none; border-radius: 20px; box-shadow: 0 10px 25px rgba(255, 105, 180, 0.15); }
        .card-header { 
            background: linear-gradient(45deg, #ff69b4, #ffb6c1); 
            color: white; border-radius: 20px 20px 0 0 !important; 
            text-align: center; padding: 25px;
        }
        .form-control { border-radius: 10px; border: 1px solid #ffb6c1; }
        .form-control:focus { border-color: #ff69b4; box-shadow: 0 0 5px rgba(255, 105, 180, 0.5); }
        .btn-simpan { background-color: #ff69b4; color: white; border-radius: 10px; border: none; font-weight: bold; padding: 12px; transition: 0.3s; }
        .btn-simpan:hover { background-color: #db7093; transform: translateY(-2px); box-shadow: 0 5px 10px rgba(219, 112, 147, 0.4); }
        .btn-back { border-radius: 10px; padding: 12px; color: #ff69b4; border: 1px solid #ff69b4; }
        .btn-back:hover { background-color: #fff0f5; color: #db7093; }
        label { font-weight: 600; color: #d02090; }
        .input-group-text { background-color: #ffd1dc; border: 1px solid #ffb6c1; color: #d02090; border-radius: 10px 0 0 10px; }
        .rounded-right { border-radius: 0 10px 10px 0 !important; }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <div class="card-header">
            <h3 class="m-0"><i class="fas fa-user-plus mr-2"></i> Tambah Pelanggan Baru</h3>
            <small>Lengkapi data diri pelanggan dengan benar</small>
        </div>
        <div class="card-body p-4">
            <form method="POST">
                
                <div class="form-group">
                    <label>ID Pelanggan</label>
                    <input type="text" name="id_pelanggan" class="form-control bg-light font-weight-bold" value="<?= $idBaru ?>" readonly>
                </div>

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama_pelanggan" class="form-control" placeholder="Contoh: Siti Aminah" required>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-control" required>
                                <option disabled selected value="">Pilih...</option>
                                <option value="L">Laki-Laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" class="form-control" required>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>No. Telepon / WhatsApp</label>
                    <input type="text" name="no_telp_pelanggan" class="form-control" placeholder="0812xxxx" required>
                </div>

                <div class="form-group">
                    <label>Alamat Email</label>
                    <input type="email" name="email_pelanggan" class="form-control" placeholder="email@contoh.com" required>
                </div>

                <div class="form-group">
                    <label>Alamat Domisili</label>
                    <textarea name="alamat_pelanggan" class="form-control" rows="3" placeholder="Jl. Kecantikan No. 123..." required></textarea>
                </div>

                <div class="row mt-4">
                    <div class="col-6">
                        <a href="pelanggan_index.php" class="btn btn-back btn-block">
                            <i class="fas fa-arrow-left mr-1"></i> Kembali
                        </a>
                    </div>
                    <div class="col-6">
                        <button type="submit" name="simpan" class="btn btn-simpan btn-block">
                            <i class="fas fa-save mr-1"></i> Simpan Data
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
    <p class="text-center mt-4 text-muted small">© 2025 Airin Klinik Beauty Management</p>
</div>

</body>
</html>