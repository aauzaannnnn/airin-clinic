<?php
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari select yang formatnya: ID|Nama|Harga
    $layanan_split = explode('|', $_POST['id_layanan']);
    
    // Simpan identitas reservasi agar tidak hilang saat refresh
    $_SESSION['info_res'] = [
        'id_reservasi' => $_POST['id_reservasi'],
        'tgl' => $_POST['tgl'],
        'id_pelanggan' => $_POST['id_pelanggan'],
        'id_pegawai' => $_POST['id_pegawai']
    ];

    // Masukkan ke keranjang session
    $_SESSION['keranjang_layanan'][] = [
        'id_layanan' => $layanan_split[0],
        'nama_layanan' => $layanan_split[1],
        'harga' => $layanan_split[2]
    ];
}
header("Location: form_reservasi.php");