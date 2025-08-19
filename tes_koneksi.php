<?php
$koneksi = mysqli_connect("localhost", "root", "", "oss_alat_kesehatan");

if ($koneksi) {
    echo "Koneksi Berhasil!";
} else {
    echo "Koneksi Gagal: " . mysqli_connect_error();
}
?>
