<?php
// Nama Modul      : Input Pemakaian Listrik
// Versi           : 1.0
// Dibuat oleh     : Muhamad Rois Alfariji
// Tanggal         : 20 Juli 2025
// Deskripsi       : Modul ini digunakan oleh admin untuk mencatat pemakaian listrik pelanggan setiap bulan.
// Fungsi Utama    :
//   - Menerima input meter awal dan akhir
//   - Menyimpan data penggunaan ke database
//   - Menghitung jumlah meter dan tarif berdasarkan tarif pelanggan
//   - Mempersiapkan data tagihan listrik
// Dependencies     : koneksi.php, session admin

$title = "Input Pemakaian";
include 'admin_layout.php';
include '../koneksi.php';

// Proses Hapus
if (isset($_GET['hapus'])) {
    $id_tagihan = $_GET['hapus'];

    // Hapus dari tabel tagihan dan pemakaian
    $data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id_pemakaian FROM tagihan WHERE id_tagihan = '$id_tagihan'"));
    $id_pemakaian = $data['id_pemakaian'];

    mysqli_query($conn, "DELETE FROM tagihan WHERE id_tagihan = '$id_tagihan'");
    mysqli_query($conn, "DELETE FROM pemakaian WHERE id_pemakaian = '$id_pemakaian'");
    echo "<script>alert('Data berhasil dihapus'); window.location='input_pemakaian.php';</script>";
}

