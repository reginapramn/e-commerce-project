<?php
$host = "localhost:8111"; // port baru
$user = "root";
$pass = "";
$db   = "oss_alat_kesehatan";

$koneksi = mysqli_connect($host, $user, $pass, $db);
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
