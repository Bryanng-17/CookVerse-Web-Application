<?php
include("../login/auth.php");
require("../database/database.php");

$recipe_id = $_GET['recipe_id'];
$result = mysqli_query($con, "SELECT c.*, u.user_name FROM comments c JOIN users u ON c.user_key = u.user_key WHERE c.recipe_id = $recipe_id ORDER BY created_at DESC");

while ($row = mysqli_fetch_assoc($result)) {
    echo "<p><strong>{$row['user_name']}:</strong> {$row['content']} ({$row['created_at']})</p><hr>";
}
?>
