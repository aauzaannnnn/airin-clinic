<?php
require 'koneksi.php';

if (isset($_POST['login'])) {
    $nama = $_POST['nama_user'];
    $pass = $_POST['password'];

    // Akun admin tunggal untuk studi kasus
    if ($nama == "admin" && $pass == "admin123") {
        $_SESSION['login'] = true;
        $_SESSION['nama_user'] = "admin";
        
        echo "<script>
                alert('Halo admin, Selamat bekerja! ✨'); 
                window.location='dashboard.php';
              </script>";
        exit;
    } else {
        $error = true;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Airin Klinik</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">
    <style>
        body { background: #fff0f5; height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-box { 
            width: 350px; background: white; padding: 30px; 
            border-radius: 20px; box-shadow: 0 10px 25px rgba(255, 105, 180, 0.2);
            border: 2px solid #ffb6c1;
        }
        .pink-text { color: #ff69b4; font-weight: bold; }
        .btn-pink { background: #ff69b4; color: white; border-radius: 10px; width: 100%; border: none; padding: 10px; }
        .btn-pink:hover { background: #db7093; }
        .form-control { border-radius: 10px; border: 1px solid #ffd1dc; }
    </style>
</head>
<body>

<div class="login-box text-center">
    <h3 class="pink-text mb-4">💖 Airin Klinik</h3>
    <p class="text-muted">Silahkan login</p>

    <?php if(isset($error)) : ?>
        <div class="alert alert-danger" style="font-size: 13px;">Ups! Nama atau Password salah.</div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="nama_user" class="form-control mb-3" placeholder="Username" required>
        <input type="password" name="password" class="form-control mb-4" placeholder="Password" required>
        <button type="submit" name="login" class="btn-pink">Masuk</button>
    </form>
</div>

</body>
</html>