<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Tampilkan link kembali ke dashboard
echo "<p>{$_SESSION['success']}</p>";
echo "<a href='dashboard.php'>🔙 Kembali ke Dashboard</a><br><br>";

// Tampilkan invoice
if (!isset($_GET['file'])) {
    echo "Invoice file tidak ditemukan.";
    exit();
}

$file = basename($_GET['file']);
$file_path = __DIR__ . "/invoices/" . $file;

if (!file_exists($file_path)) {
    echo "File tidak ditemukan.";
    exit();
}

header("Content-type: application/pdf");
header("Content-Disposition: inline; filename=" . $file);
readfile($file_path);
exit();
?>
