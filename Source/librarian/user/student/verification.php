<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Thank you for registration</title>
    <link rel="stylesheet" href="inc/css/bootstrap.min.css">
    <style>
        body{background: lightblue; padding: 100px;}
        .thankyou-content{width: 750px; margin: 0 auto; text-align:center;}
        .btn-login{margin-top: 20px;}
    </style>
</head>
<body>
    <div class="thankyou-content">
        <h4>Your Email is verified.</h4>
        <h4>Now your account is under maintenance. After approval, we will send you an email.</h4>
        <p><b>Thank you...</b></p>
        <a href="login.php" class="btn btn-primary btn-login">Login</a>
    </div>

    <script>
        setTimeout(function(){
            window.location.href = "login.php";
        }, 10000); // 10 seconds auto redirect
    </script>
</body>
</html>
