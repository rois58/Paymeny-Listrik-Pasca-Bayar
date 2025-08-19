<?php
session_name('pelanggan_session');
session_start();
if ($_SESSION['role'] != 'pelanggan') {
    header("Location: ../login_pelanggan.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Home Pelanggan - isLectricPay</title>
    <link rel="stylesheet" href="../assets/style.css">
    <style>
        html, body {
            margin: 0;
            padding: 0;
            height: 100%;
            font-family: Arial, sans-serif;
        }

        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        header, footer {
            background-color: #6495ED;
            color: white;
            text-align: center;
            padding: 1rem;
        }

        nav {
            background: #f4f4f4;
            padding: 1rem;
            text-align: center;
        }

        nav a {
            margin: 0 10px;
            text-decoration: none;
            color: #007BFF;
            font-weight: bold;
        }

        nav a:hover {
            text-decoration: underline;
        }

        #content {
            flex: 1;
            padding: 2rem;
            text-align: center;
        }
        footer {
            background-color: #007BFF;
            color: white;
            text-align: center;
            padding: 0.3rem;
        }

    </style>
</head>
<body>

<header>
    <h2>Selamat Datang, <?= $_SESSION['nama_pelanggan'] ?? 'Pelanggan' ?>!</h2>
</header>

<nav>
    <a href="#" onclick="loadContent('tagihan')">Lihat Tagihan</a>
    <a href="bayar.php">Pembayaran</a>
    <a href="#" onclick="loadContent('riwayat')">Status Pembayaran</a>
    <a href="../logout_pelanggan.php" onclick="return confirm('Yakin ingin logout?')">Logout</a>
</nav>

<div id="content">
    <p>Silakan pilih menu di atas untuk melihat data.</p>
</div>

<footer>
    <p>&copy; <?= date('Y') ?> isLectricPay. All rights reserved.</p>
</footer>

<!-- JavaScript AJAX -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
function loadContent(menu) {
  const allowed = ['tagihan', 'riwayat']; // bayar.php jangan diload via AJAX
  if (!allowed.includes(menu)) {
    window.location.href = menu + ".php"; // full redirect
    return;
  }

  let content = document.getElementById("content");
  let xhr = new XMLHttpRequest();
  xhr.open("GET", menu + ".php", true);
  xhr.onload = function () {
    if (this.status === 200) {
      content.innerHTML = this.responseText;
    } else {
      content.innerHTML = "<p>Gagal memuat konten.</p>";
    }
  };
  xhr.send();
}

</script>

</body>
</html>
