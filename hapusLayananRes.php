<?php
require 'koneksi.php';

if (isset($_GET['index'])) {
    $idx = $_GET['index'];
    // Hapus data berdasarkan nomor urut (index) di session
    unset($_SESSION['keranjang_layanan'][$idx]);
    // Reset ulang urutan angkanya
    $_SESSION['keranjang_layanan'] = array_values($_SESSION['keranjang_layanan']);
}

header("Location: form_reservasi.php");
exit;