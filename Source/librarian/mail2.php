<?php
require '../../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer;

// Enable SMTP
$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;

// তোমার Gmail account আর App Password
$mail->Username = 'nirob101nstu@gmail.com';
$mail->Password = 'zlcpxqfbbcobljwn';  // App password (স্পেস ছাড়া লিখবে)

// Encryption + Port
$mail->SMTPSecure = 'tls';
$mail->Port = 587;

// Sender and Receiver
$mail->setFrom('nirob101nstu@gmail.com', 'Nirob');
$mail->addAddress('nirob102nstu@gmail.com', 'Nirob'); // Receiver email
$mail->addReplyTo('nirob101nstu@gmail.com');

// Email Content
$mail->isHTML(true);
$mail->Subject = 'Test Email from XAMPP + Gmail SMTP';
$mail->Body = 'Hello Nirob, <b>This is a test email sent from PHPMailer using my Gmail account!</b>';
$mail->AltBody = 'Hello Nirob, This is a test email sent from PHPMailer using my Gmail account!';

// Send Mail
if (!$mail->send()) {
    echo '❌ Message could not be sent. <br>';
    echo 'Mailer Error: ' . $mail->ErrorInfo;
} else {
    echo '✅ Message has been sent successfully!';
}
?>