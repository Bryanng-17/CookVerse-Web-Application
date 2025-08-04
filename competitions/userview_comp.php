<?php 
include("../login/auth.php");
require('../database/database.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Competitions</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <?php include("../include/header.php"); ?>
</head>
<body class="bg-light">
<?php include("../include/navbar.php"); ?>
<div class="container mt-4">
    <div class="card p-4 shadow">
        <h2 class="mb-4">View Competitions</h2>
        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>No.</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Published Time</th>
                        <th>View Entries</th>
                        <th>View Ranking</th>
                        <th>Participate</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $count = 1;
                    // Fetch all competitions in descending order by comp_id
                    $sel_query = "SELECT * FROM competitions ORDER BY comp_id DESC;";
                    $result = mysqli_query($con, $sel_query);
                    // Loop through each competition and display as a row in the table
                    while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                        <tr>
                            <td><?php echo $count; ?></td>
                            <td><?php echo htmlspecialchars($row["title"]); ?></td>
                            <td><?php echo htmlspecialchars($row["description"]); ?></td>
                            <td><?php echo htmlspecialchars($row["start_date"]); ?></td>
                            <td><?php echo htmlspecialchars($row["end_date"]); ?></td>
                            <td><?php echo htmlspecialchars($row["date_record"]); ?></td>

                            <td>
                                <a href="viewcomp_entries.php?comp_id=<?php echo $row['comp_id']; ?>" class="btn btn-primary btn-sm">View</a>
                            </td>
                            <td>
                                <a href="view_rank.php?comp_id=<?php echo $row['comp_id']; ?>" class="btn btn-danger btn-sm">Ranking</a>
                            </td>
                            <td>
                                <a href="join_comp.php?comp_id=<?php echo $row['comp_id']; ?>" class="btn btn-warning btn-sm">Participate</a>
                            </td>
                        </tr>

                    <?php $count++; } ?>
                </tbody>
            </table>
        </div>

        <div class="col">
            <div class="mb-3">
                <a href="../login/dashboard.php" class="btn btn-primary">
                    <i class="fa fa-arrow-left"></i> Back to Dashboard
                </a>
            </div>
        </div>
    </div>
</div>

</body>
</html>
