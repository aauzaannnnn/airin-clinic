<?php

session_start();

// Halaman lain hanya bisa dibuka setelah login
if (empty($_SESSION['login']) && basename($_SERVER['SCRIPT_NAME']) !== 'login.php') {
    header('Location: login.php');
    exit;
}

function koneksi() {
    $conn = mysqli_connect("localhost", "root", "", "airin_klinik");
    if (!$conn) {
        die("Koneksi gagal: " . mysqli_connect_error());
    }
    return $conn;
}

$conn = koneksi();

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Fungsi tampil data dari query
function tampil($query) {
    global $conn;
    $result = mysqli_query($conn, $query);
    $rows = [];
    while($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

function tambahLayanan($data) {
    global $conn;

    $id = htmlspecialchars($data['id_layanan']);
    $nama = htmlspecialchars($data['nama_layanan']);
    $durasi = (int)$data['durasi'];
    $harga = (int)$data['harga'];

    $query = "INSERT INTO layanan (id_layanan, nama_layanan, durasi, harga) 
              VALUES ('$id', '$nama', $durasi, $harga)";

    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);
}

function editLayanan($data) {
    global $conn;

    $id = htmlspecialchars($data['id_layanan']);
    $nama = htmlspecialchars($data['nama_layanan']);
    $durasi = (int)$data['durasi'];
    $harga = (int)$data['harga'];

    $query = "UPDATE layanan SET 
                nama_layanan='$nama', 
                durasi=$durasi, 
                harga=$harga 
              WHERE id_layanan='$id'";

    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);
}

function hapusLayanan($id) {
    global $conn;

    $id = htmlspecialchars($id);
    mysqli_query($conn, "DELETE FROM layanan WHERE id_layanan='$id'");
    return mysqli_affected_rows($conn);
}

function GetDataPelanggan() {
    global $conn;
    return mysqli_query($conn, "SELECT id_pelanggan, nama_pelanggan FROM pelanggan");
}

function GetDataPegawai() {
    global $conn;
    $query = "SELECT id_pegawai, nama_pegawai FROM pegawai WHERE bidang_pegawai = 'resepsionis'";
    return tampil($query); // Gunakan tampil agar return-nya array
}

function hapusreservasi($id) {
    global $conn;
    $id = htmlspecialchars($id);
    mysqli_query($conn, "DELETE FROM reservasi WHERE id_reservasi='$id'");
    return mysqli_affected_rows($conn);
}

function GetDataDetailReservasi($id) {
    global $conn;
    // Menggunakan LEFT JOIN agar data reservasi tetap muncul meski detail_layanan kosong
    $query = "SELECT r.id_reservasi, r.tgl_reservasi, p.nama_pelanggan, l.nama_layanan, l.harga
              FROM reservasi r
              JOIN pelanggan p ON r.id_pelanggan = p.id_pelanggan
              LEFT JOIN detail_layanan dl ON r.id_reservasi = dl.id_reservasi
              LEFT JOIN layanan l ON dl.id_layanan = l.id_layanan
              WHERE r.id_reservasi = '$id'";
    
    $result = mysqli_query($conn, $query);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

function GetDataDetailReservasiBaru($id_reservasi) {
    global $conn;
    $query = "SELECT dl.*, l.nama_layanan, l.harga 
              FROM detail_layanan dl 
              JOIN layanan l ON dl.id_layanan = l.id_layanan 
              WHERE dl.id_reservasi = '$id_reservasi'";
    return tampil($query);
}

function GetTotalReservasi($id_reservasi) {
    global $conn;
    $query = "SELECT SUM(l.harga) as total 
              FROM detail_layanan dl 
              JOIN layanan l ON dl.id_layanan = l.id_layanan 
              WHERE dl.id_reservasi = '$id_reservasi'";
    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_assoc($result);
    return $data['total'] ?? 0;
}

function AmbilIdReservasi() {
    global $conn;
    $q = mysqli_query($conn, "SELECT MAX(CAST(SUBSTRING(id_reservasi, 3) AS UNSIGNED)) AS maxNum FROM reservasi WHERE id_reservasi LIKE 'RV%'");
    $d = mysqli_fetch_assoc($q);
    $last = $d['maxNum'] ?? 0;
    return 'RV' . str_pad($last + 1, 3, '0', STR_PAD_LEFT);
}
?>
