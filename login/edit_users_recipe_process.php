<?php
include("../login/auth.php");
require("../database/database.php");

$user_key = $_SESSION['user_key'];

if (isset($_POST['submitEditUsersRecipeForm']) && $_POST['submitEditUsersRecipeForm'] == true) {
    $recipe_id = $_POST['recipe_id'];
    $recipe_title = mysqli_real_escape_string($con, $_POST['recipe_Name']);
    $recipe_desc = mysqli_real_escape_string($con, $_POST['recipe_desc']);
    $cuisine_type = mysqli_real_escape_string($con, $_POST['cuisineType']);
    $difficulty_level = $_POST['difficultyLvl'];
    $cooking_time = mysqli_real_escape_string($con, $_POST['cooking_time']);
    $servings_size = $_POST['servings_size'];

    // Get recipe_status from form
    $recipe_status = $_POST['recipe_status'];

    // Determine recipe_deleted value based on recipe_status
    if ($recipe_status == "ACTIVE") {
        $recipe_deleted = 'N'; // Active means not deleted
    } else {
        $recipe_deleted = 'Y'; // Deleted means the recipe is marked as deleted
    }

    // Update Recipe Data
    $updateQuery = "UPDATE recipe SET 
                        recipe_title = '$recipe_title',
                        recipe_description = '$recipe_desc',
                        cuisine_type = '$cuisine_type',
                        difficulty_level = '$difficulty_level',
                        cooking_time = '$cooking_time',
                        servings_size = '$servings_size',
                        recipe_status = '$recipe_status',
                        recipe_deleted = '$recipe_deleted',
                        updated_at = NOW(),
                        updated_by = '$user_key',
                        deleted_at = NULL,
                        deleted_by = NULL
                    WHERE recipe_id = '$recipe_id'";

    if (mysqli_query($con, $updateQuery)) {
        // Handle Ingredients (Optional, depending on your data model)
        $ingredients = $_POST['ingredientName'];
        $ingredients_str = implode(', ', $ingredients);

        // Update Ingredients (if necessary)
        $updateIngredientsQuery = "UPDATE recipe SET ingredient = '$ingredients_str' WHERE recipe_id = '$recipe_id'";
        mysqli_query($con, $updateIngredientsQuery);

        // Handle Preparation Steps - Insert into preparation_steps table
        $steps = $_POST['preparationSteps'];

        // First, delete existing preparation steps for this recipe
        $deleteStepsQuery = "DELETE FROM preparation_steps WHERE recipe_id = '$recipe_id'";
        mysqli_query($con, $deleteStepsQuery);

        // Insert new preparation steps into the preparation_steps table
        foreach ($steps as $step) {
            $step_instruction = mysqli_real_escape_string($con, $step);
            $insertStepQuery = "INSERT INTO preparation_steps (recipe_id, step_instruction) VALUES ('$recipe_id', '$step_instruction')";
            mysqli_query($con, $insertStepQuery);
        }

        // Handle File Uploads (Images and Videos)
        $uploaded_images = '';
        if (!empty($_FILES['recipeImages']['name'][0])) {
            $uploadDir = "../uploads/images/";
            foreach ($_FILES['recipeImages']['name'] as $index => $fileName) {
                $tmpName = $_FILES['recipeImages']['tmp_name'][$index];
                $newFileName = uniqid() . '-' . basename($fileName);
                $uploadFile = $uploadDir . $newFileName;
                if (move_uploaded_file($tmpName, $uploadFile)) {
                    $uploaded_images .= $uploadFile . ',';
                }
            }
            $uploaded_images = rtrim($uploaded_images, ',');
            $updateImagesQuery = "UPDATE recipe SET recipe_image = '$uploaded_images' WHERE recipe_id = '$recipe_id'";
            mysqli_query($con, $updateImagesQuery);
        }

        // Handle Video Uploads
        $uploaded_videos = '';
        if (!empty($_FILES['recipeVideo']['name'][0])) {
            $uploadDir = "../uploads/videos/";
            foreach ($_FILES['recipeVideo']['name'] as $index => $fileName) {
                $tmpName = $_FILES['recipeVideo']['tmp_name'][$index];
                $newFileName = uniqid() . '-' . basename($fileName);
                $uploadFile = $uploadDir . $newFileName;
                if (move_uploaded_file($tmpName, $uploadFile)) {
                    $uploaded_videos .= $uploadFile . ',';
                }
            }
            $uploaded_videos = rtrim($uploaded_videos, ',');
            $updateVideosQuery = "UPDATE recipe SET recipe_video = '$uploaded_videos' WHERE recipe_id = '$recipe_id'";
            mysqli_query($con, $updateVideosQuery);
        }

        // Return success response
        echo json_encode(['response' => 'ok', 'message' => 'Recipe updated successfully.']);
    } else {
        echo json_encode(['response' => 'error', 'message' => 'Failed to update recipe details.']);
    }
} else {
    echo json_encode(['response' => 'error', 'message' => 'Invalid request.']);
}
?>
