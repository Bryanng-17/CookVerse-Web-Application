<?php
include("../login/auth.php");
require('../database/database.php');

$data = array();
$data['response'] = "";
$data['error'] = "";

// Store competition ID from GET into session
if (isset($_GET['comp_id'])) {
    $_SESSION['comp_id'] = $_GET['comp_id'];
}

// Retrieve competition title if comp_id exists in session
if (isset($_SESSION['comp_id'])) {
    $comp_id = $_SESSION['comp_id'];

    $title = "Competition";
    $titleQuery = "SELECT title FROM competitions WHERE comp_id = $comp_id";
    $titleResult = mysqli_query($con, $titleQuery);
    if ($titleRow = mysqli_fetch_assoc($titleResult)) {
        $title = $titleRow['title'];
    }

} else {
    die("Error: No competition selected.");
}

$comp_id = $_SESSION['comp_id'];
$user_key = $_SESSION['user_key'];

// Fetch all recipes created by the current user
$recipes = [];
$query = "SELECT * FROM recipe WHERE user_key = '$user_key'";
$result = mysqli_query($con, $query);
while ($row = mysqli_fetch_assoc($result)) {
    $recipes[] = $row;
}
// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $recipe_name = mysqli_real_escape_string($con, $_POST['recipe_name']);
    $recipe_description = mysqli_real_escape_string($con, $_POST['recipe_description']);
    $recipe_ingredients = mysqli_real_escape_string($con, $_POST['recipe_ingredients']);
    $date_record = date("Y-m-d H:i:s");

    $uploadStatus = 'ok';
    $recipe_id = 1;
    $uploadDir = '../asset/Image/';
    $uploadedFileName = "";
    $finalImage = "";

    // Handle image upload (if new image is uploaded)
    if (isset($_FILES['recipe_image']) && !empty($_FILES['recipe_image']['name'])) {
        $fileName = basename($_FILES['recipe_image']['name']);
        $targetFilePath = $uploadDir . $fileName;

        $fileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowedTypes = ['jpg', 'jpeg', 'img'];

        // Validate file type
        if (!in_array($fileType, $allowedTypes)) {
            $uploadStatus = 'error';
            $data['error'] .= "Only JPG, JPEG, IMG files are allowed.<br>";
        } else {
            if (move_uploaded_file($_FILES['recipe_image']['tmp_name'], $targetFilePath)) {
                $uploadedFileName = $fileName;
            } else {
                $uploadStatus = 'error';
                $data['error'] .= "Error uploading image file.<br>";
            }
        }
    }

    // Fallback to existing image if no new image was uploaded
    $finalImage = $uploadedFileName ?: (isset($_POST['existing_image']) ? $_POST['existing_image'] : "");
    // Validation: image must exist
    if (empty($finalImage)) {
        $uploadStatus = 'error';
        $data['error'] .= "No image provided.<br>";
    }

    // Proceed to insert if everything is valid
    if ($uploadStatus === 'ok') {
        $insertQuery = "INSERT INTO competitions_entries 
            (recipe_name, recipe_description, recipe_ingredients, recipe_image, date_record, user_key, comp_id, recipe_id) 
            VALUES 
            ('$recipe_name', '$recipe_description', '$recipe_ingredients', '$finalImage', '$date_record', '$user_key', '$comp_id', '$recipe_id')";

        if (mysqli_query($con, $insertQuery)) {
            $data['response'] = "ok";
            $data['message'] = "Recipe submitted successfully!";
        } else {
            $data['response'] = "error";
            $data['error'] .= "Error inserting recipe into database.";
        }
    }

    $_SESSION['comp_status'] = $data;
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

$statusData = isset($_SESSION['comp_status']) ? $_SESSION['comp_status'] : null;
unset($_SESSION['comp_status']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Join Recipe Competition</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <?php include("../include/header.php"); ?>
</head>
<body class="bg-light">
<?php include("../include/navbar.php"); ?>
<div class="container mt-4">
    <div class="card p-4 shadow">
        <h2 class="mb-4">Recipe Submission for <?php echo htmlspecialchars($title); ?></h2>

        <div class="mb-3">
            <label class="form-label">Select from Existing Recipes:</label>
            <select id="recipeSelect" class="form-select">
                <option value="">-- Choose a Recipe --</option>
                <?php foreach ($recipes as $recipe) : ?>
                    <option value='<?php echo htmlspecialchars(json_encode($recipe)); ?>'>
                        <?php echo htmlspecialchars("{$recipe['recipe_title']}"); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <form enctype="multipart/form-data" method="post" action="">
            <div class="mb-3">
                <label class="form-label">Recipe Name:</label>
                <input type="text" id="recipe_title" name="recipe_name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Recipe Description:</label>
                <textarea id="recipe_description" name="recipe_description" class="form-control" required></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Ingredients:</label>
                <textarea id="recipe_ingredients" name="recipe_ingredients" class="form-control" required></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Existing Recipe Image Preview:</label><br>
                <img id="previewImage" src="#" alt="Image Preview" style="max-height: 200px; display: none;" class="mb-2">
                <input type="hidden" id="existing_image" name="existing_image" value="">
            </div>

            <div class="mb-3">
                <label class="form-label">Upload/Replace Recipe Image (JPG, IMG, JPEG) (Only ONE Image is Allowed):</label>
                <input type="file" id="recipe_image" name="recipe_image" class="form-control" accept=".jpg, .jpeg, .img">
            </div>

            <button type="submit" class="btn btn-primary">Submit Recipe</button>
        </form>
        <?php if (!empty($statusData)) : ?>
            <p class="mt-3 alert <?php echo ($statusData['response'] === 'ok') ? 'alert-success' : 'alert-danger'; ?>">
                <?php echo ($statusData['response'] === 'ok') ? $statusData['message'] : $statusData['error']; ?>
            </p>
        <?php endif; ?>
    </div>
</div>

<script>
document.getElementById("recipeSelect").addEventListener("change", function () {
    const selected = this.value ? JSON.parse(this.value) : null;

    document.getElementById("recipe_title").value = selected ? selected.recipe_title : "";
    document.getElementById("recipe_description").value = selected ? selected.recipe_description : "";
    document.getElementById("recipe_ingredients").value = selected ? selected.ingredient : "";

    const previewImage = document.getElementById("previewImage");
    const existingImageField = document.getElementById("existing_image");

    if (selected && selected.recipe_image) {
        const imageList = selected.recipe_image.split(',');
        const imageName = imageList[0].trim().split('/').pop(); // get just the filename
        const firstImage = `../asset/Image/${imageName}`;
        previewImage.src = firstImage;
        previewImage.style.display = "block";

        existingImageField.value = firstImage.split('/').pop();
    } else {
        previewImage.style.display = "none";
        existingImageField.value = "";
    }
});
</script>
</body>
</html>
