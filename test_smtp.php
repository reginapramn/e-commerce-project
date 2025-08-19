<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->SMTPDebug = 2; // lihat detail debug
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = '21081010246@student.upnjatim.ac.id'; // ganti dengan emailmu
    $mail->Password = 'bbaiufjuqgirlncn';   // ganti dengan App Password Gmail
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    // SET FROM DAN TO UNTUK TESTING
    $mail->setFrom('21081010246@student.upnjatim.ac.id', 'Tes Kirim PHPMailer');
    $mail->addAddress('reginapramnesti@gmail.com', 'Regina');

    $mail->Subject = 'Tes Kirim PHPMailer dari XAMPP';
    $mail->Body = 'Halo, ini adalah email test dari PHPMailer di XAMPP untuk memastikan SMTP berfungsi.';

    // ✅ TARUH DI SINI SEBELUM $mail->send()
    $mail->SMTPOptions = array(
        'ssl' => array(
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true
        )
    );

    $mail->send();
    echo "✅ Email test berhasil dikirim.";
} catch (Exception $e) {
    echo "❌ Email gagal dikirim. Error: {$mail->ErrorInfo}";
}
?>
