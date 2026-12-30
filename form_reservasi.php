<?php 
require 'koneksi.php';

$id_reservasi = AmbilIdReservasi();
$pelanggan = GetDataPelanggan();
$pegawai = GetDataPegawai();
$layanan = tampil("SELECT * FROM layanan");

// Ambil data dari session, jika kosong buat array kosong
$detail_sementara = isset($_SESSION['keranjang_layanan']) ? $_SESSION['keranjang_layanan'] : [];
$total = 0;
foreach($detail_sementara as $item) {
    $total += $item['harga'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reservasi Baru - Airin Klinik</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">
    <style>
        body { background-color: #fff0f5; }
        .pink-text { color: #ff69b4; font-weight: bold; }
        .btn-pink { background-color: #ff69b4; color: white; border: none; }
        .btn-pink:hover { background-color: #e0559a; color: white; }
        .card { border-radius: 15px; border: 1px solid #ffc0cb; }
        .thead-pink { background-color: #ffb6c1; color: white; }
    </style>
</head>
<body>
<div class="container mt-4">
    <div class="card shadow-sm p-4 bg-white">
        <h3 class="pink-text text-center">Form Reservasi</h3>
        <hr>
        
        <form method="POST" action="tambahLayananRes.php">
            <div class="row">
                <div class="col-md-3 form-group">
                    <label>ID Reservasi</label>
                    <input type="text" name="id_reservasi" class="form-control" value="<?= $id_reservasi; ?>" readonly>
                </div>
                <div class="col-md-3 form-group">
                    <label>Tanggal</label>
                    <input type="date" name="tgl" class="form-control" value="<?= date('Y-m-d'); ?>">
                </div>
                <div class="col-md-3 form-group">
                    <label>Pelanggan</label>
                    <select name="id_pelanggan" class="form-control">
                        <?php foreach($pelanggan as $p) : ?>
                            <option value="<?= $p['id_pelanggan']; ?>"><?= $p['nama_pelanggan']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3 form-group">
                    <label>Resepsionis</label>
                    <select name="id_pegawai" class="form-control">
                        <?php foreach($pegawai as $pg) : ?>
                            <option value="<?= $pg['id_pegawai']; ?>"><?= $pg['nama_pegawai']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="row align-items-end bg-light p-3 border mb-4" style="border-radius: 10px;">
                <div class="col-md-8 form-group">
                    <label class="pink-text">Pilih Layanan</label>
                    <select name="id_layanan" class="form-control">
                        <?php foreach($layanan as $l) : ?>
                            <option value="<?= $l['id_layanan']; ?>|<?= $l['nama_layanan']; ?>|<?= $l['harga']; ?>">
                                <?= $l['nama_layanan']; ?> - Rp <?= number_format($l["harga"], 0, ',', '.'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4 form-group">
                    <button type="submit" name="tambah_layanan" class="btn btn-pink btn-block">Tambahkan ke List</button>
                </div>
            </div>
        </form>

        <table class="table table-hover">
            <thead class="thead-pink">
                <tr>
                    <th>Nama Layanan</th>
                    <th class="text-right">Harga</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $total = 0;
                $detail_session = isset($_SESSION['keranjang_layanan']) ? $_SESSION['keranjang_layanan'] : [];
                if(empty($detail_session)) : ?>
                <tr><td colspan="4" class="text-center text-muted">Belum ada layanan yang dipilih</td></tr>
                <?php else : ?>
                <?php foreach($detail_session as $index => $d) : 
                    $total += $d['harga']; ?>
                    <tr>
                        <td><?= $d['nama_layanan']; ?></td>
                        <td class="text-right">Rp <?= number_format($d['harga'], 0, ',', '.'); ?></td>
                        <td class="text-center">
                            <a href="hapusLayananRes.php?index=<?= $index; ?>" class="btn btn-danger btn-sm">Batal</a>
                        </td>
                     </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
            <tfoot>
                <tr class="font-weight-bold" style="background: #fff0f5;">
                    <td class="text-right">TOTAL ESTIMASI</td>
                    <td class="text-right pink-text">Rp <?= number_format($total, 0, ',', '.'); ?></td>
                    <td></td>
                </tr>
            </tfoot>
        </table>

        <div class="text-right mt-4">
            <a href="selesai_reservasi.php" class="btn btn-success btn-lg shadow" onclick="return confirm('Simpan reservasi ke database?')">Selesai & Simpan Reservasi</a>
        </div>
    </div>
</div>
</body>
</html>