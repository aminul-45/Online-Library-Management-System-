<?php
if (isset($_POST["submit"])) {
    include 'connection.php'; // DB connection

    $name     = trim($_POST["name"]);
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);
    $email    = trim($_POST["email"]);
    $phone    = trim($_POST["phone"]);
    $sem      = trim($_POST["sem"]);
    $dept     = trim($_POST["dept"]);
    $session  = trim($_POST["session"]);
    $regno    = trim($_POST["regno"]);
    $address  = trim($_POST["address"]);

    if ($name == "" || $username == "" || $password == "" || $email == "" || $phone == "" || $sem == "" || $dept == "" || $session == "" || $regno == "" || $address == "") {
        $error_m = "<b>Error !</b> <span>Field mustn't be empty</span>";
    }

    $photo = "upload/avatar.jpg";
    $utype = "student";

    // Duplicate checks
    $sql_u = mysqli_query($link, "SELECT * FROM std_registration WHERE username='$username'");
    $sql_e = mysqli_query($link, "SELECT * FROM std_registration WHERE email='$email'");
    $sql_p = mysqli_query($link, "SELECT * FROM std_registration WHERE phone='$phone'");
    $sql_r = mysqli_query($link, "SELECT * FROM std_registration WHERE regno='$regno'");

    if (mysqli_num_rows($sql_u) > 0) $error_uname = "Username already exists";
    elseif (mysqli_num_rows($sql_e) > 0) $error_email = "Email already exists";
    elseif (mysqli_num_rows($sql_p) > 0) $error_phone = "Phone already registered";
    elseif (mysqli_num_rows($sql_r) > 0) $error_reg = "This regno already registered";
    elseif (strlen($username) < 6 || strlen($username) > 16) $error_ua = "Username must be 6-16 characters";
    elseif (strlen($password) < 6 || strlen($password) > 16) $error_pw = "Password must be 6-16 characters";
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $e_msg = "Email Address Not Valid";
    else {
        $vkey = md5(time() . $username);

        $insert = mysqli_query($link, "INSERT INTO std_registration
            (name, username, password, email, phone, sem, dept, session, regno, address, utype, photo, status, vkey, verified)
            VALUES ('$name','$username','$password','$email','$phone','$sem','$dept','$session','$regno','$address','$utype','$photo','pending','$vkey','no')");

        if ($insert) {
            // PHPMailer
            require 'C:/xampp/htdocs/Lms/vendor/autoload.php'; // Absolute path

            // Import PHPMailer classes
            $mail = new PHPMailer\PHPMailer\PHPMailer(true);

            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'nirob101nstu@gmail.com';
                $mail->Password = 'zlcpxqfbbcobljwn'; // Gmail App Password
                $mail->SMTPSecure = 'tls';
                $mail->Port = 587;

                $mail->setFrom('nirob101nstu@gmail.com', 'Library System');
                $mail->addAddress($email);

                $mail->isHTML(true);
                $mail->Subject = "Email Verification";
                $mail->Body = "Hi $name,<br><br>Please click below to verify your email:<br>
                    <a href='http://localhost/Lms/Source/librarian/user/student/verify.php?vkey=$vkey'>Verify Email</a><br><br>Thanks!";

                $mail->send();
                header('location: thankyou.php');
                exit;
            } catch (PHPMailer\PHPMailer\Exception $e) {
                echo "Verification email could not be sent. Error: {$mail->ErrorInfo}";
            }
        } else {
            echo mysqli_error($link);
        }
    }
}
?>
