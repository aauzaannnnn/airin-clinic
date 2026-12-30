<?php
// Ganti koneksireservasi.php menjadi koneksi.php
include "koneksi.php"; 

$id = $_GET['id'];

// Pastikan variabel $conn sesuai dengan yang ada di file koneksi.php
$query = mysqli_query($conn, "DELETE FROM reservasi WHERE id_reservasi = '$id'");

if ($query) {
    echo "<script>alert('Data berhasil dihapus'); window.location='view_reservasi.php';</script>";
} else {
    echo "Gagal menghapus data: " . mysqli_error($conn);
}
?>