<?php
include "koneksi.php"; // koneksi + fungsi tambahLayanan, tampil, dll.

if(isset($_GET['id'])) {
    $id = $_GET['id'];

    // hapus layanan
    mysqli_query($conn, "DELETE FROM layanan WHERE id_layanan='$id'");

    echo "<script>
            alert('Data layanan berhasil dihapus!');
            window.location.href='tampilLayanan.php';
          </script>";
} else {
    echo "<script>
            alert('ID layanan tidak ditemukan!');
            window.location.href='tampilLayanan.php';
          </script>";
}
?>
