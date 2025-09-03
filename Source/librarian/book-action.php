<?php
session_start();
include 'inc/connection.php';

if (!isset($_SESSION['username'])) {
    echo "Unauthorized";
    exit;
}

if (isset($_POST['id']) && isset($_POST['action'])) {
    $id = (int)$_POST['id'];
    $action = $_POST['action'] === 'approve' ? 'approved' : 'rejected';

    $res = mysqli_query($link, "SELECT * FROM request_books WHERE id='$id'");
    $row = mysqli_fetch_assoc($res);

    if ($row) {
        mysqli_query($link, "UPDATE request_books SET status='$action' WHERE id='$id'");

        if ($action === 'approved') {
            mysqli_query($link, "INSERT INTO issued_books (username, name, email, utype, bname, burl, issued_at)
                                  VALUES ('".$row['username']."', '".$row['name']."', '".$row['email']."', '".$row['utype']."', '".$row['bname']."', '".$row['burl']."', NOW())");
        }
        echo "Book request $action successfully.";
    } else {
        echo "Request not found.";
    }
} else {
    echo "Invalid request.";
}
?>
