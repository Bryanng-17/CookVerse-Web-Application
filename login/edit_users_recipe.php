<?php
include("../login/auth.php");
require("../database/database.php");
$path = "../";

// Ensure the recipe_id is passed in the URL
if (isset($_GET['recipe_id'])) {
    $recipe_id = $_GET['recipe_id'];

    // Fetch recipe details from the database
    $query = "SELECT * FROM recipe WHERE recipe_id = '$recipe_id'";
    $result = mysqli_query($con, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $recipe = mysqli_fetch_assoc($result);

        // Fetch preparation steps for the recipe
        $stepsQuery = "SELECT * FROM preparation_steps WHERE recipe_id = '$recipe_id' ORDER BY step_id";
        $stepsResult = mysqli_query($con, $stepsQuery);
        $steps = [];
        while ($step = mysqli_fetch_assoc($stepsResult)) {
            $steps[] = $step['step_instruction'];
        }
    } else {
        echo "Recipe not found.";
        exit();
    }
} else {
    echo "Invalid recipe ID.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Recipe</title>
    <?php include($path . "include/header.php"); ?>
</head>
<body>

    <?php include($path."include/navbar.php"); ?>

    <div class="main-container container-fluid">
        <div class="row">
            <div class="col">
                <h2>Edit Recipe</h2>
            </div>
        </div>

        <div class="row">
            <div class="col">
                <div class="accordion mb-3" id="accordionEditUsersRecipe">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEditUsersRecipe"
                                aria-expanded="false" aria-controls="collapseEditUsersRecipe">
                                <h3 id="editUsersRecipe"><i class="fa-solid fa-pen"></i>&nbsp Edit Recipe Form</h3>
                            </button>
                        </h2>
                        <div id="collapseEditUsersRecipe" class="accordion-collapse show" data-bs-parent="#accordionEditUsersRecipe">
                            <div class="accordion-body">
                                <form id="EditUsersRecipeForm" enctype="multipart/form-data" onsubmit="submitEditUsersRecipeForm(event)">
                                    <input type="hidden" id="recipe_id" name="recipe_id" value="<?php echo $recipe['recipe_id']; ?>">

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="recipe_Name">Recipe Title:</label>
                                                <input class="form-control" type="text" id="recipe_Name" name="recipe_Name" value="<?php echo $recipe['recipe_title']; ?>" placeholder="Please enter the Recipe Title" required><br>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="recipe_desc">Recipe Description:</label>
                                                <textarea class="form-control" id="recipe_desc" name="recipe_desc" rows="4" placeholder="--Optional--"><?php echo $recipe['recipe_description']; ?></textarea><br>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="cuisineType">Cuisine Type</label>
                                                <select class="form-control" id="cuisineType" name="cuisineType" required>
                                                    <option value="" disabled>--Please Select--</option>
                                                    <option value="Malay" <?php echo $recipe['cuisine_type'] == 'Malay' ? 'selected' : ''; ?>>Malay</option>
                                                    <option value="India" <?php echo $recipe['cuisine_type'] == 'India' ? 'selected' : ''; ?>>India</option>
                                                    <option value="Chinese" <?php echo $recipe['cuisine_type'] == 'Chinese' ? 'selected' : ''; ?>>Chinese</option>
                                                </select><br>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="difficultyLvl">Difficulty Level:</label>
                                                <div class="rating">
                                                    <?php for ($i = 5; $i >= 1; $i--): ?>
                                                        <input type="radio" id="star<?php echo $i; ?>" name="difficultyLvl" value="<?php echo $i; ?>" <?php echo $recipe['difficulty_level'] == $i ? 'checked' : ''; ?> />
                                                        <label for="star<?php echo $i; ?>" title="<?php echo $i; ?> stars">★</label>
                                                    <?php endfor; ?>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="cooking_time">Period for cook:</label>
                                                <input type="text" class="form-control" id="cooking_time" name="cooking_time" value="<?php echo $recipe['cooking_time']; ?>" placeholder="Cooking Time" required/><br>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="servings_size">Servings (people):</label>
                                                <input type="number" class="form-control" id="servings_size" name="servings_size" value="<?php echo $recipe['servings_size']; ?>" placeholder="Please enter" required/><br>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="recipeImages">Food Image:</label><br>
                                                <input type="file" class="form-control" id="recipeImages" name="recipeImages[]" accept="image/*" multiple>
                                            </div>
                                            <div id="imagePreview" class="preview-container">
                                                <?php 
                                                // Display existing images if available
                                                $images = explode(',', $recipe['recipe_image']);
                                                foreach ($images as $image) {
                                                    echo "<img src='$image' class='img-fluid' alt='Food Image' />";
                                                }
                                                ?>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="recipeVideo">Recipe Video: </label><br>
                                                <input type="file" class="form-control" id="recipeVideo" name="recipeVideo[]" accept="video/*" multiple>
                                            </div>
                                            <div id="videoPreview" class="preview-container">
                                                <?php 
                                                // Display existing videos if available
                                                $videos = explode(',', $recipe['recipe_video']);
                                                foreach ($videos as $video) {
                                                    echo "<video controls class='img-fluid'><source src='$video' type='video/mp4'></video>";
                                                }
                                                ?>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="ingredientName">Ingredient Name:</label>
                                                <div id="ingredientContainer">
                                                    <?php
                                                    $ingredients = explode(', ', $recipe['ingredient']);
                                                    foreach ($ingredients as $ingredient) {
                                                        echo "<div class='input-group ingredient-input'><input type='text' class='form-control' name='ingredientName[]' value='$ingredient' placeholder='Ingredient' required><button type='button' class='btn btn-danger remove-ingredient'>-</button></div>";
                                                    }
                                                    ?>
                                                    <button type="button" class="btn btn-success add-ingredient">+</button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="preparationSteps">Preparation Steps:</label>
                                                <div id="preparationContainer">
                                                    <?php
                                                    foreach ($steps as $index => $step) {
                                                        echo "<div class='input-group preparation-input'>
                                                                <input type='text' class='form-control' name='preparationSteps[]' value='$step' placeholder='Step " . ($index + 1) . "' required>
                                                                <button type='button' class='btn btn-danger remove-preparation-step'>-</button>
                                                            </div>";
                                                    }
                                                    ?>
                                                    <button type="button" class="btn btn-success add-preparation-step">+</button>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="recipe_status">Recipe Status</label>
                                                <select id="recipe_status" name="recipe_status" class="form-control" required>
                                                    <option value="ACTIVE" <?php echo ($recipe['recipe_status'] == 'ACTIVE') ? 'selected' : ''; ?>>Active</option>
                                                    <option value="DELETED" <?php echo ($recipe['recipe_status'] == 'DELETED') ? 'selected' : ''; ?>>Deleted</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <br>
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                    <div class="col-md-12">
                                        <div class="alert mt-3" style="display: none" id="errorMsgEditUser">
                                            <span></span>
                                        </div>
                                    </div>
                                </form>
                                <div class="row mt-3">
                                    <div class="col">
                                        <button type="button" class="btn btn-secondary" onclick="window.location.href='../login/manage_users_recipe.php'">
                                            <i class="fa fa-arrow-left"></i> Back to Recipe List
                                        </button>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
<?php include($path."include/footer.php"); ?>
</html>
