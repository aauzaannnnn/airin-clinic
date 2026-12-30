<?php 
include "koneksi.php"; 

// --- 1. LOGIKA API INTERNAL (Harus di paling atas) ---
// Menggunakan $conn agar konsisten dengan file koneksi Anda
if (isset($_GET['aksi'])) {
    if ($_GET['aksi'] == 'get_pj' && isset($_GET['id_pelanggan'])) {
        $id_pel = mysqli_real_escape_string($conn, $_GET['id_pelanggan']);
        $q = mysqli_query($conn, "SELECT id_penjualan FROM penjualan_produk WHERE id_pelanggan = '$id_pel' ORDER BY id_penjualan DESC");
        $res = [];
        while($row = mysqli_fetch_assoc($q)) { $res[] = $row; }
        echo json_encode($res);
        exit;
    }

    if ($_GET['aksi'] == 'get_prod' && isset($_GET['id_pj'])) {
        $id_pj = mysqli_real_escape_string($conn, $_GET['id_pj']);
        $q = mysqli_query($conn, "SELECT dp.id_produk, p.nama_produk, p.harga 
                                 FROM detail_penjualan dp 
                                 JOIN produk p ON dp.id_produk = p.id_produk 
                                 WHERE dp.id_penjualan = '$id_pj'");
        $res = [];
        while($row = mysqli_fetch_assoc($q)) { $res[] = $row; }
        echo json_encode($res);
        exit;
    }

    if ($_GET['aksi'] == 'get_qty' && isset($_GET['id_pj']) && isset($_GET['id_prod'])) {
        $id_pj = mysqli_real_escape_string($conn, $_GET['id_pj']);
        $id_prod = mysqli_real_escape_string($conn, $_GET['id_prod']);
        $q = mysqli_query($conn, "SELECT jumlah FROM detail_penjualan 
                                 WHERE id_penjualan = '$id_pj' AND id_produk = '$id_prod'");
        $row = mysqli_fetch_assoc($q);
        echo json_encode($row);
        exit;
    }
}

// --- 2. AUTO ID ---
$queryID = mysqli_query($conn, "SELECT id_retur FROM retur ORDER BY id_retur DESC LIMIT 1");
$dataID = mysqli_fetch_assoc($queryID);
if ($dataID) {
    $no = substr($dataID['id_retur'], 3, 3); 
    $no++;
    $newID = "RTR" . str_pad($no, 3, "0", STR_PAD_LEFT);
} else {
    $newID = "RTR001";
}

// --- 3. SIMPAN DATA ---
if (isset($_POST['simpan'])) {
    $id_retur = $_POST['id_retur'];
    $tgl_retur = $_POST['tgl_retur']; 
    $id_pelanggan = $_POST['id_pelanggan'];
    $id_penjualan = $_POST['id_penjualan'];
    $id_produk = $_POST['id_produk'];
    $jumlah = $_POST['jumlah'];
    $subtotal = $_POST['subtotal'];

    $query_retur = "INSERT INTO retur (id_retur, tgl_retur, id_pelanggan) VALUES('$id_retur', '$tgl_retur', '$id_pelanggan')";
    mysqli_query($conn, $query_retur);

    $query_detail = "INSERT INTO detail_retur (id_retur, id_penjualan, id_produk, jumlah, subtotal) VALUES('$id_retur', '$id_penjualan', '$id_produk', '$jumlah', '$subtotal')";
    
    if (mysqli_query($conn, $query_detail)) {
        mysqli_query($conn, "UPDATE produk SET stok = stok + $jumlah WHERE id_produk = '$id_produk'");
        echo "<script>alert('Data Berhasil Disimpan'); window.location='retur_index.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Tambah Retur - Airin Klinik</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { background-color: #fff0f5; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .container { margin-top: 40px; margin-bottom: 40px; }
        .card { border: none; border-radius: 20px; box-shadow: 0 10px 20px rgba(255, 105, 180, 0.1); }
        .card-header { 
            background: linear-gradient(45deg, #ff69b4, #ffb6c1); 
            color: white; border: none; padding: 20px; 
            font-weight: bold; border-radius: 20px 20px 0 0 !important;
        }
        .form-control { border-radius: 10px; border: 1px solid #ffd1dc; }
        .form-control:focus { border-color: #ff69b4; box-shadow: 0 0 0 0.2rem rgba(255, 105, 180, 0.25); }
        label { color: #d02090; font-weight: bold; }
        .btn-simpan { background-color: #ff69b4; color: white; border-radius: 10px; font-weight: bold; border: none; transition: 0.3s; }
        .btn-simpan:hover { background-color: #db7093; color: white; transform: translateY(-2px); }
        .btn-batal { border-radius: 10px; font-weight: bold; }
        .input-group-text { background-color: #ffd1dc; border: 1px solid #ffd1dc; color: #d02090; border-radius: 10px 0 0 10px; }
        .readonly-pink { background-color: #fff9fb !important; }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="mb-3">
                <a href="retur_index.php" class="text-secondary" style="text-decoration: none;"><i class="fas fa-arrow-left"></i> Kembali ke Daftar</a>
            </div>

            <div class="card">
                <div class="card-header text-center">
                    <h3 class="m-0"><i class="fas fa-plus-circle mr-2"></i> Form Tambah Retur</h3>
                </div>
                <div class="card-body p-4">
                    <form method="POST">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>ID Retur</label>
                                    <input type="text" name="id_retur" class="form-control readonly-pink" value="<?= $newID; ?>" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Tanggal Retur</label>
                                    <input type="date" name="tgl_retur" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Pilih Pelanggan</label>
                            <select name="id_pelanggan" id="id_pelanggan" class="form-control" required onchange="pilihPJ()">
                                <option value="">-- Cari Nama Pelanggan --</option>
                                <?php
                                $p = mysqli_query($conn, "SELECT * FROM pelanggan");
                                while ($dp = mysqli_fetch_assoc($p)) {
                                    echo "<option value='$dp[id_pelanggan]'>$dp[nama_pelanggan] ($dp[id_pelanggan])</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>ID Penjualan</label>
                                    <select name="id_penjualan" id="id_penjualan" class="form-control" required onchange="pilihProduk()">
                                        <option value="">-- Pilih Transaksi --</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Produk</label>
                                    <select name="id_produk" id="id_produk" class="form-control" required>
                                        <option value="">-- Pilih Produk --</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Jumlah Retur</label>
                                    <input type="number" name="jumlah" id="jumlah_retur" class="form-control" placeholder="0" required min="1">
                                    <small class="text-muted" id="max_info">Maksimal: -</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Subtotal (Rp)</label>
                                    <input type="number" name="subtotal" id="subtotal" class="form-control readonly-pink" readonly required placeholder="0">
                                </div>
                            </div>
                        </div>

                        <hr>
                        <div class="text-right">
                            <a href="retur_index.php" class="btn btn-light btn-batal px-4 mr-2">Batal</a>
                            <button type="submit" name="simpan" class="btn btn-simpan px-5 py-2">
                                <i class="fas fa-save mr-2"></i> Simpan Data Retur
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="text-center mt-4 text-muted">
                <small>© 2025 Management Airin Klinik Beauty</small>
            </div>
        </div>
    </div>
</div>

<script>
    // Fungsi ambil ID Penjualan
    function pilihPJ() {
        const idPel = document.getElementById('id_pelanggan').value;
        const selectPJ = document.getElementById('id_penjualan');
        const selectProd = document.getElementById('id_produk');
        
        selectPJ.innerHTML = '<option value="">Memuat...</option>';
        selectProd.innerHTML = '<option value="">-- Pilih Produk --</option>';

        fetch(`retur_tambah.php?aksi=get_pj&id_pelanggan=${idPel}`)
            .then(res => res.json())
            .then(data => {
                let opt = '<option value="">-- Pilih ID Penjualan --</option>';
                data.forEach(d => { opt += `<option value="${d.id_penjualan}">${d.id_penjualan}</option>`; });
                selectPJ.innerHTML = opt;
            });
    }

    // Fungsi ambil Produk
    function pilihProduk() {
        const idPJ = document.getElementById('id_penjualan').value;
        const selectProd = document.getElementById('id_produk');
        selectProd.innerHTML = '<option value="">Memuat...</option>';

        fetch(`retur_tambah.php?aksi=get_prod&id_pj=${idPJ}`)
            .then(res => res.json())
            .then(data => {
                let opt = '<option value="">-- Pilih Produk --</option>';
                data.forEach(d => { 
                    opt += `<option value="${d.id_produk}" data-harga="${d.harga}">${d.nama_produk}</option>`; 
                });
                selectProd.innerHTML = opt;
            });
    }

    // Fungsi ambil Max Qty dan Hitung Subtotal
    function getJumlahPembelian() {
        const idPJ = document.getElementById('id_penjualan').value;
        const idProd = document.getElementById('id_produk').value;
        const inputJml = document.getElementById('jumlah_retur');
        const maxInfo = document.getElementById('max_info');

        if (idPJ === "" || idProd === "") return;

        fetch(`retur_tambah.php?aksi=get_qty&id_pj=${idPJ}&id_prod=${idProd}`)
            .then(res => res.json())
            .then(data => {
                const maxJml = data.jumlah ?? 0;
                inputJml.setAttribute("max", maxJml);
                maxInfo.innerText = `Maksimal pembelian: ${maxJml} Pcs`;

                if (parseInt(inputJml.value) > parseInt(maxJml)) {
                    inputJml.value = maxJml;
                    alert(`Jumlah retur tidak boleh melebihi jumlah pembelian (${maxJml})`);
                }
                hitungSubtotal();
            });
    }

    function hitungSubtotal() {
        const selectProd = document.getElementById('id_produk');
        const opt = selectProd.options[selectProd.selectedIndex];
        const harga = opt ? opt.getAttribute('data-harga') : 0;
        const jml = document.getElementById('jumlah_retur').value || 0;
        document.getElementById('subtotal').value = (harga * jml);
    }

    // Event Listeners
    document.getElementById('id_produk').addEventListener('change', getJumlahPembelian);
    document.getElementById('jumlah_retur').addEventListener('input', getJumlahPembelian);
</script>
</body>
</html>