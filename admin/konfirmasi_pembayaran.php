<?php
$title = "Konfirmasi Pembayaran";
include 'admin_layout.php';
include '../koneksi.php';

// Proses konfirmasi
if (isset($_GET['konfirmasi'])) {
    $id_tagihan = $_GET['konfirmasi'];
    mysqli_query($conn, "UPDATE tagihan SET status='lunas' WHERE id_tagihan='$id_tagihan'");
    echo "<script>alert('Pembayaran telah dikonfirmasi'); window.location='konfirmasi_pembayaran.php';</script>";
}

// Ambil data pembayaran yang belum dikonfirmasi
$query = mysqli_query($conn, "
    SELECT 
        p.id_pembayaran, t.id_tagihan, pl.nama_pelanggan, pl.no_kwh, t.total_bayar, pb.bukti_bayar, pb.tanggal_bayar
    FROM 
        pembayaran pb
    JOIN tagihan t ON pb.id_tagihan = t.id_tagihan
    JOIN pemakaian pm ON t.id_pemakaian = pm.id_pemakaian
    JOIN pelanggan pl ON pm.id_pelanggan = pl.id_pelanggan
    JOIN pembayaran p ON p.id_pembayaran = pb.id_pembayaran
    WHERE t.status = 'menunggu konfirmasi'
");
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<style>
    table {
        width: 100%;
        border-collapse: collapse;
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(0, 0, 0, 0.5);
        margin-bottom: 20px;
    }

    table th, table td {
        border: 1px solid rgba(0, 0, 0, 0.5);
        padding: 10px;
        text-align: center;
    }

    table thead {
        background-color: #5CB3FF;
        color: white;
    }

    table tbody tr:nth-child(even) {
        background-color: #f2f2f2;
    }

    table a {
        color: #007BFF;
        text-decoration: underline;
    }

    .btn-konfirmasi {
        background-color: #28a745;
        color: white;
        padding: 6px 12px;
        border-radius: 4px;
        text-decoration: none;
        transition: background-color 0.3s;
    }

    .btn-konfirmasi:hover {
        background-color: #218838;
    }

    .no-data {
        padding: 15px;
        text-align: center;
        color: gray;
    }
    .box {
        border: 1px solid #ccc;
        border-radius: 10px;
        padding: 20px;
        background-color: #fff;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        margin-top: 20px;
    }
    .box h2 {
        margin-top: 0;
        font-size: 20px;
        margin-bottom: 15px;
    }
</style>

<div class="box">
<h2 style="margin-bottom: 20px;">Konfirmasi Pembayaran</h2>
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Pelanggan</th>
            <th>No KWH</th>
            <th>Total Bayar</th>
            <th>Tanggal Bayar</th>
            <th>Bukti</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        while ($row = mysqli_fetch_array($query)) {
            echo "<tr>
                <td>$no</td>
                <td>$row[nama_pelanggan]</td>
                <td>$row[no_kwh]</td>
                <td>Rp " . number_format($row['total_bayar'], 0, ',', '.') . "</td>
                <td>$row[tanggal_bayar]</td>
                <td>
                <a href='../uploads/$row[bukti_bayar]' target='_blank' title='Lihat Bukti'>
                        <i class='fas fa-eye'></i>
                    </a>
                </td>            
                <td>
                    <a href='?konfirmasi=$row[id_tagihan]' 
                       class='btn-konfirmasi'
                       onclick=\"return confirm('Konfirmasi pembayaran ini?')\">
                       Konfirmasi
                    </a>
                </td>
            </tr>";
            $no++;
        }

        if (mysqli_num_rows($query) == 0) {
            echo "<tr><td colspan='7' class='no-data'>Tidak ada pembayaran yang menunggu konfirmasi.</td></tr>";
        }
        ?>
    </tbody>
</table>
</div>
</div> <!-- tutup main-content -->
</body>
</html>
