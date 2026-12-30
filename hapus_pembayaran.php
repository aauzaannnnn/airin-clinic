<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id_pembayaran = $_GET['id'];

    // 1. Mulai Transaksi Database (Agar jika salah satu gagal, semua dibatalkan)
    mysqli_begin_transaction($conn);

    try {
        // 2. Hapus data di jurnal_umum_penjualan terlebih dahulu
        // Ini penting karena jurnal merujuk pada id_pembayaran tersebut
        $query_jurnal = "DELETE FROM jurnal_umum_penjualan WHERE id_pembayaran = '$id_pembayaran'";
        mysqli_query($conn, $query_jurnal);

        // 3. Hapus data di tabel pembayaran
        $query_bayar = "DELETE FROM pembayaran WHERE id_pembayaran = '$id_pembayaran'";
        mysqli_query($conn, $query_bayar);

        // Jika semua berhasil, simpan perubahan
        mysqli_commit($conn);

        echo "<script>
                alert('Data pembayaran dan jurnal terkait berhasil dihapus!');
                window.location='viewpembayaran.php';
              </script>";

    } catch (mysqli_sql_exception $exception) {
        // Jika ada error, batalkan semua perubahan (rollback)
        mysqli_rollback($conn);

        echo "<script>
                alert('Gagal menghapus data: " . $exception->getMessage() . "');
                window.location='viewpembayaran.php';
              </script>";
    }

} else {
    header("Location: viewpembayaran.php");
}
?>