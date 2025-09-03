<?php
include 'inc/connection.php';

if (!isset($_GET['vkey'])) {
    die("Something went wrong.");
}

$vkey = $_GET['vkey'];

// Correct column names: vkey and verified
$resultSet = mysqli_query($link, "SELECT vkey, verified FROM std_registration WHERE vkey='$vkey' AND verified='no' LIMIT 1");

if (!$resultSet) {
    die("Query failed: " . mysqli_error($link));
}

if (mysqli_num_rows($resultSet) == 1) {
    $update = mysqli_query($link, "UPDATE std_registration SET verified='yes' WHERE vkey='$vkey' LIMIT 1");
    if ($update) {
        echo "Email verified successfully!";
    } else {
        echo "Something went wrong. Please try again later.";
    }
} else {
    echo "This account is invalid or already verified.";
}
?>
