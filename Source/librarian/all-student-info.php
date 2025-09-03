<?php
session_start();
if (!isset($_SESSION["username"])) {
    echo "<script>window.location='login.php';</script>";
    exit;
}

$page = 'sinfo';
include 'inc/header.php';
include 'inc/connection.php';
require 'C:/xampp/htdocs/Lms/vendor/autoload.php'; // PHPMailer path
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
?>

<div class="dashboard-content">
    <div class="dashboard-header">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="left">
                        <p><span>Dashboard</span> Control Panel</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="right text-right">
                        <a href="dashboard.php"><i class="fas fa-home"></i> Home</a>
                        <span class="disabled">All Student Info</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="student-wrapper">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="std-info table-responsive">
                        <table id="dtBasicExample" class="table table-dark table-striped text-center">
                            <thead>
                                <tr>
                                    <th>Reg No</th>
                                    <th>Name</th>
                                    <th>Username</th>
                                    <th>Semester</th>
                                    <th>Dept</th>
                                    <th>Session</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Verified</th>
                                    <th>Approved</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $res = mysqli_query($link, "SELECT * FROM std_registration ORDER BY id DESC");
                                if ($res && mysqli_num_rows($res) > 0) {
                                    while ($row = mysqli_fetch_assoc($res)) {
                                        echo "<tr>";
                                        echo "<td>" . htmlspecialchars($row["regno"]) . "</td>";
                                        echo "<td>" . htmlspecialchars($row["name"]) . "</td>";
                                        echo "<td>" . htmlspecialchars($row["username"]) . "</td>";
                                        echo "<td>" . htmlspecialchars($row["sem"]) . "</td>";
                                        echo "<td>" . htmlspecialchars($row["dept"]) . "</td>";
                                        echo "<td>" . htmlspecialchars($row["session"]) . "</td>";
                                        echo "<td>" . htmlspecialchars($row["email"]) . "</td>";
                                        echo "<td>" . htmlspecialchars($row["phone"]) . "</td>";
                                        echo "<td>" . htmlspecialchars($row["verified"]) . "</td>";
                                        echo "<td>" . htmlspecialchars($row["approved"]) . "</td>";

                                        echo "<td>";
                                        if ($row['verified'] == 'yes' && $row['approved'] == 'no') {
                                            echo "<a href='approve.php?id={$row['id']}' class='btn btn-success btn-sm mr-1'>Approve</a>";
                                            echo "<a href='notapprove.php?id={$row['id']}' class='btn btn-danger btn-sm'>Not Approve</a>";
                                        } elseif ($row['approved'] == 'yes') {
                                            echo "<span class='badge badge-success'>Approved</span>";
                                        } elseif ($row['verified'] == 'no') {
                                            echo "<span class='badge badge-secondary'>Pending Verification</span>";
                                        }
                                        echo "</td>";

                                        echo "</tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='11'>No student records found.</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'inc/footer.php'; ?>

<script>
    $(document).ready(function () {
        $('#dtBasicExample').DataTable({
            "order": [[0, "desc"]],
            "pageLength": 10
        });
        $('.dataTables_length').addClass('bs-select');
    });
</script>
