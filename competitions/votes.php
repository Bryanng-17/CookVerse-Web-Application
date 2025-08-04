<?php
include("../login/auth.php");
require('../database/database.php');

if (!isset($_SESSION['comp_id'])) {
    die("Error: No competition selected.");
}

$comp_id = intval($_SESSION['comp_id']);

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['entry_id'])) {
    $entry_id = intval($_POST['entry_id']);
    $user_key = $_SESSION['user_key']; 

    // Check if the user has already voted in this competition
    $check_vote = mysqli_query($con, "
        SELECT * FROM votes 
        INNER JOIN competitions_entries ON votes.entry_id = competitions_entries.entry_id 
        WHERE votes.user_key = $user_key 
          AND competitions_entries.comp_id = $comp_id
    ");

    if (mysqli_num_rows($check_vote) > 0) {
        echo "<script>alert('You have already voted in this competition!'); window.history.back();</script>";
        exit();
    }

    // Insert vote
    $insert_vote = "INSERT INTO votes (user_key, entry_id) VALUES ($user_key, $entry_id)";
    if (mysqli_query($con, $insert_vote)) {
        echo "<script>alert('Vote submitted successfully!'); window.history.back();</script>";
    } else {
        echo "<script>alert('Error submitting vote!'); window.history.back();</script>";
    }
} else {
    echo "<script>alert('Invalid request!'); window.history.back();</script>";
}
?>
