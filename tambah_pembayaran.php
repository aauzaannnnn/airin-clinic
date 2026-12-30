<?php
include 'koneksi.php';

// --- 1. LOGIKA AJAX (AMBIL DATA BERDASARKAN ID TRANSAKSI) ---
if (isset($_GET['aksi']) && $_GET['aksi'] == 'get_data_by_transaksi') {
    $id_jual = $_GET['id_penjualan'] ?? '';
    $id_res  = $_GET['id_reservasi'] ?? '';
    
    $nama_pelanggan = "-";
    $id_pelanggan = "";
    $harga_produk = 0;
    $harga_layanan = 0;

    // Cari Data Penjualan & Pelanggannya
    if (!empty($id_jual)) {
        $q = mysqli_query($conn, "SELECT p.total_jual, pl.nama_pelanggan, pl.id_pelanggan 
                                  FROM penjualan_produk p 
                                  JOIN pelanggan pl ON p.id_pelanggan = pl.id_pelanggan 
                                  WHERE p.id_penjualan = '$id_jual'");
        $d = mysqli_fetch_assoc($q);
        if ($d) {
            $harga_produk = $d['total_jual'];
            $nama_pelanggan = $d['nama_pelanggan'];
            $id_pelanggan = $d['id_pelanggan'];
        }
    }

    // Cari Data Reservasi & Pelanggannya
    if (!empty($id_res)) {
        $q = mysqli_query($conn, "SELECT SUM(l.harga) as total, pl.nama_pelanggan, pl.id_pelanggan 
                                    FROM reservasi r
                                    JOIN detail_layanan dl ON r.id_reservasi = dl.id_reservasi
                                    JOIN layanan l ON dl.id_layanan = l.id_layanan
                                    JOIN pelanggan pl ON r.id_pelanggan = pl.id_pelanggan
                                    WHERE r.id_reservasi = '$id_res'
                                    GROUP BY r.id_reservasi");
        $d = mysqli_fetch_assoc($q);
        if ($d) {
            $harga_layanan = $d['total'];
            $nama_pelanggan = $d['nama_pelanggan']; 
            $id_pelanggan = $d['id_pelanggan'];
        }
    }
    echo json_encode([
        'nama_pelanggan' => $nama_pelanggan,
        'id_pelanggan'   => $id_pelanggan,
        'harga_produk'   => $harga_produk,
        'harga_layanan'  => $harga_layanan,
        'total'          => $harga_produk + $harga_layanan
    ]);
    exit;
}

// --- 2. GENERATE ID PEMBAYARAN OTOMATIS ---
$query_id = mysqli_query($conn, "SELECT MAX(id_pembayaran) as max_id FROM pembayaran");
$data_id = mysqli_fetch_assoc($query_id);
$angka = (int) substr($data_id['max_id'] ?? 'BYR000', 3) + 1;
$id_otomatis = "BYR" . str_pad($angka, 3, "0", STR_PAD_LEFT);

// --- 3. PROSES SIMPAN ---
if (isset($_POST['simpan_pembayaran'])) {
    $id_bayar = $_POST['id_pembayaran'];
    $tgl      = $_POST['tanggal_pembayaran'];
    $id_jual  = !empty($_POST['id_penjualan']) ? "'".$_POST['id_penjualan']."'" : "NULL";
    $id_res_post = $_POST['id_reservasi'] ?? '';
    $id_res_sql  = !empty($id_res_post) ? "'$id_res_post'" : "NULL";
    $total    = $_POST['jumlah_bayar'];
    $dibayar  = $_POST['jumlah_dibayar'];
    $metode   = $_POST['jenis_pembayaran'];

    // Simpan ke tabel pembayaran
    $sql = "INSERT INTO pembayaran (id_pembayaran, tanggal_pembayaran, jumlah_dibayar, jumlah_bayar, jenis_pembayaran, id_penjualan, id_reservasi) 
            VALUES ('$id_bayar', '$tgl', '$dibayar', '$total', '$metode', $id_jual, $id_res_sql)";

    if (mysqli_query($conn, $sql)) {
        // Simpan ke jurnal umum
        mysqli_query($conn, "INSERT INTO jurnal_umum_penjualan (id_akun, id_pembayaran, nominal, posisi) VALUES ('111', '$id_bayar', '$total', 'D')");
        mysqli_query($conn, "INSERT INTO jurnal_umum_penjualan (id_akun, id_pembayaran, nominal, posisi) VALUES ('411', '$id_bayar', '$total', 'K')");
        
        // UPDATE STATUS RESERVASI JADI SELESAI
        if (!empty($id_res_post)) {
            mysqli_query($conn, "UPDATE reservasi SET status_reservasi = 'Selesai' WHERE id_reservasi = '$id_res_post'");
        }

        echo "<script>alert('Pembayaran Berhasil! Status Reservasi Diperbarui.'); window.location='viewpembayaran.php';</script>";
    } else {
        echo "Error SQL: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pembayaran - Airin Klinik</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { background-color: #fff5f8; font-family: 'Segoe UI', sans-serif; }
        .card { border-radius: 15px; border: none; }
        .info-box { background: #fff; padding: 15px; border-radius: 10px; border-left: 5px solid #ff1493; margin-top: 10px; display: none; }
        .btn-pink { background-color: #ff1493; color: white; border-radius: 10px; font-weight: bold; }
        .btn-pink:hover { background-color: #d0107a; color: white; }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="font-weight-bold" style="color: #ff1493;"><i class="fas fa-money-check-alt mr-2"></i>Pembayaran Tagihan</h5>
                <a href="viewpembayaran.php" class="btn btn-sm btn-outline-secondary">Kembali</a>
            </div>
            <hr>
            
            <form method="POST">
                <input type="hidden" name="id_pelanggan_hidden" id="id_pelanggan_hidden">
                
                <div class="row">
                    <div class="col-md-4 form-group">
                        <label>ID Pembayaran</label>
                        <input type="text" name="id_pembayaran" class="form-control" value="<?= $id_otomatis ?>" readonly>
                    </div>
                    <div class="col-md-4 form-group">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal_pembayaran" class="form-control" value="<?= date('Y-m-d') ?>">
                    </div>
                    <div class="col-md-4 form-group">
                        <label>Metode Pembayaran</label>
                        <select name="jenis_pembayaran" class="form-control">
                            <option value="Tunai">Tunai</option>
                            <option value="QRIS">QRIS</option>
                            <option value="Transfer">Transfer Bank</option>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 form-group">
                        <label>Pilih Penjualan Produk (Opsional)</label>
                        <select name="id_penjualan" id="id_penjualan" class="form-control" onchange="updateData()">
                            <option value="">-- Tidak Ada Penjualan --</option>
                            <?php 
                            $res = mysqli_query($conn, "SELECT id_penjualan FROM penjualan_produk WHERE id_penjualan NOT IN (SELECT id_penjualan FROM pembayaran WHERE id_penjualan IS NOT NULL)");
                            while($r = mysqli_fetch_assoc($res)) echo "<option value='".$r['id_penjualan']."'>".$r['id_penjualan']."</option>";
                            ?>
                        </select>
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Pilih Reservasi Layanan (Opsional)</label>
                        <select name="id_reservasi" id="id_reservasi" class="form-control" onchange="updateData()">
                            <option value="">-- Tidak Ada Reservasi --</option>
                            <?php 
                            // Query hanya mengambil reservasi yang BELUM SELESAI
                            $res = mysqli_query($conn, "SELECT id_reservasi FROM reservasi WHERE status_reservasi != 'Selesai' AND id_reservasi NOT IN (SELECT id_reservasi FROM pembayaran WHERE id_reservasi IS NOT NULL)");
                            while($r = mysqli_fetch_assoc($res)) echo "<option value='".$r['id_reservasi']."'>".$r['id_reservasi']."</option>";
                            ?>
                        </select>
                    </div>
                </div>

                <div id="box_info" class="info-box shadow-sm mb-4">
                    <div class="row">
                        <div class="col-md-6">
                            <label class="small text-muted mb-0">Nama Pelanggan:</label>
                            <h5 id="txt_nama" class="font-weight-bold text-dark">-</h5>
                        </div>
                        <div class="col-md-6 text-right">
                            <label class="small text-muted mb-0">Total Tagihan:</label>
                            <h5 id="txt_total" class="font-weight-bold" style="color: #ff1493;">Rp 0</h5>
                        </div>
                    </div>
                    <hr class="my-2">
                    <small id="txt_detail" class="text-muted"></small>
                </div>

                <div class="row">
                    <div class="col-md-6 form-group">
                        <label>Total yang Harus Dibayar</label>
                        <div class="input-group">
                            <div class="input-group-prepend"><span class="input-group-text">Rp</span></div>
                            <input type="number" name="jumlah_bayar" id="jumlah_bayar_input" class="form-control" readonly style="background-color: #f8f9fa;">
                        </div>
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Jumlah Uang Diterima</label>
                        <div class="input-group">
                            <div class="input-group-prepend"><span class="input-group-text">Rp</span></div>
                            <input type="number" name="jumlah_dibayar" id="jumlah_dibayar" class="form-control" required placeholder="0" oninput="hitungKembalian()">
                        </div>
                    </div>
                </div>

                <div class="alert alert-info py-2" id="box_kembali" style="display:none; border-radius:10px;">
                    <strong>Kembalian: </strong> <span id="txt_kembalian">Rp 0</span>
                </div>

                <button type="submit" name="simpan_pembayaran" class="btn btn-block btn-lg btn-pink mt-3 shadow-sm">
                    <i class="fas fa-save mr-2"></i>Proses Pembayaran
                </button>
            </form>
        </div>
    </div>
</div>

<script>
function formatRupiah(angka) {
    return "Rp " + new Intl.NumberFormat('id-ID').format(angka);
}

function updateData() {
    let idJual = document.getElementById('id_penjualan').value;
    let idRes = document.getElementById('id_reservasi').value;
    let box = document.getElementById('box_info');

    if (!idJual && !idRes) {
        box.style.display = 'none';
        document.getElementById('jumlah_bayar_input').value = 0;
        return;
    }

    fetch(`tambah_pembayaran.php?aksi=get_data_by_transaksi&id_penjualan=${idJual}&id_reservasi=${idRes}`)
    .then(res => res.json())
    .then(data => {
        box.style.display = 'block';
        document.getElementById('txt_nama').innerText = data.nama_pelanggan;
        document.getElementById('id_pelanggan_hidden').value = data.id_pelanggan;
        document.getElementById('txt_total').innerText = formatRupiah(data.total);
        document.getElementById('jumlah_bayar_input').value = data.total;
        
        document.getElementById('txt_detail').innerHTML = 
            `Rincian: Produk (${formatRupiah(data.harga_produk)}) + Layanan (${formatRupiah(data.harga_layanan)})`;
        
        hitungKembalian();
    });
}

function hitungKembalian() {
    let total = parseFloat(document.getElementById('jumlah_bayar_input').value) || 0;
    let bayar = parseFloat(document.getElementById('jumlah_dibayar').value) || 0;
    let kembaliBox = document.getElementById('box_kembali');
    
    if (bayar > total) {
        kembaliBox.style.display = 'block';
        document.getElementById('txt_kembalian').innerText = formatRupiah(bayar - total);
    } else {
        kembaliBox.style.display = 'none';
    }
}
</script>
</body>
</html>