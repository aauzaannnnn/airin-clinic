<?php
include 'koneksi.php';

// Pastikan ada ID yang dikirim
if(isset($_GET['id'])){
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // 1. Hapus detailnya dulu (karena ada relasi foreign key)
    $hapus_detail = mysqli_query($conn, "DELETE FROM detail_penjualan WHERE id_penjualan = '$id'");

    if($hapus_detail){
        // 2. Baru hapus data utamanya
        $hapus_utama = mysqli_query($conn, "DELETE FROM penjualan_produk WHERE id_penjualan = '$id'");
        
        if($hapus_utama){
            // Jika sukses, kembali ke halaman tampil dengan pesan
            header("Location: penjualan_index.php?pesan=hapus");
        } else {
            echo "Gagal menghapus data utama: " . mysqli_error($conn);
        }
    } else {
        echo "Gagal menghapus detail: " . mysqli_error($conn);
    }
} else {
    header("Location: penjualan_index.php");
}
?>