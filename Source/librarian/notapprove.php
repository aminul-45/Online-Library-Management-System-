<?php
session_start();
if (!isset($_SESSION["username"])) {
    echo "<script>window.location='login.php';</script>";
    exit;
}

include 'inc/connection.php';
require 'C:/xampp/htdocs/Lms/vendor/autoload.php'; // PHPMailer path
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if (!isset($_GET["id"])) {
    die("Invalid request.");
}

$id = (int) $_GET["id"]; // sanitize input

// Mark as not approved
mysqli_query($link, "UPDATE std_registration SET approved='no' WHERE id=$id");

// Fetch student email
$res = mysqli_query($link, "SELECT email, name FROM std_registration WHERE id=$id");
if ($res && mysqli_num_rows($res) > 0) {
    $row = mysqli_fetch_assoc($res);
    $email = $row['email'];
    $name = $row['name'];

    // Send rejection email
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'nirob101nstu@gmail.com';
        $mail->Password = 'zlcpxqfbbcobljwn'; // App password
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('nirob101nstu@gmail.com', 'Library Admin');
        $mail->addAddress($email);

        $mail->isHTML(true);
        $mail->Subject = 'Account Not Approved';
        $mail->Body = "Hi $name,<br><br>We couldn't approve your account. Please check your details and try again.<br><br>Thanks.";
        $mail->AltBody = "Hi $name,\n\nWe couldn't approve your account. Please check your details.\n\nThanks.";

        $mail->send();
    } catch (Exception $e) {
        error_log("Mail could not be sent to $email. Error: " . $mail->ErrorInfo);
    }
}

echo "<script>window.location='all-student-info.php';</script>";
exit;
?>