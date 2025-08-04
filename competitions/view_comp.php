<?php
include("../login/auth.php");
require('../database/database.php');
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>View Competition Details</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <?php include("../include/header.php"); ?>
</head>
<body>
    <?php include("../include/navbar.php"); ?>

    <div class="main-container container-fluid">
        <div class="row">
            <div class="col">
                <h2>View Competitions</h2>
            </div>
        </div>

        <div class="row">
            <div class="col">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th><strong>No.</strong></th>
                            <th><strong>Title</strong></th>
                            <th><strong>Description</strong></th>
                            <th><strong>Start Date</strong></th>
                            <th><strong>End Date</strong></th>
                            <th><strong>Date and Time Recorded</strong></th>
                            <th><strong>View Entries</strong></th>
                            <th><strong>Edit</strong></th>
                            <th><strong>Delete</strong></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $count = 1;
                        $sel_query = "SELECT * FROM competitions ORDER BY comp_id DESC;";
                        $result = mysqli_query($con, $sel_query);
                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                        <tr>
                            <td><?php echo $count; ?></td>
                            <td><?php echo $row["title"]; ?></td>
                            <td><?php echo $row["description"]; ?></td>
                            <td><?php echo $row["start_date"]; ?></td>
                            <td><?php echo $row["end_date"]; ?></td>
                            <td><?php echo $row["date_record"]; ?></td>
                            <td>
                                <a href="admin_view_entries.php?comp_id=<?php echo $row["comp_id"]; ?>" class="btn btn-primary btn-sm">View Entries</a>
                            </td>
                            <td>
                                <a href="update_comp.php?comp_id=<?php echo $row["comp_id"]; ?>" class="btn btn-warning btn-sm">Update</a>
                            </td>
                            <td>
                                <a href="delete_comp.php?comp_id=<?php echo $row["comp_id"]; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this competition record?')">Delete</a>
                            </td>
                        </tr>
                        <?php $count++; } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
