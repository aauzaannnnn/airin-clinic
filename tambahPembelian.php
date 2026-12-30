<?php
require 'koneksi.php';

// --- LOGIKA GENERATE ID PEMBELIAN ---
$query_id = mysqli_query($conn, "SELECT id_pembelian FROM pembelian_produk ORDER BY id_pembelian DESC LIMIT 1");
$data_id  = mysqli_fetch_array($query_id);

if ($data_id) {
    $last_id = $data_id['id_pembelian'];
    $urutan  = (int) substr($last_id, 2, 3);
    $urutan++;
    $id_otomatis = "PB" . sprintf("%03s", $urutan);
} else {
    $id_otomatis = "PB001";
}

// --- LOGIKA SIMPAN DATA ---
if (isset($_POST['submit'])) {
    $id_pembelian = $_POST['id_pembelian'];
    $tgl_beli     = $_POST['tgl_beli'];
    $id_pegawai   = $_POST['id_pegawai'];
    $kode_vendor  = $_POST['kode_vendor'];
    
    $id_produk_arr = $_POST['id_produk'];
    $jumlah_arr    = $_POST['jumlah'];
    
    $total_final   = 0;

    // 1. Simpan ke tabel induk (pembelian_produk)
    $insert_induk = mysqli_query($conn, "INSERT INTO pembelian_produk (id_pembelian, tgl_beli, total_beli, id_pegawai, kode_vendor) 
                                         VALUES ('$id_pembelian', '$tgl_beli', 0, '$id_pegawai', '$kode_vendor')");

    if ($insert_induk) {
        // 2. Looping Produk-------------------------------------------------------------------
        foreach ($id_produk_arr as $key => $id_produk) {
            $jumlah = $jumlah_arr[$key];
            
            $sql_p = "SELECT harga FROM produk WHERE id_produk = '$id_produk'";
            $res_p = mysqli_query($conn, $sql_p);
            $dt_p  = mysqli_fetch_assoc($res_p);
            
            $harga_satuan = $dt_p['harga']; 
            $subtotal     = $harga_satuan * $jumlah;
            $total_final += $subtotal;

            // 3. Simpan ke detail_pembelian
            mysqli_query($conn, "INSERT INTO detail_pembelian (id_pembelian, id_produk, jumlah, sub_total) 
                                 VALUES ('$id_pembelian', '$id_produk', '$jumlah', '$subtotal')");
        }

        // 4. Update total_beli di tabel induk
        mysqli_query($conn, "UPDATE pembelian_produk SET total_beli = '$total_final' WHERE id_pembelian = '$id_pembelian'");

        // --- 5. LOGIKA JURNAL UMUM (TAMBAHAN) -------------------------------------------------------------------
        
        // Entri Debit (Persediaan Produk)
        mysqli_query($conn, "INSERT INTO jurnal_umum_pembelian (id_akun, id_pembelian, nominal, posisi) 
                             VALUES ('113', '$id_pembelian', '$total_final', 'D')");
        
        // Entri Kredit (Kas)
        mysqli_query($conn, "INSERT INTO jurnal_umum_pembelian (id_akun, id_pembelian, nominal, posisi) 
                             VALUES ('111','$id_pembelian', '$total_final', 'K')");

        echo "<script>alert('Data Pembelian & Jurnal Berhasil Disimpan!'); window.location='viewPembelian.php';</script>";
    } else {
        echo "<script>alert('Gagal Simpan: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pembelian - Airin Klinik</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { background-color: #fff5f8; font-family: 'Segoe UI', sans-serif; }
        .card { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(255, 20, 147, 0.1); }
        .card-header { background: #ff1493; color: white; border-radius: 20px 20px 0 0 !important; font-weight: bold; }
        .btn-pink { background: #ff1493; color: white; border-radius: 10px; font-weight: bold; border: none; }
        .btn-pink:hover { background: #c71585; color: white; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="card shadow">
        <div class="card-header text-center">
            <h4 class="m-0">Transaksi Pembelian Produk</h4>
        </div>
        <div class="card-body p-4">
            <form method="POST">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label>ID Pembelian</label>
                        <input type="text" name="id_pembelian" class="form-control" value="<?= $id_otomatis ?>" readonly>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label>Tanggal</label>
                        <input type="date" name="tgl_beli" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label>Pegawai</label>
                        <select name="id_pegawai" class="form-control" required>
                            <?php
                            $pg = mysqli_query($conn, "SELECT * FROM pegawai WHERE bidang_pegawai='bag. gudang'");
                            while($p = mysqli_fetch_assoc($pg)) echo "<option value='{$p['id_pegawai']}'>{$p['nama_pegawai']}</option>";
                            ?>
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label>Vendor</label>
                        <select name="kode_vendor" class="form-control" required>
                            <option value="">-- Pilih Vendor --</option>
                            <?php
                            $vd = mysqli_query($conn, "SELECT * FROM vendor");
                            while($v = mysqli_fetch_assoc($vd)) echo "<option value='{$v['kode_vendor']}'>{$v['nama']}</option>";
                            ?>
                        </select>
                    </div>
                </div>

                <hr>
                <h5 class="text-pink mb-3">Daftar Barang</h5>
                
                <div id="produk-area">
                    <div class="row product-row mb-3">
                        <div class="col-md-8">
                            <select name="id_produk[]" class="form-control" required>
                                <option value="">-- Pilih Produk --</option>
                                <?php
                                $pr = mysqli_query($conn, "SELECT * FROM produk");
                                while($p = mysqli_fetch_assoc($pr)) {
                                    echo "<option value='{$p['id_produk']}'>{$p['nama_produk']} (Harga: Rp ".number_format($p['harga'],0,',','.').")</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <input type="number" name="jumlah[]" class="form-control" placeholder="Jumlah" min="1" required>
                        </div>
                        <div class="col-md-1">
                            <button type="button" class="btn btn-danger btn-block remove-row"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>
                </div>

                <button type="button" id="add-product" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-plus mr-1"></i> Tambah Baris
                </button>

                <div class="mt-5 text-right">
                    <button type="submit" name="submit" class="btn btn-pink px-5 py-2">
                        <i class="fas fa-save mr-2"></i> SIMPAN PEMBELIAN
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('add-product').addEventListener('click', function() {
        var area = document.getElementById('produk-area');
        var newRow = area.firstElementChild.cloneNode(true);
        newRow.querySelectorAll('input').forEach(i => i.value = "");
        area.appendChild(newRow);
    });

    document.addEventListener('click', function(e) {
        if(e.target.closest('.remove-row')) {
            var rows = document.querySelectorAll('.product-row');
            if(rows.length > 1) {
                e.target.closest('.product-row').remove();
            } else {
                alert('Minimal harus ada 1 barang!');
            }
        }
    });
</script>
</body>
</html>