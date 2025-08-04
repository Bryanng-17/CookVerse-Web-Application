<?php
include("../login/auth.php");
require('../database/database.php');

$id = $_GET['id'] ?? null;

if (!$id) {
    die("Entry ID missing.");
}

// Get the comp_id before deleting
$compQuery = "SELECT comp_id FROM competitions_entries WHERE entry_id = $id";
$result = mysqli_query($con, $compQuery);
$comp_id = null;

if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $comp_id = $row['comp_id'];
}

$query = "DELETE FROM competitions_entries WHERE entry_id = $id";
if (mysqli_query($con, $query)) {
    // Redirect with comp_id
    header("Location: admin_view_entries.php?comp_id=" . $comp_id);
    exit;
} else {
    die("Failed to delete entry.");
}

?>