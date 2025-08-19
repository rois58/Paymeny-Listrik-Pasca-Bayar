<?php
session_name('admin_session');
session_start();
include '../koneksi.php';

if ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'superadmin') {
    header("Location: ../login_admin.php");
    exit;
}

$title = "Kelola Pelanggan";
include 'admin_layout.php';

$edit_mode = false;
$edit_data = [];

if (isset($_GET['edit'])) {
    $id_edit = $_GET['edit'];
    $query = mysqli_query($conn, "SELECT * FROM pelanggan WHERE id_pelanggan = '$id_edit'");
    if (mysqli_num_rows($query) > 0) {
        $edit_mode = true;
        $edit_data = mysqli_fetch_assoc($query);
    }
}

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama_pelanggan'];
    $no_kwh = $_POST['no_kwh'];
    $alamat = $_POST['alamat'];
    $id_tarif = $_POST['id_tarif'];
    $password = $no_kwh;

    $cek = mysqli_query($conn, "SELECT * FROM pelanggan WHERE no_kwh='$no_kwh'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('No KWH sudah terdaftar!');</script>";
    } else {
        mysqli_query($conn, "INSERT INTO users (username, password, role) VALUES ('$no_kwh', '$password', 'pelanggan')");
        $id_user = mysqli_insert_id($conn);

        mysqli_query($conn, "INSERT INTO pelanggan (id_user, nama_pelanggan, no_kwh, alamat, id_tarif)
            VALUES ('$id_user', '$nama', '$no_kwh', '$alamat', '$id_tarif')");

        echo "<script>alert('Pelanggan berhasil ditambahkan!'); window.location='kelola_pelanggan.php';</script>";
    }
}

if (isset($_POST['update'])) {
    $id_edit = $_POST['id_edit'];
    $nama = $_POST['nama_pelanggan'];
    $no_kwh = $_POST['no_kwh'];
    $alamat = $_POST['alamat'];
    $id_tarif = $_POST['id_tarif'];

    mysqli_query($conn, "UPDATE pelanggan SET nama_pelanggan='$nama', no_kwh='$no_kwh', alamat='$alamat', id_tarif='$id_tarif' WHERE id_pelanggan='$id_edit'");

    echo "<script>alert('Pelanggan berhasil diperbarui!'); window.location='kelola_pelanggan.php';</script>";
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $pel = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id_user FROM pelanggan WHERE id_pelanggan = '$id'"));
    $id_user = $pel['id_user'];

    mysqli_query($conn, "DELETE FROM pelanggan WHERE id_pelanggan='$id'");
    mysqli_query($conn, "DELETE FROM users WHERE id_user='$id_user'");

    echo "<script>alert('Pelanggan berhasil dihapus!'); window.location='kelola_pelanggan.php';</script>";
}
?>

<style>
    .konten-pelanggan {
        padding: 20px;
        max-width: 900px;
        margin: auto;
    }

    .box {
        background: #fff;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0px 2px 6px rgba(0, 0, 0, 0.1);
        margin-bottom: 30px;
    }

    .box h2 {
        margin-top: 0;
        color: #333;
    }

    .form-group {
        margin-bottom: 15px;
    }

    .form-group label {
        display: block;
        font-weight: medium;
        margin-bottom: 6px;
    }

    .form-group input[type="text"],
    .form-group textarea,
    .form-group select {
        width: 100%;
        max-width: 600px;
        padding: 10px;
        font-size: 14px;
        border: 1px solid #ccc;
        border-radius: 6px;
        box-sizing: border-box;
    }

    .konten-pelanggan button {
        background-color: #5CB3FF;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 6px;
        cursor: pointer;
        font-weight: bold;
        transition: 0.3s;
    }

    .konten-pelanggan button:hover {
        background-color: #3399FF;
    }

    .konten-pelanggan a {
        margin-left: 10px;
        color: #dc3545;
        text-decoration: none;
        font-weight: medium;
    }

    .konten-pelanggan table {
        width: 100%;
        border-collapse: collapse;
        box-shadow: 0 0 5px rgba(0,0,0,0.1);
    }

    .konten-pelanggan table th,
    .konten-pelanggan table td {
        border: 1px solid #aaa;
        padding: 10px;
        text-align: center;
    }

    .konten-pelanggan table th {
        background-color: #5CB3FF;
        color: white;
    }

    .konten-pelanggan form[method="get"] button {
        background-color: #ffc107;
        margin: 0 5px;
    }

    .konten-pelanggan form[method="get"]:last-child button {
        background-color: #dc3545;
    }

    .konten-pelanggan form[method="get"]:last-child button:hover {
        background-color: #c82333;
    }
    .konten-pelanggan h2{
        color: #6495ED;
    }
