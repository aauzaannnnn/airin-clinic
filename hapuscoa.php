<?php
include "koneksi.php";
$id = $_GET['id'];
$query = "DELETE FROM coa WHERE no_akun = '$id'";

if (mysqli_query($conn, $query)) {
    echo "<script>alert('Data terhapus!'); window.location='tampilcoa.php';</script>";
} else {
    echo "<script>alert('Gagal hapus! Data ini mungkin terhubung dengan jurnal.'); window.location='tampilcoa.php';</script>";
}
?>