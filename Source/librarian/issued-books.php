<?php
session_start();
if (!isset($_SESSION["username"])) {
    echo "<script>window.location='login.php';</script>";
    exit;
}
$page = 'ibook';
include 'inc/header.php';
include 'inc/connection.php';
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
                        <span class="disabled">Issued Books</span>
                    </div>
                </div>
            </div>
            <div class="issued-content">
                <div class="row">
                    <div class="col-md-12">
                        <div class="rbook-info status">
                            <table id="dtBasicExample" class="table table-striped table-dark text-center">
                                <thead>
                                    <tr>
                                        <th>Books Name</th>
                                        <th>Issue Date</th>
                                        <th>Return Date</th>
                                        <th>User Type</th>
                                        <th>Name</th>
                                        <th>Username</th>
                                        <th>Email</th>
                                        <th>Return Book</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $res = mysqli_query($link, "SELECT * FROM issue_book ORDER BY id DESC");
                                    while ($row = mysqli_fetch_assoc($res)) {
                                        echo "<tr>";
                                        echo "<td>" . htmlspecialchars($row["booksname"]) . "</td>";
                                        echo "<td>" . htmlspecialchars($row["booksissuedate"]) . "</td>";
                                        echo "<td>" . htmlspecialchars($row["booksreturndate"]) . "</td>";
                                        echo "<td>" . htmlspecialchars($row["utype"]) . "</td>";
                                        echo "<td>" . htmlspecialchars($row["name"]) . "</td>";
                                        echo "<td>" . htmlspecialchars($row["username"]) . "</td>";
                                        echo "<td>" . htmlspecialchars($row["email"]) . "</td>";
                                        echo "<td>
                                            <ul>
                                                <li><a style='color:#fff;' href='return.php?id=" . $row["id"] . "'><i class='fas fa-undo-alt'></i></a></li>
                                                <li><a href='delete.php?id=" . $row["id"] . "'><i class='fas fa-trash'></i></a></li>
                                            </ul>
                                        </td>";
                                        echo "</tr>";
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
</div>
<?php include 'inc/footer.php'; ?>

<script>
    $(document).ready(function () {
        $('#dtBasicExample').DataTable();
        $('.dataTables_length').addClass('bs-select');
    });
</script>