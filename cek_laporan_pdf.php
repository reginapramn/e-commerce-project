<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

require_once('tcpdf/tcpdf.php');

$user_id = $_SESSION['user_id'];

// Ambil filter dari URL
$start_month = isset($_GET['start_month']) ? $_GET['start_month'] : '';
$end_month = isset($_GET['end_month']) ? $_GET['end_month'] : '';

$filter_sql = "";
$periode_label = "Semua Periode";
if ($start_month && $end_month) {
    $filter_sql = "AND invoice_date BETWEEN '$start_month-01' AND LAST_DAY('$end_month-01')";
    $periode_label = "Periode: $start_month s/d $end_month";
} elseif ($start_month) {
    $filter_sql = "AND DATE_FORMAT(invoice_date, '%Y-%m') = '$start_month'";
    $periode_label = "Periode: $start_month";
}

// Ambil data untuk laporan
$query = mysqli_query($koneksi, "
    SELECT 
        YEAR(invoice_date) AS tahun,
        MONTH(invoice_date) AS bulan,
        COUNT(*) AS jumlah_invoice,
        SUM(total_amount) AS total_transaksi
    FROM 
        invoices
    WHERE
        user_id = '$user_id'
        $filter_sql
    GROUP BY 
        YEAR(invoice_date),
        MONTH(invoice_date)
    ORDER BY 
        tahun DESC, bulan DESC
");

// Siapkan HTML tabel laporan
$html = "
<h2>Laporan Bulanan Transaksi</h2>
<p>$periode_label</p>
<table border='1' cellpadding='5'>
    <thead>
        <tr>
            <th>Bulan</th>
            <th>Jumlah Invoice</th>
            <th>Total Transaksi (Rp)</th>
        </tr>
    </thead>
    <tbody>
";

$total_invoice = 0;
$total_nominal = 0;

while ($row = mysqli_fetch_assoc($query)) {
    $bulan = $row['tahun'] . '-' . str_pad($row['bulan'], 2, '0', STR_PAD_LEFT);
    $jumlah_invoice = $row['jumlah_invoice'];
    $total_transaksi = number_format($row['total_transaksi'], 0, ',', '.');

    $total_invoice += $row['jumlah_invoice'];
    $total_nominal += $row['total_transaksi'];

    $html .= "
        <tr>
            <td>$bulan</td>
            <td align='center'>$jumlah_invoice</td>
            <td align='right'>Rp $total_transaksi</td>
        </tr>
    ";
}

// Tambahkan total keseluruhan
$html .= "
    <tr>
        <th>Total</th>
        <th align='center'>$total_invoice</th>
        <th align='right'>Rp " . number_format($total_nominal, 0, ',', '.') . "</th>
    </tr>
";

$html .= "</tbody></table>";

// Buat PDF
$pdf = new TCPDF();
$pdf->AddPage();
$pdf->SetFont('dejavusans', '', 10);
$pdf->writeHTML($html, true, false, true, false, '');
$pdf->Output('Laporan_Bulanan.pdf', 'I');
exit();
?>
