<?php
session_name('pelanggan_session');
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $cek = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password' AND role='pelanggan'");
    if (mysqli_num_rows($cek) > 0) {
        $data = mysqli_fetch_array($cek);
        $_SESSION['id_user'] = $data['id_user'];
        $_SESSION['username'] = $data['username'];
        $_SESSION['role'] = $data['role'];

        // Ambil nama pelanggan dari tabel pelanggan
        $id_user = $data['id_user'];
        $pel = mysqli_query($conn, "SELECT nama_pelanggan FROM pelanggan WHERE id_user='$id_user'");
        if (mysqli_num_rows($pel) > 0) {
            $data_pel = mysqli_fetch_assoc($pel);
            $_SESSION['nama_pelanggan'] = $data_pel['nama_pelanggan'];
        } else {
            $_SESSION['nama_pelanggan'] = 'Pelanggan'; // fallback
        }

        header("Location: pelanggan/home_pelanggan.php");
        exit;
    } else {
        $error = "Login gagal. Cek kembali NoKwh dan password.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Pelanggan</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to right, #6495ED, #007C80); /* biru muda ke ungu */
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .login-box {
            background: #F0F4FF;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            width: 350px;
        }

        .login-box h2 {
            margin-bottom: 20px;
            color: #6495ED;
            text-align: center;
        }

        .login-box input[type="text"],
        .login-box input[type="password"] {
            width: 93.5%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        .login-box button {
            width: 100%;
            padding: 12px;
            background: #6495ED;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        .login-box button:hover{
            background-color: #2B65EC;
        }

        .login-box .error {
            color: red;
            text-align: center;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <form class="login-box" method="post">
        <h2>Login Pelanggan</h2>
        <input type="text" name="username" placeholder="No KWH" required />
        <input type="password" name="password" placeholder="Password" required />
        <button type="submit" name="login">Login</button>
        <?php if (isset($error)) echo "<div class='error'>$error</div>"; ?>
    </form>
</body>
</html>
