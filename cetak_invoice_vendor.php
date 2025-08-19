<?php
require('fpdf/fpdf.php');
include 'koneksi.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$order_id = $_GET['order_id'];

// Ambil data order
$order = mysqli_query($koneksi, "
    SELECT o.*, u.username
    FROM orders o
    JOIN users u ON o.user_id = u.id
    WHERE o.id = '$order_id'
");

if (mysqli_num_rows($order) == 0) {
    echo "Order tidak ditemukan.";
    exit();
}

$o = mysqli_fetch_assoc($order);

// Buat PDF invoice
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'Invoice Pembelian',0,1,'C');
$pdf->Ln(10);

$pdf->SetFont('Arial','',12);
$pdf->Cell(50,10,'Nama Pemesan:',0,0);
$pdf->Cell(0,10,$o['username'],0,1);
$pdf->Cell(50,10,'Alamat Pengiriman:',0,0);
$pdf->MultiCell(0,10,$o['shipping_address'],0,1);
$pdf->Cell(50,10,'Metode Pembayaran:',0,0);
$pdf->Cell(0,10,$o['payment_method'],0,1);
$pdf->Cell(50,10,'Tanggal Pesanan:',0,0);
$pdf->Cell(0,10,$o['order_date'],0,1);
$pdf->Cell(50,10,'Total Bayar:',0,0);
$pdf->Cell(0,10,'Rp'.number_format($o['total_amount']),0,1);

$pdf->Ln(10);
$pdf->Cell(0,10,'Terima kasih telah berbelanja!',0,1,'C');

$pdf->Output("I","Invoice_Order_".$order_id.".pdf");
?>
