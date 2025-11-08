<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../includes/phpmailer/src/PHPMailer.php';
require '../includes/phpmailer/src/SMTP.php';
require '../includes/phpmailer/src/Exception.php';

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'arafatrolanm@gmail.com';
    $mail->Password = 'kmslmjbaaojpqpmb'; // Your Gmail app password
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    $mail->setFrom('arafatrolanm@gmail.com', 'Smart Cinema System');
    $mail->addAddress('arafatrolanm@gmail.com');
    $mail->Subject = 'PHPMailer Test';
    $mail->Body = 'This is a test email from your Cinema System.';

    $mail->send();
    echo '✅ Email sent successfully!';
} catch (Exception $e) {
    echo '❌ Error sending email: ' . $mail->ErrorInfo;
}
?>
