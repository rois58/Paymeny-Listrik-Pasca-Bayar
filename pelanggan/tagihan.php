<?php
/**
 * Nama Fungsi  : hitungTagihan
 * Deskripsi    : Menghitung total tagihan listrik berdasarkan jumlah pemakaian dan tarif per kWh.
 * Parameter    : 
 *   - $jumlah_meter (int) : Jumlah pemakaian listrik dalam kWh
 *   - $tarif_per_kwh (int): Tarif listrik per kWh
 * Return       : int - Total tagihan dalam rupiah
 * Exception    : Jika jumlah meter negatif atau tarif tidak valid
 */
session_name('pelanggan_session');
session_start();
include '../koneksi.php';

if ($_SESSION['role'] != 'pelanggan') {
    exit("Akses ditolak.");
}

$id_user = $_SESSION['id_user'];

// Ambil id_pelanggan berdasarkan id_user login
$pel = mysqli_query($conn, "SELECT * FROM pelanggan WHERE id_user = '$id_user'");
$dp = mysqli_fetch_array($pel);
$id_pelanggan = $dp['id_pelanggan'];

// Ambil semua tagihan pelanggan ini KECUALI yang status-nya Lunas
$sql = mysqli_query($conn, "
    SELECT p.bulan, p.tahun, p.meter_awal, p.meter_akhir, 
           t.id_tagihan, t.jumlah_meter, t.total_bayar, t.status
    FROM pemakaian p 
    JOIN tagihan t ON p.id_pemakaian = t.id_pemakaian 
    WHERE p.id_pelanggan = '$id_pelanggan' AND LOWER(t.status) != 'lunas'
    ORDER BY p.tahun DESC, p.bulan DESC
");
?>

<style>
    .container-box {
        max-width: 900px;
        margin: 40px auto;
        padding: 25px 30px;
        background-color: #ffffff;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        border-radius: 10px;
        font-family: Arial, sans-serif;
    }

    .container-box h2 {
        text-align: center;
        margin-bottom: 25px;
        color: #333;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
        font-size: 14px;
    }

    th, td {
        border: 1px solid #ddd;
        padding: 10px;
        text-align: center;
    }

    th {
        background-color: #f5f5f5;
    }

    .btn-bayar {
        background-color: #28a745;
        color: white;
        padding: 6px 12px;
        text-decoration: none;
        border-radius: 4px;
        font-size: 14px;
        display: inline-block;
    }

    .btn-bayar:hover {
        background-color: #218838;
    }
</style>

<div class="container-box">
    <h2>Tagihan Listrik Anda</h2>
    <table>
        <tr>
            <th>Bulan</th>
            <th>Tahun</th>
            <th>Meter Awal</th>
            <th>Meter Akhir</th>
            <th>Jumlah Meter</th>
            <th>Total Bayar</th>
            <th>Status / Aksi</th>
        </tr>
        <?php
        if (mysqli_num_rows($sql) > 0) {
            while ($data = mysqli_fetch_array($sql)) {
                echo "<tr>
                    <td>{$data['bulan']}</td>
                    <td>{$data['tahun']}</td>
                    <td>{$data['meter_awal']}</td>
                    <td>{$data['meter_akhir']}</td>
                    <td>{$data['jumlah_meter']} kWh</td>
                    <td>Rp. " . number_format($data['total_bayar'], 0, ',', '.') . "</td>
                    <td>";

                if (strtolower($data['status']) == 'belum dibayar') {
                    echo "{$data['status']}<br>
                          <a class='btn-bayar' href='bayar.php?id_tagihan={$data['id_tagihan']}'>Bayar</a>";
                } else {
                    echo $data['status'];
                }

                echo "</td></tr>";
            }
        } else {
            echo "<tr><td colspan='7'>Tidak ada tagihan yang perlu ditampilkan.</td></tr>";
        }
        ?>
    </table>
</div>
