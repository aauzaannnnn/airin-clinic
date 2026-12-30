<?php
require "koneksi.php";
$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM produk WHERE id_produk='$id'");
echo "<script>alert('Data produk berhasil dihapus');window.location='tampilProduk.php';</script>";
?>

