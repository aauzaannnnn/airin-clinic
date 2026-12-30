<?php
require "koneksi.php";

// Ambil ID dari URL
$id = mysqli_real_escape_string($conn, $_GET['id']);
$q = mysqli_query($conn, "SELECT * FROM produk WHERE id_produk='$id'");
$d = mysqli_fetch_assoc($q);

// Jika ID tidak ditemukan
if (!$d) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='tampilProduk.php';</script>";
    exit;
}

if (isset($_POST['update'])) {
    $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
    $harga    = $_POST['harga'];
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $stok     = $_POST['stok'];

    $update = mysqli_query($conn, "UPDATE produk SET 
        nama_produk = '$nama', 
        harga       = '$harga', 
        kategori    = '$kategori', 
        stok        = '$stok' 
        WHERE id_produk = '$id'");

    if ($update) {
        echo "<script>alert('Produk berhasil diperbarui!'); window.location='tampilProduk.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Produk - Airin Klinik</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { background-color: #fff5f8; font-family: 'Segoe UI', sans-serif; }
        .container { margin-top: 50px; }
        
        .card-custom {
            border: none;
            border-radius: 25px;
            box-shadow: 0 15px 35px rgba(255, 105, 180, 0.15);
            background: #fff;
            overflow: hidden;
        }

        .header-update {
            background: linear-gradient(135deg, #db7093 0%, #ffb6c1 100%);
            padding: 30px;
            color: white;
            text-align: center;
        }

        .form-group label { color: #d02090; font-weight: 600; font-size: 0.9rem; }
        
        .form-control {
            border-radius: 12px;
            border: 1.5px solid #ffe4ec;
            padding: 12px 15px;
            height: auto;
        }

        .form-control:focus {
            border-color: #ff69b4;
            box-shadow: 0 0 0 0.2rem rgba(255, 105, 180, 0.1);
        }

        .btn-update {
            background: #db7093;
            color: white;
            border-radius: 12px;
            padding: 12px;
            font-weight: bold;
            border: none;
            width: 100%;
            transition: 0.3s;
        }

        .btn-update:hover {
            background: #c71585;
            transform: translateY(-2px);
            color: white;
        }

        .id-badge {
            background: rgba(255,255,255,0.2);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            display: inline-block;
            margin-top: 10px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            
            <div class="mb-3 text-center">
                <a href="tampilProduk.php" class="text-muted" style="text-decoration: none;">
                    <i class="fas fa-times-circle mr-1"></i> Batalkan Perubahan
                </a>
            </div>

            <div class="card card-custom">
                <div class="header-update">
                    <h3 class="font-weight-bold mb-0"><i class="fas fa-edit mr-2"></i> Edit Produk</h3>
                    <div class="id-badge">ID Produk: <strong><?= $d['id_produk'] ?></strong></div>
                </div>
                
                <div class="card-body p-4">
                    <form method="post">
                        <div class="form-group">
                            <label>Nama Produk</label>
                            <input type="text" name="nama" class="form-control" value="<?= $d['nama_produk'] ?>" required>
                        </div>

                        <div class="row">
                            <div class="col-7">
                                <div class="form-group">
                                    <label>Harga (Rp)</label>
                                    <input type="number" name="harga" class="form-control" value="<?= $d['harga'] ?>" required>
                                </div>
                            </div>
                            <div class="col-5">
                                <div class="form-group">
                                    <label>Stok</label>
                                    <input type="number" name="stok" class="form-control" value="<?= $d['stok'] ?>" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Kategori</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-white border-right-0" style="border-radius: 12px 0 0 12px; border: 1.5px solid #ffe4ec;">
                                        <i class="fas fa-tag text-pink" style="color:#ff69b4;"></i>
                                    </span>
                                </div>
                                <input type="text" name="kategori" class="form-control" value="<?= $d['kategori'] ?>" style="border-radius: 0 12px 12px 0;" required>
                            </div>
                        </div>

                        <button type="submit" name="update" class="btn btn-update shadow-sm mt-3">
                            <i class="fas fa-check-circle mr-1"></i> Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>
            
            <p class="text-center mt-4 text-muted small">Airin Klinik</p>
        </div>
    </div>
</div>

</body>
</html>