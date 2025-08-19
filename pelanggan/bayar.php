<?php
session_name('pelanggan_session');
session_start();
include '../koneksi.php';

if ($_SESSION['role'] != 'pelanggan') {
    header("Location: ../index.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$pel = mysqli_query($conn, "SELECT * FROM pelanggan WHERE id_user='$id_user'");
$data_pel = mysqli_fetch_array($pel);
$id_pelanggan = $data_pel['id_pelanggan'];

$tagihan = mysqli_query($conn, "
    SELECT t.id_tagihan, p.bulan, p.tahun, t.total_bayar 
    FROM tagihan t 
    JOIN pemakaian p ON t.id_pemakaian = p.id_pemakaian 
    WHERE p.id_pelanggan = '$id_pelanggan' AND t.status = 'belum bayar'
");

if (isset($_POST['upload'])) {
    $id_tagihan = $_POST['id_tagihan'];
    $tgl_bayar = date("Y-m-d");

    $nama_file = $_FILES['bukti']['name'];
    $tmp = $_FILES['bukti']['tmp_name'];
    $folder = "../uploads/";

    move_uploaded_file($tmp, $folder . $nama_file);

    mysqli_query($conn, "INSERT INTO pembayaran (id_tagihan, tanggal_bayar, bukti_bayar) 
                         VALUES ('$id_tagihan', '$tgl_bayar', '$nama_file')");
    mysqli_query($conn, "UPDATE tagihan SET status = 'menunggu konfirmasi' WHERE id_tagihan = '$id_tagihan'");

    echo "<script>alert('Bukti pembayaran berhasil diupload!'); window.location='home_pelanggan.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Upload Bukti Pembayaran</title>
    <style>
        .upload-wrapper {
            max-width: 420px;
            margin: 60px auto;
            padding: 25px 30px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 0 12px rgba(0,0,0,0.08);
            font-family: sans-serif;
        }

        .upload-wrapper h3 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        label {
            font-weight: 600;
            margin-top: 10px;
            display: block;
        }

        select,
        input[type="file"],
        button {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }

        button {
            background-color: #007bff;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background-color: #0056b3;
        }

        .note {
            font-size: 0.85em;
            color: #666;
            margin-top: -10px;
        }
    </style>
</head>
<body>

<div class="upload-wrapper">
    <h3>Upload Bukti Pembayaran</h3>

    <form method="post" enctype="multipart/form-data">
        <label for="id_tagihan">Pilih Tagihan:</label>
        <select name="id_tagihan" required>
            <option value="">-- Pilih Tagihan --</option>
            <?php while ($t = mysqli_fetch_array($tagihan)) {
                echo "<option value='{$t['id_tagihan']}'>Bulan: {$t['bulan']} {$t['tahun']} - Rp " . number_format($t['total_bayar'], 0, ',', '.') . "</option>";
            } ?>
        </select>

        <label for="bukti">Upload Bukti Bayar:</label>
        <input type="file" name="bukti" accept=".jpg,.jpeg,.png" required>
        <div class="note">Hanya file .jpg / .jpeg / .png. Pastikan gambar jelas.</div>

        <button type="submit" name="upload">Upload</button>
        <a href="home_pelanggan.php" style="text-decoration:none;">
            <button type="button" style="background-color: #6c757d; margin-top: -5px;">Kembali</button>
        </a>

    </form>
</div>

</body>
</html>
