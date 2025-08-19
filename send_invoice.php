<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';
require_once('tcpdf/tcpdf.php');

// Koneksi database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "oss_alat_kesehatan";

$koneksi = mysqli_connect($host, $user, $pass, $db);
if (!$koneksi) { die("Koneksi gagal: " . mysqli_connect_error()); }

$order_id = intval($_GET['order_id']);

// Ambil data order dan user
$order_query = mysqli_query($koneksi, "SELECT * FROM orders WHERE id = '$order_id'");
$order = mysqli_fetch_assoc($order_query);
$user_id = $order['user_id'];
$user_query = mysqli_query($koneksi, "SELECT * FROM users WHERE id = '$user_id'");
$user = mysqli_fetch_assoc($user_query);

// Ambil item
$items_query = mysqli_query($koneksi, "SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = '$order_id'");

// Generate PDF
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

$pdf->writeHTML($html, true, false, true, false, '');

// Simpan PDF sementara
$filename = "Invoice_Order_$order_id.pdf";
$pdf_path = __DIR__ . "/" . $filename;
$pdf->Output($pdf_path, 'F');

// Kirim email menggunakan PHPMailer
$mail = new PHPMailer(true);

try {
    // Konfigurasi SMTP Gmail (App Password WAJIB)
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;

    // === DI SINI EMAIL DAN APP PASSWORD KAMU ===
    $mail->Username = '21081010246@student.upnjatim.ac.id';         // Email Gmail kamu
    $mail->Password = 'bbaiufjuqgirlncn';             // App Password (16 digit, TANPA SPASI)

    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // SSL
    $mail->Port = 465;

    // Pengaturan email
    $mail->setFrom('21081010246@student.upnjatim.ac.id', 'Toko Alat Kesehatan');
    $mail->addAddress($user['email'], $user['username']);

    $mail->isHTML(true);
    $mail->Subject = 'Invoice Pembelian Anda';
    $mail->Body = 'Terima kasih telah berbelanja di Toko Alat Kesehatan. Invoice terlampir sebagai bukti pembelian Anda.';

    // Lampiran PDF invoice
    $mail->addAttachment($pdf_path, $filename);

    // Kirim email
    $mail->send();
    echo "✅ Invoice berhasil dikirim ke <strong>" . htmlspecialchars($user['email']) . "</strong>";
} catch (Exception $e) {
    echo "❌ Gagal mengirim invoice.<br>Error: " . htmlspecialchars($mail->ErrorInfo);
}

// Hapus file PDF setelah terkirim
unlink($pdf_path);
?>
