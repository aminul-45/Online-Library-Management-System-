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

// Approve student
mysqli_query($link, "UPDATE std_registration SET approved='yes' WHERE id=$id");

// Fetch student email
$res = mysqli_query($link, "SELECT email, name FROM std_registration WHERE id=$id");
if ($res && mysqli_num_rows($res) > 0) {
    $row = mysqli_fetch_assoc($res);
    $email = $row['email'];
    $name = $row['name'];

    // Send approval email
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
        $mail->Subject = 'Account Approved';
        $mail->Body = "Hi $name,<br><br>Your account has been approved by the admin. You can now login to your account.<br><br>Thanks.";
        $mail->AltBody = "Hi $name,\n\nYour account has been approved by the admin. You can now login.\n\nThanks.";

        $mail->send();
    } catch (Exception $e) {
        error_log("Mail could not be sent to $email. Error: " . $mail->ErrorInfo);
    }
}

echo "<script>window.location='all-student-info.php';</script>";
exit;
?>