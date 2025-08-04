<?php
include("../login/auth.php");
require('../database/database.php');
$status = "";

// Create new competition
if (isset($_POST['new']) && $_POST['new'] == 1) {
    $title = $_REQUEST['title'];
    $description = $_REQUEST['description'];
    $start_date = $_REQUEST['start_date'];
    $end_date = $_REQUEST['end_date'];
    $date_record = date("Y-m-d H:i:s");

    $ins_query = "INSERT INTO competitions
        (`title`, `description`, `start_date`, `end_date`, `date_record`) 
        VALUES ('$title', '$description', '$start_date', '$end_date', '$date_record')";

    if (mysqli_query($con, $ins_query)) {
        $status = "<div class='alert alert-success mt-3'>
                    New competition inserted successfully.<br>
                    <a href='view_comp.php' class='btn btn-sm btn-success mt-2'>View Competition Details</a>
                   </div>";
    } else {
        $status = "<div class='alert alert-danger mt-3'>Error: " . mysqli_error($con) . "</div>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Insert New Competition</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <?php include("../include/header.php"); ?>
</head>
<body class="bg-light">
<?php include("../include/navbar.php"); ?>
<div class="container mt-4">
    <div class="card shadow-sm p-4">
        <h2 class="mb-4">Insert New Competition</h2>

        <form method="post" action="">
            <input type="hidden" name="new" value="1" />

            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" placeholder="Enter Title" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <input type="text" name="description" class="form-control" placeholder="Enter Description" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Start Date</label>
                <input type="date" name="start_date" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">End Date</label>
                <input type="date" name="end_date" class="form-control" required>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </form>

        <?= $status ?>
    </div>
</div>
</body>
</html>
