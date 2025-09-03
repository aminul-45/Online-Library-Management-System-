<?php
// Composer autoload
require '../../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Database connection
include 'inc/connection.php';

if (isset($_GET["id"])) {
    $id = $_GET["id"];

    // Fetch student email from database
    $sql = "SELECT * FROM std_registration WHERE id=$id";
    $res = mysqli_query($link, $sql);

    if ($row = mysqli_fetch_array($res)) {
        $email = $row['email'];

        // PHPMailer object
        $mail = new PHPMailer(true);

        try {
            // SMTP configuration
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'nirob101nstu@gmail.com';   // আপনার Gmail
            $mail->Password = 'zlcpxqfbbcobljwn';        // App Password
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            // Sender and recipient
            $mail->setFrom('nirob101nstu@gmail.com', 'Nirob');
            $mail->addAddress($email);

            // Email content
            $mail->isHTML(true);
            $mail->Subject = 'Account Confirmation';
            $mail->Body = 'Your account is approved. Now you can login your account.';
            $mail->AltBody = 'Your account is approved. Now you can login your account.';

            // Send email
            $mail->send();
            echo "✅ Mail sent successfully to $email";

        } catch (Exception $e) {
            echo "❌ Mail could not be sent. Error: {$mail->ErrorInfo}";
        }

    } else {
        echo "❌ No student found with ID $id";
    }
} else {
    echo "❌ No ID specified";
}
?>