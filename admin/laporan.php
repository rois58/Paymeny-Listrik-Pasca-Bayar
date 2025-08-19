<?php
$title = "Laporan Pemakaian & Pembayaran";
include 'admin_layout.php';
include '../koneksi.php';

$query = mysqli_query($conn, "
    SELECT 
        pl.nama_pelanggan, pl.no_kwh,
        pk.bulan, pk.tahun,
        pk.meter_awal, pk.meter_akhir,
        t.jumlah_meter, t.total_bayar, t.status
    FROM 
        pemakaian pk
    JOIN pelanggan pl ON pk.id_pelanggan = pl.id_pelanggan
    JOIN tagihan t ON t.id_pemakaian = pk.id_pemakaian
    WHERE t.status = 'lunas'
    ORDER BY pk.tahun DESC, pk.bulan DESC
");
?>

<style>
    .box {
        background: #fff;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0px 2px 6px rgba(0, 0, 0, 0.1);
        margin: 20px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    th, td {
        border: 1px solid #ccc;
        padding: 10px;
        text-align: center;
    }

    th {
        background-color: #5CB3FF;
        color: white;
    }

    h2 {
        margin-bottom: 10px;
    }
</style>

<div class="box">
    <h2>Laporan Pemakaian</h2>
    <table>
        <tr>
            <th>No</th>
            <th>Nama Pelanggan</th>
            <th>No KWH</th>
            <th>Bulan</th>
            <th>Tahun</th>
            <th>Meter Awal</th>
            <th>Meter Akhir</th>
            <th>Jumlah Meter</th>
            <th>Total Bayar</th>
            <th>Status</th>
        </tr>

        <?php
        $no = 1;
        while ($row = mysqli_fetch_array($query)) {
            echo "<tr>
                <td>$no</td>
                <td>$row[nama_pelanggan]</td>
                <td>$row[no_kwh]</td>
                <td>$row[bulan]</td>
                <td>$row[tahun]</td>
                <td>$row[meter_awal]</td>
                <td>$row[meter_akhir]</td>
                <td>$row[jumlah_meter]</td>
                <td>Rp " . number_format($row['total_bayar'], 0, ',', '.') . "</td>
                <td style='color: green; font-weight: bold;'>$row[status]</td>
            </tr>";
            $no++;
        }

        if (mysqli_num_rows($query) == 0) {
            echo "<tr><td colspan='10'>Belum ada data pemakaian.</td></tr>";
        }
        ?>
    </table>
</div>

</div> <!-- close .main-content -->
</body>
</html>
