<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->SMTPDebug = 2;
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = '21081010246@student.upnjatim.ac.id';
    $mail->Password = 'bbaiufjuqgirlncn';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port = 587;
    $mail->SMTPDebug = 2; // untuk melihat detail debug

    $mail->setFrom('21081010246@student.upnjatim.ac.id', 'Tes Kirim PHPMailer');
    $mail->addAddress('reginapramnesti@gmail.com', 'Regina');

    $mail->Subject = 'Test Email dari PHPMailer';
    $mail->Body = 'Ini hanya test email, ignore saja.';

    $mail->send();
    echo "✅ Email test berhasil dikirim.";
} catch (Exception $e) {
    echo "❌ Email gagal dikirim. Error: {$mail->ErrorInfo}";
}
?>
