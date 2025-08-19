<?php
session_start();
include 'koneksi.php';

// Cek jika belum login
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Ambil ID vendor yang login
$vendor_id = $_SESSION['user_id'];

// Ambil ID produk dari URL
$id = $_GET['id'];

// Hapus hanya jika produk milik vendor tersebut
$delete = mysqli_query($koneksi, "DELETE FROM products WHERE id='$id' AND vendor_id='$vendor_id'");

if ($delete) {
    // Jika berhasil dihapus, redirect kembali ke dashboard vendor
    header("Location: vendor_dashboard.php");
    exit();
} else {
    // Jika gagal, tampilkan pesan error
    echo "Gagal menghapus: " . mysqli_error($koneksi);
}
?>
