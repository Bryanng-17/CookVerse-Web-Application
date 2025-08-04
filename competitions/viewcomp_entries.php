<?php 
include("../login/auth.php");
require('../database/database.php');

if (isset($_GET['comp_id'])) {
    $_SESSION['comp_id'] = $_GET['comp_id'];
}

// Retrieve comp_id from session
if (isset($_SESSION['comp_id'])) {
    $comp_id = $_SESSION['comp_id'];

    // Fetch title from DB
    $title = "Competition";
    $titleQuery = "SELECT title FROM competitions WHERE comp_id = $comp_id";
    $titleResult = mysqli_query($con, $titleQuery);
    if ($titleRow = mysqli_fetch_assoc($titleResult)) {
        $title = $titleRow['title'];
    }

} else {
    die("Error: No competition selected.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Competition Entries</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <?php include("../include/header.php"); ?>
</head>
<body class="bg-light">
<?php include("../include/navbar.php"); ?>
<div class="container mt-4">
    <div class="card p-4 shadow">
        <h2 class="mb-4">Competition Entries for <?php echo $title; ?></h2>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>No.</th>
                        <th>Recipe Name</th>
                        <th>Description</th>
                        <th>Ingredients</th>
                        <th>Image</th>
                        <th>Vote</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $count = 1;
                    $query = "SELECT * FROM competitions_entries WHERE comp_id = $comp_id ORDER BY entry_id ASC";
                    $result = mysqli_query($con, $query);
                    while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                        <tr>
                            <td><?php echo $count; ?></td>
                            <td><?php echo htmlspecialchars($row["recipe_name"]); ?></td>
                            <td ><?php echo htmlspecialchars($row["recipe_description"]); ?></td>
                            <td><?php echo nl2br(htmlspecialchars($row["recipe_ingredients"])); ?></td>
                            <td>
                                <img src="../asset/Image/<?php echo htmlspecialchars($row["recipe_image"]); ?>" width="100" height="100" alt="Recipe Image">
                            </td>
                            <td>
                                <form action="votes.php" method="POST">
                                    <input type="hidden" name="entry_id" value="<?php echo $row['entry_id']; ?>">
                                    <button type="submit" class="btn btn-primary btn-sm">Vote</button>
                                </form>
                            </td>
                        </tr>
                    <?php $count++; } ?>
                                        <?php if ($count === 1) { ?>
                                            <tr>
                                                <td colspan="5" class="text-center">No entries found for this competition.</td>
                                            </tr>
                                        <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
