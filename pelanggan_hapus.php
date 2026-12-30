<?php
include "koneksi.php";
$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM pelanggan WHERE id_pelanggan='$id'");
echo "<script>alert('Data pelanggan berhasil dihapus');window.location='pelanggan_index.php';</script>";
?>