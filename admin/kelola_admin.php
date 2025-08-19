<?php
$title = "Kelola Admin";
include 'admin_layout.php';
include '../koneksi.php';

if ($_SESSION['role'] != 'superadmin') {
    echo "<script>alert('Akses ditolak!'); window.location='dashboard.php';</script>";
    exit;
}

// Tambah admin
if (isset($_POST['simpan'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = 'admin';

    $cek = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Username sudah digunakan');</script>";
    } else {
        mysqli_query($conn, "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')");
        echo "<script>alert('Admin berhasil ditambahkan'); window.location='kelola_admin.php';</script>";
    }
}

// Hapus admin
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM users WHERE id_user='$id' AND role='admin'");
    echo "<script>alert('Admin berhasil dihapus'); window.location='kelola_admin.php';</script>";
}

// Ambil semua admin
$data = mysqli_query($conn, "SELECT * FROM users WHERE role='admin'");
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    /* body {
        font-family: Arial, sans-serif;
        background-color: #f0f4ff;
    } */

    .btn {
        display: inline-block;
        padding: 6px 12px;
        text-decoration: none;
        color: white;
        border-radius: 4px;
        transition: background-color 0.3s ease;
        font-size: 14px;
        border: none;
        cursor: pointer;
    }

    .btn:hover {
        filter: brightness(0.9);
    }

    .box {
        background: #fff;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0px 2px 6px rgba(0, 0, 0, 0.1);
        margin-bottom: 20px;
    }

    .form-group {
        margin-bottom: 15px;
    }

    input[type="text"],
    input[type="password"] {
        width: 100%;
        padding: 8px;
        border-radius: 5px;
        border: 1px solid #ccc;
        box-sizing: border-box;
    }

    .form-container {
        max-width: 400px;
        margin-left: 0;
        margin-right: auto;
    }

    h2, h3 {
        margin-top: 0;
    }
    th {
        color: white;
    }
</style>

<h2>Kelola Admin</h2>

<div class="box form-container">
    <h2>Tambah Admin</h2>
    <form method="post">
        <div class="form-group">
            <label>Username:</label>
            <input type="text" name="username" required>
        </div>

        <div class="form-group">
            <label>Password:</label>
            <div style="position: relative;">
                <input type="password" name="password" id="passwordInput" required style="padding-right: 30px;">
                <i class="fas fa-eye" id="togglePassword" onclick="togglePassword()" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer;"></i>
            </div>
        </div>

        <button type="submit" name="simpan" class="btn" style="background-color: #28a745;">Simpan</button>
    </form>
</div>

<div class="box">
    <h2>Daftar Admin</h2>
    <table style="width: 100%; border-collapse: collapse;">
        <thead style="background-color:#5CB3FF;">
            <tr>
                <th style="border: 0.5px solid #ccc; padding: 8px;">No</th>
                <th style="border: 0.5px solid #ccc; padding: 8px;">Username</th>
                <th style="border: 0.5px solid #ccc; padding: 8px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            while ($d = mysqli_fetch_array($data)) {
                echo "<tr>
                        <td style='border: 0.5px solid #ccc; padding: 8px; text-align:center;'>$no</td>
                        <td style='border: 0.5px solid #ccc; padding: 8px;'>$d[username]</td>
                        <td style='border: 0.5px solid #ccc; padding: 8px; text-align:center;'>
                            <a href='?hapus=$d[id_user]' class='btn' style='background-color:#dc3545;' onclick=\"return confirm('Yakin ingin menghapus admin ini?')\">Hapus</a>
                        </td>
                      </tr>";
                $no++;
            }
            if (mysqli_num_rows($data) == 0) {
                echo "<tr><td colspan='3' style='text-align:center; padding:10px;'>Belum ada data admin.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<script>
    function togglePassword() {
        const passwordInput = document.getElementById("passwordInput");
        const toggleIcon = document.getElementById("togglePassword");

        if (passwordInput.type === "password") {
            passwordInput.type = "text";
            toggleIcon.classList.remove("fa-eye");
            toggleIcon.classList.add("fa-eye-slash");
        } else {
            passwordInput.type = "password";
            toggleIcon.classList.remove("fa-eye-slash");
            toggleIcon.classList.add("fa-eye");
        }
    }
</script>


</div> <!-- Penutup .content -->
</body>
</html>
