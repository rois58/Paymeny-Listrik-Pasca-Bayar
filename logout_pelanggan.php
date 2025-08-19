<?php
session_name('pelanggan_session');
session_start();
session_destroy();
header("Location: login_pelanggan.php");
exit;
