<?php
include 'koneksi.php';

// Cek apakah ada ID yang dikirim melalui URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Query untuk menghapus data berdasarkan ID
    // Karena database menggunakan ON DELETE CASCADE, detail_pembelian akan otomatis ikut terhapus
    $query = "DELETE FROM pembelian_produk WHERE id_pembelian = '$id'";
    $hapus = mysqli_query($conn, $query);

    if ($hapus) {
        echo "<script>
                alert('Data pembelian berhasil dihapus!');
                window.location.href = 'viewPembelian.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menghapus data: " . mysqli_error($conn) . "');
                window.location.href = 'viewPembelian.php';
              </script>";
    }
} else {
    // Jika tidak ada ID, kembalikan ke halaman utama
    header("Location: viewPembelian.php");
}
?>