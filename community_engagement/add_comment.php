<?php
include("../login/auth.php");
require("../database/database.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_key = $_SESSION['user_key'];
    $recipe_id = $_POST['recipe_id'];
    $content = $_POST['content'];

    $query = "INSERT INTO comments (user_key, recipe_id, content) VALUES ('$user_key', '$recipe_id', '$content')";
    if (mysqli_query($con, $query)) {
        echo "Comment added!";
    } else {
        echo "Error: " . mysqli_error($con);
    }
}
?>

<form method="POST">
    <input type="hidden" name="recipe_id" value="<?php echo $_GET['recipe_id']; ?>">
    <textarea name="content" placeholder="Write a comment..." required></textarea>
    <button type="submit">Post Comment</button>
</form>
