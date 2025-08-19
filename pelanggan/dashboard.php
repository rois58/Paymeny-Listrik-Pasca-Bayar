<?php
session_name('pelanggan_session');
session_start();
if ($_SESSION['role'] != 'pelanggan') {
    header("Location: ../login_pelanggan.php");
    exit;
}
?>


<a href="tagihan.php">Lihat Tagihan</a><br>
<a href="bayar.php">Upload Bukti Pembayaran</a><br>A
<a href="riwayat.php">Status Pembayaran</a><br>A
<a href="../logout_pelanggan.php" onclick="return confirm('Yakin ingin logout?')">🚪 Logout</a>