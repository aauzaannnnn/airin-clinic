<?php
include "koneksi.php";

// 1. Cek ID: Pastikan ID ada di URL
if(!isset($_GET['id'])){
    echo "<script>
            alert('ID layanan tidak ditemukan!');
            window.location.href='tampilLayanan.php';
          </script>";
    exit;
}

$id = $_GET['id'];
// 2. Ambil data lama: Gunakan variabel $koneksi (sesuaikan dengan koneksi.php kamu)
$dataLayanan = tampil("SELECT * FROM layanan WHERE id_layanan='$id'");

if (!$dataLayanan) {
    echo "<script>alert('Data tidak ditemukan!'); window.location.href='tampilLayanan.php';</script>";
    exit;
}
$layanan = $dataLayanan[0];

// Proses update
if(isset($_POST['submit'])){
    $id_layanan = $_POST['id_layanan'];
    $nama_layanan = $_POST['nama_layanan'];
    $durasi = $_POST['durasi'];
    $harga = $_POST['harga'];

    $query = "UPDATE layanan SET 
                nama_layanan='$nama_layanan',
                durasi='$durasi',
                harga='$harga'
              WHERE id_layanan='$id_layanan'";

    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('Data layanan berhasil diubah!');
                window.location.href='tampilLayanan.php';
              </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Ubah Layanan - Airin Klinik</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #fff0f5;
            font-family: 'Segoe UI', Roboto, sans-serif;
        }
        .clinic-title {
            color: #ff69b4; /* Warna Pink */
            font-weight: bold;
            margin-top: 40px;
            margin-bottom: 5px;
            letter-spacing: 1px;
        }
        .sub-title {
            color: #6c757d;
            margin-bottom: 40px;
        }
        .card-custom {
            border: none;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(255, 105, 180, 0.1);
            padding: 30px;
            background-color: #fff;
        }
        label {
            color: #ff69b4;
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
        }
        .form-control {
            border-radius: 10px;
            border: 1px solid #ffdae9;
        }
        .form-control:focus {
            border-color: #ff69b4;
            box-shadow: 0 0 0 0.2rem rgba(255, 105, 180, 0.2);
        }
        .btn-pink {
            background-color: #ff69b4;
            color: white;
            border: none;
            border-radius: 20px;
            padding: 10px 35px;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-pink:hover {
            background-color: #e0559a;
            color: white;
        }
        .btn-link-cancel {
            color: #6c757d;
            font-weight: 500;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

<div class="container text-center">
    <h1 class="clinic-title">Airin Klinik</h1>
    <p class="sub-title">Ubah Detail Layanan</p>

    <div class="row justify-content-center mb-5">
        <div class="col-md-6 text-left">
            <div class="card-custom">
                <form method="post">
                    
                    <div class="form-group">
                        <label for="id_layanan">ID Layanan</label>
                        <input type="text" name="id_layanan" id="id_layanan" class="form-control" value="<?= $layanan['id_layanan'] ?>" readonly style="background-color: #f8f9fa;">
                        <small class="text-muted">* ID tidak dapat diubah</small>
                    </div>

                    <div class="form-group">
                        <label for="nama_layanan">Nama Layanan</label>
                        <input type="text" name="nama_layanan" id="nama_layanan" class="form-control" value="<?= $layanan['nama_layanan'] ?>" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="durasi">Durasi (Menit)</label>
                            <input type="number" name="durasi" id="durasi" class="form-control" value="<?= $layanan['durasi'] ?>" min="1" required>
                        </div>

                        <div class="form-group col-md-6">
                            <label for="harga">Harga (Rp)</label>
                            <input type="number" name="harga" id="harga" class="form-control" value="<?= (int)$layanan['harga'] ?>" min="0" required>
                        </div>
                    </div>

                    <div class="mt-4 text-center">
                        <button type="submit" name="submit" class="btn btn-pink shadow-sm">Simpan Perubahan</button>
                        <div class="mt-3">
                            <a href="tampilLayanan.php" class="btn-link-cancel">Batal dan Kembali</a>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>
