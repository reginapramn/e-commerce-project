<?php
session_start();

//  Library TCPDF
require_once('tcpdf/tcpdf.php');

//  Library PHPMailer
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Koneksi database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "oss_alat_kesehatan";
$port = 8111;

$koneksi = mysqli_connect($host, $user, $pass, $db, $port);
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

//  Validasi login
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

//  Ambil data order, user, dan order items
$order_id = intval($_GET['order_id']);
$order_query = mysqli_query($koneksi, "SELECT * FROM orders WHERE id = '$order_id'");
$order = mysqli_fetch_assoc($order_query);

$user_id = $order['user_id'];
$user_query = mysqli_query($koneksi, "SELECT * FROM users WHERE id = '$user_id'");
$user = mysqli_fetch_assoc($user_query);

$items_query = mysqli_query($koneksi, "SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = '$order_id'");

//  Generate PDF
$pdf = new TCPDF();
$pdf->AddPage();

$html = "<h1>Invoice Order #$order_id</h1>";
$html .= "<p><strong>Nama:</strong> " . htmlspecialchars($user['username']) . "<br>";
$html .= "<strong>Email:</strong> " . htmlspecialchars($user['email']) . "<br>";
$html .= "<strong>Alamat Kirim:</strong> " . htmlspecialchars($order['shipping_address']) . "<br>";
$html .= "<strong>Metode Pembayaran:</strong> " . htmlspecialchars($order['payment_method']) . "</p>";

$html .= "<table border='1' cellpadding='4'><tr><th>Nama Produk</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th></tr>";

$total = 0;
while ($item = mysqli_fetch_assoc($items_query)) {
    $name = htmlspecialchars($item['name']);
    $price = $item['price'];
    $qty = $item['quantity'];
    $subtotal = $price * $qty;
    $total += $subtotal;
    $html .= "<tr><td>$name</td><td>Rp " . number_format($price, 0, ',', '.') . "</td><td>$qty</td><td>Rp " . number_format($subtotal, 0, ',', '.') . "</td></tr>";
}
$html .= "<tr><td colspan='3'><strong>Total</strong></td><td><strong>Rp " . number_format($total, 0, ',', '.') . "</strong></td></tr>";
$html .= "</table>";

//  Simpan PDF ke folder invoices
if (!is_dir('invoices')) {
    mkdir('invoices', 0777, true);
}
$pdf_filename = "Invoice_Order_$order_id.pdf";
$pdf_path = __DIR__ . "/invoices/" . $pdf_filename;
$pdf->writeHTML($html, true, false, true, false, '');
$pdf->Output($pdf_path, 'F'); // simpan ke server

//  Simpan data invoice ke database untuk laporan bulanan
$invoice_file_db = "invoices/" . $pdf_filename;
mysqli_query($koneksi, "INSERT INTO invoices (user_id, order_id, total_amount, invoice_file) VALUES ('$user_id', '$order_id', '$total', '$invoice_file_db')");

//  Kirim email dengan lampiran PDF
$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = '21081010246@student.upnjatim.ac.id'; // email APP PASSWORD
    $mail->Password = 'bbaiufjuqgirlncn';   // app password
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    // Bypass SSL jika perlu => KARENA ERROR
    $mail->SMTPOptions = array(
        'ssl' => array(
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true
        )
    );

    $mail->setFrom('21081010246@student.upnjatim.ac.id', 'Toko Alat Kesehatan');
    $mail->addAddress($user['email'], $user['username']);
    $mail->Subject = 'Invoice Pembelian - Toko Alat Kesehatan';
    $mail->Body = 'Terima kasih telah berbelanja di Toko Alat Kesehatan. Invoice terlampir.';
    $mail->addAttachment($pdf_path);

    if ($mail->send()) {
        $_SESSION['success'] = "✅ Invoice berhasil dikirim ke email Anda.";
    } else {
        $_SESSION['error'] = "❌ Gagal mengirim invoice. Error: " . $mail->ErrorInfo;
    }
} catch (Exception $e) {
    $_SESSION['error'] = "❌ Gagal mengirim invoice. Error: {$mail->ErrorInfo}";
}

// Simpan session untuk ditampilkan di `invoice_sent.php`
$_SESSION['invoice_file'] = $pdf_filename;

//  Redirect ke halaman tampilan notifikasi & link
header("Location: invoice_sent.php");
exit();

?>