// Proses Simpan / Edit
if (isset($_POST['simpan'])) {
    $id_pelanggan = $_POST['id_pelanggan'];
    $bulan = $_POST['bulan'];
    $tahun = $_POST['tahun'];
    $awal = $_POST['meter_awal'];
    $akhir = $_POST['meter_akhir'];
    $id_tagihan = $_POST['id_tagihan'] ?? null;

    $tarif = mysqli_fetch_assoc(mysqli_query($conn, "
        SELECT t.tarif_perkwh 
        FROM pelanggan p 
        JOIN tarif t ON p.id_tarif = t.id_tarif 
        WHERE p.id_pelanggan = '$id_pelanggan'
    "));
    $tarif_per_kwh = $tarif['tarif_perkwh'];
    $jumlah_meter = $akhir - $awal;
    $total_bayar = $jumlah_meter * $tarif_per_kwh;

    if ($id_tagihan) {
        // Edit
        $data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id_pemakaian FROM tagihan WHERE id_tagihan = '$id_tagihan'"));
        $id_pemakaian = $data['id_pemakaian'];

        mysqli_query($conn, "UPDATE pemakaian SET id_pelanggan='$id_pelanggan', bulan='$bulan', tahun='$tahun', meter_awal='$awal', meter_akhir='$akhir' WHERE id_pemakaian='$id_pemakaian'");
        mysqli_query($conn, "UPDATE tagihan SET jumlah_meter='$jumlah_meter', total_bayar='$total_bayar' WHERE id_tagihan='$id_tagihan'");
        echo "<script>alert('Data berhasil diedit'); window.location='input_pemakaian.php';</script>";
    } else {
        // Simpan baru
        mysqli_query($conn, "INSERT INTO pemakaian (id_pelanggan, bulan, tahun, meter_awal, meter_akhir) 
        VALUES ('$id_pelanggan', '$bulan', '$tahun', '$awal', '$akhir')");
        $id_pemakaian = mysqli_insert_id($conn);
        mysqli_query($conn, "INSERT INTO tagihan (id_pemakaian, jumlah_meter, total_bayar, status)
        VALUES ('$id_pemakaian', '$jumlah_meter', '$total_bayar', 'belum bayar')");
        echo "<script>alert('Pemakaian berhasil ditambahkan'); window.location='input_pemakaian.php';</script>";
    }
}

// Jika mode edit
$data_edit = null;
if (isset($_GET['edit'])) {
    $id_tagihan = $_GET['edit'];
    $data_edit = mysqli_fetch_assoc(mysqli_query($conn, "
        SELECT t.*, p.id_pelanggan, pk.bulan, pk.tahun, pk.meter_awal, pk.meter_akhir 
        FROM tagihan t
        JOIN pemakaian pk ON t.id_pemakaian = pk.id_pemakaian
        JOIN pelanggan p ON pk.id_pelanggan = p.id_pelanggan
        WHERE t.id_tagihan = '$id_tagihan'
    "));
}
?>

<style>
    form {
        max-width: 500px;
        margin-bottom: 40px;
    }
    label {
        font-weight: medium;
        margin-top: 10px;
        display: block;
    }
    select, button {
        width: 100%;
        padding: 8px;
        margin-top: 4px;
        margin-bottom: 12px;
        border: 1px solid #ccc;
        border-radius: 5px;
    }
    input {
        width: 96%;
        padding: 8px;
        margin-top: 4px;
        margin-bottom: 12px;
        border: 1px solid #ccc;
        border-radius: 5px;
    }
    button {
        background-color: #5CB3FF;
        color: white;
        border: none;
        cursor: pointer;
    }
    button:hover{
        background-color: #3399FF;
    }
    table {
        border-collapse: collapse;
        width: 100%; 
    }

    table th, table td {
        border: 1px solid rgba(0, 0, 0, 0.5);
        padding: 10px;
        text-align: center;
    }
    table th {
        background-color: #5CB3FF;
    }
    table th{
        color: white;
    }
    .btn {
        padding: 5px 10px;
        border-radius: 5px;
        text-decoration: none;
        color: white;
    }
    .btn-batal-edit {
        background-color: #B6B6B4;
        display: inline-block;
        padding: 8px;
        text-align: center;
        margin-left: 0px;
        text-decoration: none;
        color: white;
        border-radius: 4px;
        transition: background-color 0.3s;
    }
    .btn-batal-edit:hover {
        background-color: #6D6968; 
    }
    .edit { 
        background-color: #ffc107; 
    }
    .edit:hover{
        background-color: #e0a800;
    }
    .hapus { background-color: #dc3545; }
    .hapus:hover { background-color: #c82333; }

    .box {
        background-color: #ffffff;
        border: 1px solid #ccc;
        border-radius: 8px;
        padding: 20px;
        width: 47%;
        height: auto;
        margin-bottom: 30px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }
    .box h2 {
        margin-top: 0;
        font-size: 20px;
        margin-bottom: 15px;
    }
    .table-container {
        background-color: #fff;
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 20px;
        margin-top: 30px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.05);
    }
    .table-container h2 {
        margin-top: 0;
        margin-bottom: 15px;
        font-size: 18px;
    }
</style>
<div class="box">
<h2>Input Pemakaian Listrik</h2>
<form method="post">
    <input type="hidden" name="id_tagihan" value="<?= $data_edit['id_tagihan'] ?? '' ?>">
    
    <label>Pilih Pelanggan:</label>
    <select name="id_pelanggan" required>
        <option value="">-- Pilih --</option>
        <?php
        $pel = mysqli_query($conn, "SELECT * FROM pelanggan");
        while ($p = mysqli_fetch_array($pel)) {
            $selected = ($data_edit && $data_edit['id_pelanggan'] == $p['id_pelanggan']) ? 'selected' : '';
            echo "<option value='$p[id_pelanggan]' $selected>$p[nama_pelanggan] - $p[no_kwh]</option>";
        }
        ?>
    </select>

    <label>Bulan:</label>
    <select name="bulan" required>
        <option value="">-- Pilih Bulan --</option>
        <?php
        $bulan_arr = ["01"=>"Januari", "02"=>"Februari", "03"=>"Maret", "04"=>"April", "05"=>"Mei", "06"=>"Juni", "07"=>"Juli", "08"=>"Agustus", "09"=>"September", "10"=>"Oktober", "11"=>"November", "12"=>"Desember"];
        foreach ($bulan_arr as $kode => $nama) {
            $sel = ($data_edit && $data_edit['bulan'] == $kode) ? 'selected' : '';
            echo "<option value='$kode' $sel>$nama</option>";
        }
        ?>
    </select>

    <label>Tahun:</label>
    <input type="number" name="tahun" value="<?= $data_edit['tahun'] ?? '' ?>" required>

    <label>Meter Awal:</label>
    <input type="number" name="meter_awal" value="<?= $data_edit['meter_awal'] ?? '' ?>" required>

    <label>Meter Akhir:</label>
    <input type="number" name="meter_akhir" value="<?= $data_edit['meter_akhir'] ?? '' ?>" required>

    <button type="submit" name="simpan"><?= $data_edit ? 'Update' : 'Simpan' ?></button>
    <?php if (isset($_GET['edit'])): ?>
        <a href="input_pemakaian.php" class="btn-batal-edit">Batal Edit</a>
    <?php endif; ?>
</form>
</div>

<!-- TABEL TAGIHAN BELUM DIBAYAR -->
<div class="table-container">
<h2>Data Pemakaian Belum Dibayar</h2>
<table>
    <tr>
        <th>No</th>
        <th>Pelanggan</th>
        <th>Bulan</th>
        <th>Tahun</th>
        <th>Meter</th>
        <th>Total</th>
        <th>Aksi</th>
    </tr>
    <?php
    $no = 1;
    $query = mysqli_query($conn, "
        SELECT t.*, pk.*, p.nama_pelanggan 
        FROM tagihan t
        JOIN pemakaian pk ON t.id_pemakaian = pk.id_pemakaian
        JOIN pelanggan p ON pk.id_pelanggan = p.id_pelanggan
        WHERE t.status = 'belum bayar'
        ORDER BY pk.tahun DESC, pk.bulan DESC
    ");
    while ($row = mysqli_fetch_assoc($query)) {
        echo "<tr>
            <td>$no</td>
            <td>{$row['nama_pelanggan']}</td>
            <td>{$row['bulan']}</td>
            <td>{$row['tahun']}</td>
            <td>{$row['meter_awal']} - {$row['meter_akhir']} ({$row['jumlah_meter']} Kwh)</td>
            <td>Rp " . number_format($row['total_bayar']) . "</td>
            <td>
                <a href='input_pemakaian.php?edit={$row['id_tagihan']}' class='btn edit'>Edit</a>
                <a href='input_pemakaian.php?hapus={$row['id_tagihan']}' class='btn hapus' onclick='return confirm(\"Yakin hapus?\")'>Hapus</a>
            </td>
        </tr>";
        $no++;
    }
    if (mysqli_num_rows($query) == 0) {
        echo "<tr><td colspan='7' align='center'>Yahahahaha POKE</td></tr>";
    }
    ?>
</table>
</div>
