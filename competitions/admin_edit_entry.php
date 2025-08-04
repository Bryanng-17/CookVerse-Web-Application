<?php
include("../login/auth.php");
require('../database/database.php');

$id = $_GET['id'] ?? null;

if (!$id) {
    die("Entry ID missing.");
}

$entry = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM competitions_entries WHERE entry_id = $id"));
if (!$entry) {
    die("Entry not found.");
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($con, $_POST['recipe_name']);
    $desc = mysqli_real_escape_string($con, $_POST['recipe_description']);
    $ing = mysqli_real_escape_string($con, $_POST['recipe_ingredients']);
    
    $query = "UPDATE competitions_entries 
              SET recipe_name = '$name', recipe_description = '$desc', recipe_ingredients = '$ing'
              WHERE entry_id = $id";
    
    if (mysqli_query($con, $query)) {
        header("Location: admin_view_entries.php?comp_id=" . $entry['comp_id']);
        exit;
    } else {
        $error = "<div class='alert alert-danger mt-3'>Update failed. Please try again.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Entry</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <?php include("../include/header.php"); ?>
</head>
<body class="bg-light">
<?php include("../include/navbar.php"); ?>
<div class="container mt-4">
    <div class="card shadow-sm p-4">
        <h2 class="mb-4">Edit Competition Entry</h2>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Recipe Name</label>
                <input type="text" name="recipe_name" class="form-control" value="<?= htmlspecialchars($entry['recipe_name']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="recipe_description" class="form-control" rows="4" required><?= htmlspecialchars($entry['recipe_description']) ?></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Ingredients</label>
                <textarea name="recipe_ingredients" class="form-control" rows="4" required><?= htmlspecialchars($entry['recipe_ingredients']) ?></textarea>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-primary" type="submit">Update</button>
                <a href="admin_view_entries.php?comp_id=<?= $entry['comp_id'] ?>" class="btn btn-secondary">Cancel</a>
            </div>
        </form>

        <?= $error ?>
    </div>
</div>
</body>
</html>
