<?php
include("../login/auth.php");
require('../database/database.php');
$status = "";

// Check if comp_id assessed
if (isset($_GET['comp_id'])) {
    $comp_id = intval($_GET['comp_id']);

    // Handle form submission
    if (isset($_POST['update']) && $_POST['update'] == 1) {
        $title = $_REQUEST['title'];
        $description = $_REQUEST['description'];
        $start_date = $_REQUEST['start_date'];
        $end_date = $_REQUEST['end_date'];

        $update_query = "UPDATE competitions SET 
            title='$title', 
            description='$description', 
            start_date='$start_date', 
            end_date='$end_date' 
            WHERE comp_id=$comp_id";

        if (mysqli_query($con, $update_query)) {
            $status = "<div class='alert alert-success mt-3'>Competition updated successfully.<br><a href='view_comp.php'class='btn btn-sm btn-success mt-2'>View Updated Competition</a></div>";
        } else {
            $status = "<div class='alert alert-danger mt-3'>Error updating competition. Please try again.</div>";
        }
    }

    // Fetch current competition details
    $sel_query = "SELECT * FROM competitions WHERE comp_id=$comp_id";
    $result = mysqli_query($con, $sel_query);
    $row = mysqli_fetch_assoc($result);
} else {
    die("No competition ID provided.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Update Competition</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <?php include("../include/header.php"); ?>
</head>
<body class="bg-light">
<?php include("../include/navbar.php"); ?>
<div class="container mt-4">
    <div class="card shadow-sm p-4">
        <h2 class="mb-4">Update Competition</h2>

        <form method="post" action="">
            <input type="hidden" name="update" value="1" />

            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" required value="<?php echo htmlspecialchars($row['title']); ?>" />
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <input type="text" name="description" class="form-control" required value="<?php echo htmlspecialchars($row['description']); ?>" />
            </div>

            <div class="mb-3">
                <label class="form-label">Start Date</label>
                <input type="date" name="start_date" class="form-control" required value="<?php echo $row['start_date']; ?>" />
            </div>

            <div class="mb-3">
                <label class="form-label">End Date</label>
                <input type="date" name="end_date" class="form-control" required value="<?php echo $row['end_date']; ?>" />
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
        </form>

        <?php echo $status; ?>
    </div>
</div>
</body>
</html>
