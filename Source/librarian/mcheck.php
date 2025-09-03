<?php
// Composer autoload
require '../../vendor/autoload.php'; // path adjust করো যদি প্রয়োজন হয়

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// PHPMailer object
$mail = new PHPMailer(true);

try {
    // SMTP configuration
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'nirob101nstu@gmail.com';  // আপনার Gmail
    $mail->Password = 'zlcpxqfbbcobljwn';       // App Password
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    // Sender and recipient
    $mail->setFrom('nirob101nstu@gmail.com', 'Nirob');
    $mail->addAddress('nirob102nstu@gmail.com', 'Nirob');

    // Email content
    $mail->isHTML(true);
    $mail->Subject = 'Account Confirmation';
    $mail->Body = 'Your account is approved. Now you can login your account.';
    $mail->AltBody = 'Your account is approved. Now you can login your account.';

    // Send email
    $mail->send();
    echo "✅ Message sent successfully.";

} catch (Exception $e) {
    echo "❌ Message could not be sent. Error: {$mail->ErrorInfo}";
}
?>