<?php
require "koneksi.php";

if(isset($_POST['simpan'])){
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $kategori = $_POST['kategori'];
    $stok = $_POST['stok'];

    mysqli_query($conn, "INSERT INTO produk VALUES('$id','$nama','$harga','$kategori','$stok')");
    header("Location: tampilProduk.php");

    if(mysqli_query($conn, $query)){
        echo "<script>alert('Produk $nama berhasil ditambahkan!'); window.location='tampilProduk.php';</script>";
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
    <title>Tambah Produk - Airin Klinik</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { background-color: #fff5f8; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .container { margin-top: 50px; }
        
        /* Card Styling */
        .card-custom {
            border: none;
            border-radius: 25px;
            box-shadow: 0 15px 35px rgba(255, 105, 180, 0.15);
            overflow: hidden;
            background: #fff;
        }

        .header-pink {
            background: linear-gradient(135deg, #ff69b4 0%, #ffb6c1 100%);
            padding: 30px;
            color: white;
            text-align: center;
        }

        /* Form Styling */
        .form-group label {
            color: #d02090;
            font-weight: 600;
            font-size: 0.9rem;
            margin-left: 5px;
        }

        .form-control {
            border-radius: 12px;
            border: 1.5px solid #ffe4ec;
            padding: 12px 15px;
            height: auto;
            transition: 0.3s;
        }

        .form-control:focus {
            border-color: #ff69b4;
            box-shadow: 0 0 0 0.2rem rgba(255, 105, 180, 0.1);
        }

        /* Input Group Icon */
        .input-group-text {
            background-color: #fff;
            border: 1.5px solid #ffe4ec;
            border-right: none;
            border-radius: 12px 0 0 12px;
            color: #ff69b4;
        }
        
        .form-control-with-icon {
            border-radius: 0 12px 12px 0 !important;
        }

        .btn-simpan {
            background: #ff1493;
            color: white;
            border-radius: 12px;
            padding: 12px;
            font-weight: bold;
            border: none;
            width: 100%;
            margin-top: 10px;
            transition: 0.3s;
        }

        .btn-simpan:hover {
            background: #c71585;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(199, 21, 133, 0.3);
            color: white;
        }

        .btn-back {
            display: inline-block;
            margin-bottom: 20px;
            color: #ff69b4;
            font-weight: 600;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            
            <a href="tampilProduk.php" class="btn-back">
                <i class="fas fa-chevron-left mr-1"></i> Kembali ke Katalog
            </a>

            <div class="card card-custom">
                <div class="header-pink">
                    <h3 class="font-weight-bold mb-0">Tambah Produk</h3>
                    <p class="mb-0 small opacity-8">Input stok produk kecantikan baru</p>
                </div>
                
                <div class="card-body p-4">
                    <form method="post">
                        <div class="form-group">
                            <label>ID Produk</label>
                            <input type="text" name="id" class="form-control" placeholder="Contoh: AIR-001" required>
                        </div>

                        <div class="form-group">
                            <label>Nama Produk</label>
                            <input type="text" name="nama" class="form-control" placeholder="Contoh: Facial Wash Brightening" required>
                        </div>

                        <div class="row">
                            <div class="col-7">
                                <div class="form-group">
                                    <label>Harga (Rp)</label>
                                    <input type="number" name="harga" class="form-control" placeholder="0" required>
                                </div>
                            </div>
                            <div class="col-5">
                                <div class="form-group">
                                    <label>Stok</label>
                                    <input type="number" name="stok" class="form-control" placeholder="0" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Kategori</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-layer-group"></i></span>
                                </div>
                                <input type="text" name="kategori" class="form-control form-control-with-icon" placeholder="Misal: Facial Wash, Serum, dll" required>
                            </div>
                        </div>

                        <button type="submit" name="simpan" class="btn btn-simpan">
                            <i class="fas fa-plus-circle mr-1"></i> Daftarkan Produk
                        </button>
                    </form>
                </div>
            </div>
            
            <div class="text-center mt-4 mb-5">
                <small class="text-muted">Manajemen Inventori Klinik Airin v2.0</small>
            </div>

        </div>
    </div>
</div>

</body>
</html>