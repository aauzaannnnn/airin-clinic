<?php
require 'koneksi.php';

// Proses submit form
if (isset($_POST['submit'])) {
    if (tambahLayanan($_POST) > 0) {
        echo "<script>
                alert('Data layanan berhasil ditambahkan! ✨');
                window.location.href = 'tampilLayanan.php'; // Sesuaikan dengan nama file tampil layananmu
              </script>";
    } else {
        echo "<script>alert('Gagal menambahkan data layanan. Pastikan ID Layanan belum digunakan.');</script>";
    }
}
?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Tambah Layanan - Airin Klinik</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
        body {
            background-color: #fff0f5; /* Soft Pink Background */
            font-family: 'Segoe UI', sans-serif;
            display: flex;
            align-items: center;
            min-height: 100vh;
            padding: 40px 0;
        }

        .container { max-width: 600px; }

        /* Card Styling */
        .card-custom {
            border: none;
            border-radius: 25px;
            box-shadow: 0 15px 35px rgba(255, 105, 180, 0.15);
            background-color: #fff;
            overflow: hidden;
            animation: fadeIn 0.6s ease-out;
        }

        .card-header-pink {
            background: linear-gradient(135deg, #ff69b4, #ffb6c1);
            padding: 30px;
            color: white;
            text-align: center;
        }

        .card-header-pink h3 { font-weight: 700; margin-bottom: 5px; }
        
        /* Form Styling */
        .form-body { padding: 40px; }
        
        label {
            color: #d02090;
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }

        .form-control {
            border-radius: 12px;
            border: 1px solid #ffdae9;
            padding: 12px 15px;
            height: auto;
            transition: 0.3s;
        }

        .form-control:focus {
            border-color: #ff69b4;
            box-shadow: 0 0 0 0.2rem rgba(255, 105, 180, 0.15);
        }

        /* Button Styling */
        .btn-pink {
            background: #ff69b4;
            color: white;
            border: none;
            border-radius: 15px;
            padding: 12px;
            font-weight: 700;
            width: 100%;
            transition: 0.3s;
            box-shadow: 0 4px 15px rgba(255, 105, 180, 0.3);
        }

        .btn-pink:hover {
            background-color: #e0559a;
            transform: translateY(-2px);
            color: white;
        }

        .btn-cancel {
            display: block;
            text-align: center;
            color: #ff69b4;
            font-weight: 600;
            margin-top: 20px;
            text-decoration: none;
            transition: 0.3s;
        }

        .btn-cancel:hover { color: #db7093; text-decoration: none; }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="card-custom">
            <div class="card-header-pink">
                <h3><i class="fas fa-magic mr-2"></i> Layanan Baru</h3>
                <p class="m-0 opacity-75">Tambahkan treatment kecantikan ke daftar layanan</p>
            </div>

            <div class="form-body text-left">
                <form action="" method="POST">
                    
                    <div class="form-group">
                        <label for="id_layanan">Kode / ID Layanan</label>
                        <div class="input-group">
                            <input type="text" class="form-control font-weight-bold" id="id_layanan" name="id_layanan" placeholder="Misal: FAC001" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="nama_layanan">Nama Treatment</label>
                        <input type="text" class="form-control" id="nama_layanan" name="nama_layanan" placeholder="Masukkan nama layanan perawatan" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="durasi">Durasi (Menit)</label>
                            <div class="input-group">
                                <input type="number" class="form-control" id="durasi" name="durasi" min="1" placeholder="60" required>
                            </div>
                        </div>

                        <div class="form-group col-md-6">
                            <label for="harga">Harga (Rp)</label>
                            <input type="number" class="form-control" id="harga" name="harga" min="0" placeholder="150000" required>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" name="submit" class="btn btn-pink">
                            <i class="fas fa-save mr-2"></i> Simpan Layanan
                        </button>
                        <a href="tampilLayanan.php" class="btn-cancel">
                            <i class="fas fa-times-circle mr-1"></i> Batalkan dan Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="text-center mt-4 text-muted small">
            © 2025 Airin Klinik Beauty Management
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/js/bootstrap.min.js"></script>
</body>
</html>