<?php 
include "koneksi.php";
if (isset($_POST['simpan'])) {
    $no     = mysqli_real_escape_string($conn, $_POST['no_akun']);
    $nama   = mysqli_real_escape_string($conn, $_POST['nama_akun']);
    $header = $_POST['header_akun'];
    $h_val  = (!empty($header)) ? "'$header'" : "NULL";

    $query  = "INSERT INTO coa (no_akun, nama_akun, header_akun) VALUES ('$no', '$nama', $h_val)";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Berhasil simpan!'); window.location='tampilcoa.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Akun - Airin Klinik</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        body { background-color: #fff5f8; }
        .card { border-radius: 20px; border: none; }
        .card-header { background: #ff1493 !important; color: white !important; font-weight: bold; }
        .btn-pink { background: #ff1493; color: white; font-weight: bold; }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-header text-center">TAMBAH AKUN BARU</div>
                <div class="card-body">
                    <form method="POST">
                        <div class="form-group"><label>No. Akun</label><input type="text" name="no_akun" class="form-control" required></div>
                        <div class="form-group"><label>Nama Akun</label><input type="text" name="nama_akun" class="form-control" required></div>
                        <div class="form-group">
                            <label>Header Akun</label>
                            <select name="header_akun" class="form-control">
                                <option value="">-- Tanpa Header --</option>
                                <?php 
                                $res = mysqli_query($conn, "SELECT no_akun, nama_akun FROM coa");
                                while($r = mysqli_fetch_assoc($res)) echo "<option value='{$r['no_akun']}'>{$r['no_akun']} - {$r['nama_akun']}</option>";
                                ?>
                            </select>
                        </div>
                        <button type="submit" name="simpan" class="btn btn-pink btn-block">SIMPAN</button>
                        <a href="tampilcoa.php" class="btn btn-link btn-block text-muted">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>