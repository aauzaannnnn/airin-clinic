<?php
require 'koneksi.php';

// --- LOGIKA GENERATE ID OTOMATIS ---
$query_id = mysqli_query($conn, "SELECT id_penjualan FROM penjualan_produk ORDER BY id_penjualan DESC LIMIT 1");
$data_id  = mysqli_fetch_array($query_id);

if ($data_id) {
    $last_id = $data_id['id_penjualan'];
    $urutan  = (int) substr($last_id, 3, 3);
    $urutan++;
    $id_otomatis = "PNJ" . sprintf("%03s", $urutan);
} else {
    $id_otomatis = "PNJ001";
}

if (isset($_POST['submit'])) {
    $id_penjualan  = $_POST['id_penjualan'];
    $tgl_jual      = $_POST['tgl_jual'];
    $id_pelanggan  = $_POST['id_pelanggan'];
    
    $id_pembayaran = "BYR" . substr($id_penjualan, 3);
    $total_bayar   = 0;

    // 1. Simpan ke penjualan_produk (Tabel Induk)
    $insert_induk = mysqli_query($conn, "INSERT INTO penjualan_produk (id_penjualan, tgl_jual, total_jual, id_pelanggan) 
                                         VALUES ('$id_penjualan', '$tgl_jual', 0, '$id_pelanggan')");

    if ($insert_induk) {
        // 2. Ambil data dari form
        $id_produk_array = $_POST['id_produk'];
        $jumlah_array    = $_POST['jumlah'];

        foreach ($id_produk_array as $key => $id_produk) {
            $qty = $jumlah_array[$key];
            
            // Ambil harga produk
            $res_harga = mysqli_query($conn, "SELECT harga FROM produk WHERE id_produk = '$id_produk'");
            $row_h = mysqli_fetch_assoc($res_harga);
            $harga_satuan = $row_h['harga'];
            $subtotal = $harga_satuan * $qty;
            $total_bayar += $subtotal;

            // 3. Simpan ke detail_penjualan (Tabel Anak)
            $insert_detail = mysqli_query($conn, "INSERT INTO detail_penjualan (jumlah, sub_total, id_penjualan, id_produk) 
                                 VALUES ('$qty', '$subtotal', '$id_penjualan', '$id_produk')");
            
            // 4. Potong Stok
            mysqli_query($conn, "UPDATE produk SET stok = stok - $qty WHERE id_produk = '$id_produk'");
        }

        // 5. Update Total di tabel induk
        mysqli_query($conn, "UPDATE penjualan_produk SET total_jual = '$total_bayar' WHERE id_penjualan = '$id_penjualan'");

        echo "<script>alert('Transaksi Berhasil Tersimpan! ✨'); window.location.href='penjualan_index.php';</script>";
    } else {
        // Jika gagal insert induk (biasanya karena ID duplikat)
        echo "<script>alert('Gagal simpan transaksi: " . mysqli_error($conn) . "');</script>";
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Tambah Penjualan - Airin Klinik</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { background-color: #fff0f5; font-family: 'Segoe UI', sans-serif; padding: 40px 0; }
        .card-custom { border: none; border-radius: 25px; box-shadow: 0 15px 35px rgba(255, 105, 180, 0.15); background: #fff; overflow: hidden; }
        .card-header-pink { background: linear-gradient(135deg, #ff69b4, #ffb6c1); padding: 30px; color: white; text-align: center; }
        label { color: #d02090; font-weight: 600; font-size: 0.85rem; text-transform: uppercase; }
        .form-control { border-radius: 12px; border: 1px solid #ffdae9; }
        .btn-pink { background: #ff69b4; color: white; border-radius: 15px; padding: 12px; font-weight: 700; width: 100%; border: none; }
        .product-row { background: #fff9fb; padding: 15px; border-radius: 15px; margin-bottom: 10px; border: 1px dashed #ffb6c1; }
    </style>
</head>
<body>

<div class="container" style="max-width: 900px;">
    <div class="card-custom">
        <div class="card-header-pink">
            <h3><i class="fas fa-shopping-bag mr-2"></i> Penjualan Baru</h3>
            <p class="m-0">Sistem Akuntansi Airin Klinik</p>
        </div>

        <div class="card-body p-4">
            <form action="" method="POST">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>ID Penjualan</label>
                            <input type="text" name="id_penjualan" class="form-control" value="<?= $id_otomatis ?>" readonly>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Tanggal</label>
                            <input type="date" name="tgl_jual" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Pelanggan</label>
                            <select name="id_pelanggan" class="form-control" required>
                                <option value="">- Pilih -</option>
                                <?php
                                $pel = mysqli_query($conn, "SELECT id_pelanggan, nama_pelanggan FROM pelanggan");
                                while($p = mysqli_fetch_array($pel)) echo "<option value='$p[id_pelanggan]'>$p[nama_pelanggan]</option>";
                                ?>
                            </select>
                        </div>
                    </div>
                </div>

                <hr>
                <div id="produk-area">
                    <div class="product-row row align-items-end">
                        <div class="col-md-7">
                            <label>Pilih Produk</label>
                            <select name="id_produk[]" class="form-control" required>
                                <option value="">-- Pilih Produk --</option>
                                <?php
                                $pro = mysqli_query($conn, "SELECT * FROM produk WHERE stok > 0");
                                while($pr = mysqli_fetch_array($pro)) echo "<option value='$pr[id_produk]'>$pr[nama_produk] (Stok: $pr[stok])</option>";
                                ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label>Jumlah</label>
                            <input type="number" name="jumlah[]" class="form-control" min="1" value="1" required>
                        </div>
                        <div class="col-md-2 text-right">
                             <button type="button" class="btn btn-danger btn-sm remove-row"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>
                </div>

                <button type="button" id="add-product" class="btn btn-outline-secondary btn-sm mt-2">
                    <i class="fas fa-plus mr-1"></i> Tambah Item
                </button>

                <div class="mt-5">
                    <button type="submit" name="submit" class="btn btn-pink shadow">
                        <i class="fas fa-save mr-2"></i> SIMPAN 
                    </button>
                    <a href="penjualan_index.php" class="btn btn-link btn-block text-muted mt-2">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script>
    document.getElementById('add-product').addEventListener('click', function() {
        var area = document.getElementById('produk-area');
        var newRow = area.firstElementChild.cloneNode(true);
        newRow.querySelector('input').value = 1;
        area.appendChild(newRow);
    });

    document.addEventListener('click', function(e) {
        if(e.target.closest('.remove-row')) {
            var rows = document.querySelectorAll('.product-row');
            if(rows.length > 1) {
                e.target.closest('.product-row').remove();
            }
        }
    });
</script>
</body>
</html>