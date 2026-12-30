<?php
include "koneksi.php";

// Cek apakah ada ID yang dikirim melalui URL
if (isset($_GET['id'])) {
    $id_retur = mysqli_real_escape_string($conn, $_GET['id']);

    // 1. Ambil detail retur untuk mengembalikan stok produk sebelum data dihapus
    $query_detail = mysqli_query($conn, "SELECT id_produk, jumlah FROM detail_retur WHERE id_retur = '$id_retur'");
    
    if (mysqli_num_rows($query_detail) > 0) {
        while ($row = mysqli_fetch_assoc($query_detail)) {
            $id_produk = $row['id_produk'];
            $jumlah = $row['jumlah'];

            // 2. Update/Kurangi stok produk karena data retur dihapus
            mysqli_query($conn, "UPDATE produk SET stok = stok - $jumlah WHERE id_produk = '$id_produk'");
        }

        // 3. Hapus data dari tabel detail_retur (Child Table)
        $hapus_detail = mysqli_query($conn, "DELETE FROM detail_retur WHERE id_retur = '$id_retur'");

        if ($hapus_detail) {
            // 4. Hapus data dari tabel retur (Parent Table)
            $hapus_retur = mysqli_query($conn, "DELETE FROM retur WHERE id_retur = '$id_retur'");

            if ($hapus_retur) {
                echo "<script>
                        alert('Data Retur Berhasil Dihapus dan Stok Telah Diperbarui!');
                        window.location='retur_index.php';
                      </script>";
            } else {
                echo "<script>
                        alert('Gagal menghapus data utama retur.');
                        window.location='retur_index.php';
                      </script>";
            }
        }
    } else {
        echo "<script>
                alert('Data detail retur tidak ditemukan.');
                window.location='retur_index.php';
              </script>";
    }
} else {
    // Jika tidak ada ID di URL, lempar kembali ke index
    header("location:retur_index.php");
}
?>