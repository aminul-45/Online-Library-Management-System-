<?php
session_start();
include 'inc/connection.php';

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit;
}

// ✅ Approve/Reject logic (include header এর আগে রাখতে হবে)
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];

    if ($action == "approve") {
        mysqli_query($link, "UPDATE std_registration SET approved='yes' WHERE id='$id'");
    } elseif ($action == "reject") {
        mysqli_query($link, "UPDATE std_registration SET approved='rejected' WHERE id='$id'");
    }

    // Redirect করার আগে কোনো output যায়নি
    header("Location: status.php");
    exit;
}

$page = 'status';
include 'inc/header.php';
?>

<!--dashboard area-->
<div class="dashboard-content">
    <div class="dashboard-header">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="left">
                        <p><span>dashboard</span> Control panel</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="right text-right">
                        <a href="dashboard.php"><i class="fas fa-home"></i> home</a>
                        <span class="disabled">User Status</span>
                    </div>
                </div>
            </div>

            <div class="student-wrapper">
                <div class="row">
                    <div class="col-md-12">
                        <div class="std-info">
                            <table id="dtBasicExample" class="table table-striped table-dark text-center">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Reg No</th>
                                        <th>Name</th>
                                        <th>Username</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Approved</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php
                                $res = mysqli_query($link, "SELECT * FROM std_registration ORDER BY id DESC");
                                while ($row = mysqli_fetch_array($res)) {
                                    echo "<tr>";
                                    echo "<td>" . $row["id"] . "</td>";
                                    echo "<td>" . $row["regno"] . "</td>";
                                    echo "<td>" . $row["name"] . "</td>";
                                    echo "<td>" . $row["username"] . "</td>";
                                    echo "<td>" . $row["email"] . "</td>";
                                    echo "<td>" . $row["phone"] . "</td>";

                                    // Approved Status badge
                                    if ($row["approved"] == "yes") {
                                        echo "<td><span class='badge badge-success'>Approved</span></td>";
                                    } elseif ($row["approved"] == "rejected") {
                                        echo "<td><span class='badge badge-danger'>Rejected</span></td>";
                                    } else {
                                        echo "<td><span class='badge badge-warning'>Pending</span></td>";
                                    }

                                    // Dropdown Action
                                    echo "<td>
                                        <div class='dropdown'>
                                            <button class='btn btn-sm btn-primary dropdown-toggle' type='button' id='dropdownMenuButton" . $row["id"] . "' data-toggle='dropdown' aria-haspopup='true' aria-expanded='false'>
                                                Action
                                            </button>
                                            <div class='dropdown-menu' aria-labelledby='dropdownMenuButton" . $row["id"] . "'>
                                                <a class='dropdown-item' href='status.php?action=approve&id=" . $row["id"] . "'>Approve</a>
                                                <a class='dropdown-item' href='status.php?action=reject&id=" . $row["id"] . "'>Reject</a>
                                            </div>
                                        </div>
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

<!-- ✅ Bootstrap JS dependencies -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<script>
    $(document).ready(function () {
        $('#dtBasicExample').DataTable();
        $('.dataTables_length').addClass('bs-select');
    });
</script>
