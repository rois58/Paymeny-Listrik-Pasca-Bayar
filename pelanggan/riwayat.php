<?php
session_name('pelanggan_session');
session_start();
include '../koneksi.php';

if ($_SESSION['role'] != 'pelanggan') {
    header("Location: ../login_pelanggan.php");
    exit;
}

$id_user = $_SESSION['id_user'];

// Ambil id_pelanggan dari user yang login
$get_pel = mysqli_query($conn, "SELECT * FROM pelanggan WHERE id_user = '$id_user'");
$pel = mysqli_fetch_assoc($get_pel);
$id_pelanggan = $pel['id_pelanggan'];

// Ambil data tagihan + pembayaran
$data = mysqli_query($conn, "
    SELECT 
        p.bulan, p.tahun, t.jumlah_meter, t.total_bayar, t.status, bayar.tanggal_bayar 
    FROM 
        tagihan t
    JOIN 
        pemakaian p ON t.id_pemakaian = p.id_pemakaian
    LEFT JOIN 
        pembayaran bayar ON t.id_tagihan = bayar.id_tagihan
    WHERE 
        p.id_pelanggan = '$id_pelanggan'
    ORDER BY p.tahun DESC, p.bulan DESC
");
?>

<div style="max-width: 900px; margin: 30px auto; padding: 20px; border-radius: 10px; border: 1px solid #ccc; background-color: #f9f9f9; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
    <h2 style="text-align: center; margin-bottom: 20px;">Riwayat Pembayaran</h2>

    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background-color: #007BFF; color: white;">
                <th style="padding: 10px; border: 1px solid #ddd;">Bulan</th>
                <th style="padding: 10px; border: 1px solid #ddd;">Tahun</th>
                <th style="padding: 10px; border: 1px solid #ddd;">Meter</th>
                <th style="padding: 10px; border: 1px solid #ddd;">Total Bayar</th>
                <th style="padding: 10px; border: 1px solid #ddd;">Status</th>
                <th style="padding: 10px; border: 1px solid #ddd;">Tanggal Bayar</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if (mysqli_num_rows($data) > 0) {
                while ($row = mysqli_fetch_assoc($data)) {
                    echo "<tr style='background-color: white; text-align: center;'>
                            <td style='padding: 8px; border: 1px solid #ddd;'>{$row['bulan']}</td>
                            <td style='padding: 8px; border: 1px solid #ddd;'>{$row['tahun']}</td>
                            <td style='padding: 8px; border: 1px solid #ddd;'>{$row['jumlah_meter']} kWh</td>
                            <td style='padding: 8px; border: 1px solid #ddd;'>Rp " . number_format($row['total_bayar'], 0, ',', '.') . "</td>
                            <td style='padding: 8px; border: 1px solid #ddd;'>{$row['status']}</td>
                            <td style='padding: 8px; border: 1px solid #ddd;'>" . ($row['tanggal_bayar'] ?? '-') . "</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='6' style='text-align:center; padding:10px;'>Belum ada data pembayaran</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>
