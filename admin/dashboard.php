<?php
session_name('admin_session');
session_start();
if ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'superadmin') {
    header("Location: ../index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title><?= $title ?? 'Admin Dashboard' ?></title>
<style>
    body {
        margin: 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f0f4ff; /* Latar belakang lembut */
    }

    .sidebar {
        width: 250px;
        background: linear-gradient(to bottom, #6495ED, #007C80); /* Ungu ke biru muda */
        height: 100vh;
        position: fixed;
        top: 0;
        left: 0;
        color: white;
        padding-top: 20px;
        box-shadow: 2px 0 10px rgba(0,0,0,0.1);
    }

    .sidebar h3 {
        text-align: center;
        margin-bottom: 30px;
        font-weight: bold;
        color: #fff;
    }

    .sidebar a {
        display: block;
        color: white;
        padding: 15px 20px;
        text-decoration: none;
        position: relative;
        transition: 0.3s ease-in-out;
        font-weight: 500;
        border-left: 4px solid transparent;
    }

    .sidebar a:hover {
        background-color: rgba(255, 255, 255, 0.25); /* lebih terang */
        color: #F5F5F5;
        font-weight: bold;
        border-left: 5px solid #ffffff;
        box-shadow: inset 8px 0 0 #ffffff;
        transform: translateX(5px); /* sedikit geser ke kanan */
        transition: all 0.3s ease;
    }

    .main-content {
        margin-left: 250px;
        padding: 30px;
    }

    h2 {
        color: #6495ED; /* Ungu soft */
    }

    /* Responsif (opsional) */
    @media screen and (max-width: 768px) {
        .sidebar {
            width: 100%;
            height: auto;
            position: relative;
        }

        .main-content {
            margin-left: 0;
        }
    }
</style>

</head>
<body>

<div class="sidebar">
    <div style="text-align: center; padding: 1px;">
    <img src="../assets/logo.png" alt="Logo" style="width: 90px;">
    </div>
    <a href="dashboard.php">Dashboard</a>
    <a href="input_pemakaian.php">Pemakaian Listrik</a>
    <a href="konfirmasi_pembayaran.php">Konfirmasi Pembayaran</a>
    <?php if ($_SESSION['role'] == 'superadmin') { ?>
        <a href="kelola_admin.php">Kelola Admin</a>
    <?php } ?>
    <a href="kelola_pelanggan.php">Kelola Pelanggan</a>
    <a href="laporan.php">Laporan</a>
    <a href="logout_admin.php" onclick="return confirm('Yakin ingin logout?')">Logout</a>
</div>


<div class="main-content">

<div class="main-content">
    <h2>Selamat datang, <?= $_SESSION['username'] ?>!</h2>
    <p>Silakan pilih menu di sidebar untuk mengelola data.</p>
</div>

</body>
</html>
