<?php

include 'koneksi.php';


if (isset($_GET['id'])) {
    $kode_vendor = $_GET['id'];


    $query = "DELETE FROM vendor WHERE kode_vendor='$kode_vendor'";

    if (mysqli_query($conn, $query)) {
        
        header("Location: viewVendor.php"); 
        exit; 
    } else {
        echo "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
    }
} else {
    echo "Vendor tidak ditemukan!";
    exit;
}
?>
