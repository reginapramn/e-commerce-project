<?php
require('fpdf/fpdf.php');
include 'koneksi.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$vendor_id = $_SESSION['user_id'];

// Ambil transaksi terkait produk vendor
$orders = mysqli_query($koneksi, "
    SELECT o.*, u.username
    FROM orders o
    JOIN users u ON o.user_id = u.id
    WHERE o.id IN (
        SELECT DISTINCT oi.order_id
        FROM order_items oi
        JOIN products p ON oi.product_id = p.id
        WHERE p.vendor_id = '$vendor_id'
    )
");

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,10,'Laporan Transaksi Vendor',0,1,'C');
$pdf->Ln(5);

$pdf->SetFont('Arial','B',12);
$pdf->Cell(10,10,'No',1);
$pdf->Cell(40,10,'Nama Pemesan',1);
$pdf->Cell(35,10,'Total',1);
$pdf->Cell(60,10,'Alamat',1);
$pdf->Cell(25,10,'Metode',1);
$pdf->Cell(20,10,'Tanggal',1);
$pdf->Ln();

$pdf->SetFont('Arial','',10);
$no = 1;
while ($o = mysqli_fetch_assoc($orders)) {
    $pdf->Cell(10,10,$no++,1);
    $pdf->Cell(40,10,$o['username'],1);
    $pdf->Cell(35,10,'Rp'.number_format($o['total_amount']),1);
    $pdf->Cell(60,10,substr($o['shipping_address'],0,30).'...',1);
    $pdf->Cell(25,10,$o['payment_method'],1);
    $pdf->Cell(20,10,$o['order_date'],1);
    $pdf->Ln();
}

$pdf->Output("I","Laporan_Transaksi_Vendor.pdf");
?>
