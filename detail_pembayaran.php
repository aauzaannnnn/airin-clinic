<?php
include 'koneksi.php';

if (!isset($_GET['id'])) {
    die("ID Pembayaran tidak ditemukan.");
}

$id_pembayaran = $_GET['id'];

// 1. Ambil data utama pembayaran & pelanggan
$query_utama = "SELECT p.*, 
                pl_jual.nama_pelanggan as pelanggan_jual, 
                pl_res.nama_pelanggan as pelanggan_res
                FROM pembayaran p
                LEFT JOIN penjualan_produk pp ON p.id_penjualan = pp.id_penjualan
                LEFT JOIN pelanggan pl_jual ON pp.id_pelanggan = pl_jual.id_pelanggan
                LEFT JOIN reservasi r ON p.id_reservasi = r.id_reservasi
                LEFT JOIN pelanggan pl_res ON r.id_pelanggan = pl_res.id_pelanggan
                WHERE p.id_pembayaran = '$id_pembayaran'";

$res_utama = mysqli_query($conn, $query_utama);
$data = mysqli_fetch_assoc($res_utama);

// Ambil nama pelanggan yang tersedia (dari penjualan atau reservasi)
$nama_pelanggan = $data['pelanggan_jual'] ?? ($data['pelanggan_res'] ?? '-');

// 2. Ambil rincian produk (jika ada id_penjualan)
$produk_dibeli = [];
if (!empty($data['id_penjualan'])) {
    $id_jual = $data['id_penjualan'];
    $q_produk = mysqli_query($conn, "SELECT dp.*, pr.nama_produk 
                                     FROM detail_penjualan dp 
                                     JOIN produk pr ON dp.id_produk = pr.id_produk 
                                     WHERE dp.id_penjualan = '$id_jual'");
    while ($row = mysqli_fetch_assoc($q_produk)) $produk_dibeli[] = $row;
}

// 3. Ambil rincian layanan (jika ada id_reservasi)
$layanan_dibeli = [];
if (!empty($data['id_reservasi'])) {
    $id_res = $data['id_reservasi'];
    $q_layanan = mysqli_query($conn, "SELECT dl.*, l.nama_layanan, l.harga 
                                      FROM detail_layanan dl 
                                      JOIN layanan l ON dl.id_layanan = l.id_layanan 
                                      WHERE dl.id_reservasi = '$id_res'");
    while ($row = mysqli_fetch_assoc($q_layanan)) $layanan_dibeli[] = $row;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Pembayaran - <?= $id_pembayaran ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        body { background: #f8f9fa; font-family: 'Courier New', Courier, monospace; }
        .receipt-card { max-width: 500px; margin: 30px auto; background: white; padding: 20px; border: 1px solid #eee; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .receipt-header { text-align: center; border-bottom: 2px dashed #eee; padding-bottom: 10px; margin-bottom: 15px; }
        .line-item { display: flex; justify-content: space-between; margin-bottom: 5px; }
        .total-section { border-top: 2px dashed #eee; margin-top: 15px; padding-top: 10px; }
        @media print { .no-print { display: none; } .receipt-card { box-shadow: none; border: none; } }
    </style>
</head>
<body>

<div class="receipt-card">
    <div class="receipt-header">
        <h4 class="font-weight-bold">AIRIN KLINIK</h4>
        <p class="small mb-0">Ruko Harmoni, Antapani Bandung</p>
        <p class="small">Telp: (0265) 123456</p>
    </div>

    <div class="mb-3">
        <div class="line-item"><span>No. Struk</span> <span><?= $data['id_pembayaran'] ?></span></div>
        <div class="line-item"><span>Tanggal</span> <span><?= date('d/m/Y H:i', strtotime($data['tanggal_pembayaran'])) ?></span></div>
        <div class="line-item"><span>Pelanggan</span> <span><?= $nama_pelanggan ?></span></div>
        <div class="line-item"><span>Metode</span> <span><?= $data['jenis_pembayaran'] ?></span></div>
    </div>

    <h6 class="font-weight-bold">RINCIAN:</h6>
    <hr>

    <?php foreach ($produk_dibeli as $p): ?>
        <div class="line-item">
            <span><?= $p['nama_produk'] ?> (<?= $p['jumlah'] ?>x)</span>
            <span>Rp <?= number_format($p['sub_total'], 0, ',', '.') ?></span>
        </div>
    <?php endforeach; ?>

    <?php foreach ($layanan_dibeli as $l): ?>
        <div class="line-item">
            <span><?= $l['nama_layanan'] ?></span>
            <span>Rp <?= number_format($l['harga'], 0, ',', '.') ?></span>
        </div>
    <?php endforeach; ?>

    <div class="total-section">
        <div class="line-item font-weight-bold">
            <span>TOTAL TAGIHAN</span>
            <span>Rp <?= number_format($data['jumlah_bayar'], 0, ',', '.') ?></span>
        </div>
        <div class="line-item">
            <span>DIBAYAR</span>
            <span>Rp <?= number_format($data['jumlah_dibayar'], 0, ',', '.') ?></span>
        </div>
        <div class="line-item font-weight-bold text-danger">
            <span>KEMBALIAN</span>
            <span>Rp <?= number_format($data['jumlah_dibayar'] - $data['jumlah_bayar'], 0, ',', '.') ?></span>
        </div>
    </div>

    <div class="text-center mt-4 pt-3 border-top">
        <p class="small">Terima kasih atas kunjungan Anda!</p>
    </div>

    <div class="mt-4 no-print">
        <button onclick="window.print()" class="btn btn-primary btn-block">Cetak Struk</button>
        <a href="viewpembayaran.php" class="btn btn-outline-secondary btn-block">Kembali</a>
    </div>
</div>

</body>
</html>