</style>

<div class="konten-pelanggan">

    <div class="box">
        <h2>Kelola Pelanggan</h2>
        <form method="post">
            <?php if ($edit_mode): ?>
                <input type="hidden" name="id_edit" value="<?= $edit_data['id_pelanggan'] ?>">
            <?php endif; ?>

            <div class="form-group">
                <label>Nama Pelanggan:</label>
                <input type="text" name="nama_pelanggan" value="<?= $edit_data['nama_pelanggan'] ?? '' ?>" required>
            </div>

            <div class="form-group">
                <label>No KWH:</label>
                <input type="text" name="no_kwh" value="<?= $edit_data['no_kwh'] ?? '' ?>" required>
            </div>

            <div class="form-group">
                <label>Alamat:</label>
                <textarea name="alamat" rows="2" required><?= $edit_data['alamat'] ?? '' ?></textarea>
            </div>

            <div class="form-group">
                <label>Daya (Tarif):</label>
                <select name="id_tarif" required>
                    <option value="">-- Pilih Daya --</option>
                    <?php
                    $tarif = mysqli_query($conn, "SELECT * FROM tarif");
                    while ($t = mysqli_fetch_array($tarif)) {
                        $selected = ($edit_data['id_tarif'] ?? '') == $t['id_tarif'] ? "selected" : "";
                        echo "<option value='$t[id_tarif]' $selected>$t[daya] Watt - Rp " . number_format($t['tarif_perkwh'], 0, ',', '.') . "/kWh</option>";
                    }
                    ?>
                </select>
            </div>

            <button type="submit" name="<?= $edit_mode ? 'update' : 'simpan' ?>">
                <?= $edit_mode ? 'Update Pelanggan' : 'Tambah Pelanggan' ?>
            </button>
            <?php if ($edit_mode): ?>
                <a href="kelola_pelanggan.php">❌ Batal Edit</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="box">
        <h2>Daftar Pelanggan</h2>
        <table>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>No KWH</th>
                <th>Alamat</th>
                <th>Daya</th>
                <th>Aksi</th>
            </tr>
            <?php
            $data = mysqli_query($conn, "SELECT p.*, t.daya FROM pelanggan p JOIN tarif t ON p.id_tarif = t.id_tarif");
            $no = 1;
            while ($d = mysqli_fetch_array($data)) {
                echo "<tr>
                        <td>$no</td>
                        <td>$d[nama_pelanggan]</td>
                        <td>$d[no_kwh]</td>
                        <td>$d[alamat]</td>
                        <td>{$d['daya']} Watt</td>
                        <td>
                            <form method='get' style='display:inline-block;'>
                                <input type='hidden' name='edit' value='$d[id_pelanggan]'>
                                <button type='submit'>Edit</button>
                            </form>
                            <form method='get' style='display:inline-block;' onsubmit=\"return confirm('Yakin ingin hapus pelanggan ini?')\">
                                <input type='hidden' name='hapus' value='$d[id_pelanggan]'>
                                <button type='submit'>Hapus</button>
                            </form>
                        </td>
                      </tr>";
                $no++;
            }
            ?>
        </table>
    </div>
</div>
</body>
</html>
