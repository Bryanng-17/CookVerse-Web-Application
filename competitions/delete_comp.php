<?php 
require('../database/database.php');

// Validate the input
if (isset($_GET['comp_id']) && is_numeric($_GET['comp_id'])) {
    $id = intval($_GET['comp_id']); // Ensure it's a number

    $query = "DELETE FROM competitions WHERE comp_id = $id";
    $result = mysqli_query($con, $query) or die(mysqli_error($con));

    header("Location: view_comp.php");
    exit();
} else {
    echo "Invalid or missing competition ID.";
}
?>
