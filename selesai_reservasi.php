<?php
require 'koneksi.php';

$info = $_SESSION['info_res'];
$id_res = $info['id_reservasi'];

// 1. Simpan Ibu-nya dulu (Reservasi)
mysqli_query($conn, "INSERT INTO reservasi (id_reservasi, tgl_reservasi, id_pegawai, id_pelanggan, status_reservasi) 
                     VALUES ('$id_res', '{$info['tgl']}', '{$info['id_pegawai']}', '{$info['id_pelanggan']}', 'Menunggu')");

// 2. Simpan Anak-anaknya (Detail Layanan)
foreach ($_SESSION['keranjang_layanan'] as $item) {
    mysqli_query($conn, "INSERT INTO detail_layanan (id_reservasi, id_layanan) VALUES ('$id_res', '{$item['id_layanan']}')");
}

// 3. Kosongkan kantong plastik
unset($_SESSION['keranjang_layanan']);
unset($_SESSION['info_res']);

echo "<script>alert('Berhasil!'); window.location='view_reservasi.php';</script>";