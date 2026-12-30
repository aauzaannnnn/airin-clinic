<?php 
include "koneksi.php";
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM coa WHERE no_akun='$id'"));

if (isset($_POST['update'])) {
    $nama   = mysqli_real_escape_string($conn, $_POST['nama_akun']);
    $header = $_POST['header_akun'];
    $h_val  = (!empty($header)) ? "'$header'" : "NULL";

    $query  = "UPDATE coa SET nama_akun='$nama', header_akun=$h_val WHERE no_akun='$id'";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Berhasil update!'); window.location='tampilcoa.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Akun - Airin Klinik</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>body { background-color: #fff5f8; } .card-header { background: #ff1493 !important; color: white; }</style>
</head>
<body>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-header text-center">EDIT AKUN: <?= $id ?></div>
                <div class="card-body">
                    <form method="POST">
                        <div class="form-group"><label>Nama Akun</label><input type="text" name="nama_akun" class="form-control" value="<?= $data['nama_akun'] ?>" required></div>
                        <div class="form-group">
                            <label>Header Akun</label>
                            <select name="header_akun" class="form-control">
                                <option value="">-- Tanpa Header --</option>
                                <?php 
                                $res = mysqli_query($conn, "SELECT no_akun, nama_akun FROM coa WHERE no_akun != '$id'");
                                while($r = mysqli_fetch_assoc($res)) {
                                    $s = ($r['no_akun'] == $data['header_akun']) ? "selected" : "";
                                    echo "<option value='{$r['no_akun']}' $s>{$r['no_akun']} - {$r['nama_akun']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <button type="submit" name="update" class="btn btn-primary btn-block" style="background:#ff1493; border:none;">UPDATE PERUBAHAN</button>
                        <a href="tampilcoa.php" class="btn btn-link btn-block text-muted">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
