<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "sifosis";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Set timezone ke Indonesia untuk semua halaman
date_default_timezone_set('Asia/Jakarta');
?> 