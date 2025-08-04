<?php
include("../login/auth.php");
require("../database/database.php");

$data = array();
$data['response'] = "";  // To store success response
$data['error'] = "";     // To store error messages

if (isset($_POST['submitRecipeForm'])) {
    $response = "";
    $message = "";
    $user_key = $_POST['user_key'];

    // Retrieve the form data
    $recipe_Name = $_POST['recipe_Name'];
    $recipe_desc = isset($_POST['recipe_desc']) ? $_POST['recipe_desc'] : '';  // Default value or handle error
    $cuisineType = $_POST['cuisineType'];
    $cooking_time = $_POST['cooking_time'];
    $servings_size = $_POST['servings_size'];
    $difficultyLvl = isset($_POST['difficultyLvl']) ? $_POST['difficultyLvl'] : '';

    // Initialize file upload status
    $uploadStatus = 'ok';  // Assume success initially

    // ----------------------------- Image Upload -----------------------------
    $uploadDir = '../asset/Image/';
    $uploadedFiles = [];

    if (isset($_FILES['recipeImages']) && !empty($_FILES['recipeImages']['name'][0])) {
        $files = $_FILES['recipeImages'];

        for ($i = 0; $i < count($files['name']); $i++) {
            $fileName = basename($files['name'][$i]);
            $targetFilePath = $uploadDir . $fileName;

            if (move_uploaded_file($files['tmp_name'][$i], $targetFilePath)) {
                $uploadedFiles[] = $targetFilePath;
            } else {
                $uploadStatus = 'error';
                $data['error'] .= "Error uploading image: " . $files['name'][$i] . "<br>";
            }
        }
        $recipeImages = implode(', ', $uploadedFiles);
    } else {
        $recipeImages = '';
    }

    // ----------------------------- Video Upload -----------------------------
    $uploadVideosDir = '../asset/Videos/';
    $uploadedVideoFiles = [];

    if (isset($_FILES['recipeVideo']) && !empty($_FILES['recipeVideo']['name'][0])) {
        $files = $_FILES['recipeVideo'];

        for ($i = 0; $i < count($files['name']); $i++) {
            $fileName = basename($files['name'][$i]);
            $targetFilePath = $uploadVideosDir . $fileName;

            if (move_uploaded_file($files['tmp_name'][$i], $targetFilePath)) {
                $uploadedVideoFiles[] = $targetFilePath;
            } else {
                $uploadStatus = 'error';
                $data['error'] .= "Error uploading video: " . $files['name'][$i] . "<br>";
            }
        }
        $recipeVideo = implode(', ', $uploadedVideoFiles);
    } else {
        $recipeVideo = '';
    }

    $ingredients = isset($_POST['ingredientName']) ? implode(", ", $_POST['ingredientName']) : '';
    
    // Handle preparation steps
    if (isset($_POST['preparationSteps']) && !empty($_POST['preparationSteps'])) {
        $preparationSteps = $_POST['preparationSteps']; // An array of preparation steps
    } else {
        $preparationSteps = [];
    }

    // Check if any errors occurred during the file uploads
    if ($uploadStatus === 'ok') {
        // Insert recipe into the recipe table
        $query = "INSERT INTO recipe 
        (
            recipe_title, 
            user_key,
            recipe_description, 
            cuisine_type, 
            difficulty_level, 
            cooking_time, 
            servings_size, 
            ingredient,
            recipe_image, 
            recipe_video,
            created_at,
            created_by
        )
        VALUES 
        (
            '$recipe_Name',
            '$user_key',
            '$recipe_desc', 
            '$cuisineType', 
            '$difficultyLvl', 
            '$cooking_time', 
            '$servings_size', 
            '$ingredients',
            '$recipeImages', 
            '$recipeVideo', 
            NOW(),
            '$user_key'
        )";

        if (mysqli_query($con, $query)) {
            // Get the last inserted recipe ID
            $recipe_id = mysqli_insert_id($con); 

            // Insert preparation steps into the preparation_steps table
            if (!empty($preparationSteps)) {
                foreach ($preparationSteps as $step) {
                    $step = mysqli_real_escape_string($con, $step); // Sanitize input
                    $prepSql = "INSERT INTO preparation_steps (recipe_id, step_instruction) 
                                VALUES ('$recipe_id', '$step')";
                    mysqli_query($con, $prepSql);
                }
            }

            $data['response'] = "ok";  // Recipe and steps inserted successfully
            $data['message'] = "Recipe added successfully.";
        } else {
            $data['response'] = 'error';
            $data['error'] .= "Error inserting recipe into database.";
        }
    }

    // Return the response as JSON
    echo json_encode($data);
}
?>
