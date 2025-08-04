<?php
include("../login/auth.php");
require("../database/database.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_key = $_SESSION['user_key']; 
    $recipe_title = mysqli_real_escape_string($con, $_POST['recipe_title']);
    $recipe_description = mysqli_real_escape_string($con, $_POST['recipe_description']);

    $query = "INSERT INTO recipe (user_key, recipe_title, recipe_description) VALUES ('$user_key', '$recipe_title', '$recipe_description')";

    if (mysqli_query($con, $query)) {
        echo "<p>Recipe added successfully!</p>";
    } else {
        echo "<p>Error adding recipe: " . mysqli_error($con) . "</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Add New Recipe</title>
</head>
<body>
    <div class="form">
        <p>Add a New Recipe</p>
        <form method="POST">
            <div>
                <label for="recipe_title">Recipe Title:</label><br>
                <input type="text" id="recipe_title" name="recipe_title" required>
            </div>
            <br>
            <div>
                <label for="recipe_description">Description:</label><br>
                <textarea id="recipe_description" name="recipe_description" rows="5" cols="50" required></textarea>
            </div>
            <br>
            <div>
                <button type="submit">Add Recipe</button>
            </div>
        </form>
        <p><a href="user_dashboard.php">Back to Dashboard</a></p>
    </div>
</body>
</html>