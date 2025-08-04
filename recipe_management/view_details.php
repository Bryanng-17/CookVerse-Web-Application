<?php
include("../login/auth.php");
require("../database/database.php");
$path = "../";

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
        <title>Recipe Details</title>
        <?php include($path . "include/header.php"); ?>
    </head>
    <body>
        
        <?php include($path."include/navbar.php"); ?>
        
        <div class="main-container container-fluid">
            <div class="row">
                <div class="col">
                    <h2>Recipe Details</h2>
                </div>
            </div>
            
            <div class="row">
                <div class="col">
                    <div class="accordion mb-3" id="accordionRecipeDetails">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseRecipeDetails" aria-expanded="false" aria-controls="collapseRecipeDetails">
                                    <h3 id="insrtRecipe"><i class="fa-solid fa-file"></i>&nbsp Recipe Details</h3>
                                </button>
                            </h2>
                            <div id="collapseRecipeDetails" class="accordion-collapse show" data-bs-parent="#accordionRecipeDetails">
                                <div class="accordion-body">
                                    <!-- Recipe Details (Read-only) -->
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Recipe Title:</label>
                                                <p><?php echo $recipe['recipe_title']; ?></p>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Recipe Description:</label>
                                                <p><?php echo $recipe['recipe_description']; ?></p>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Cuisine Type:</label>
                                                <p><?php echo $recipe['cuisine_type']; ?></p>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="difficultyLvl">Difficulty Level:</label>
                                                <div class="rating">
                                                    <?php for ($i = 5; $i >= 1; $i--): ?>
                                                        <input type="radio" id="star<?php echo $i; ?>" name="difficultyLvl" value="<?php echo $i; ?>" <?php echo $recipe['difficulty_level'] == $i ? 'checked' : ''; ?> disabled/>
                                                        <label for="star<?php echo $i; ?>" title="<?php echo $i; ?> stars">★</label>
                                                    <?php endfor; ?>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Period for Cook:</label>
                                                <p><?php echo $recipe['cooking_time']; ?></p>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Servings (people):</label>
                                                <p><?php echo $recipe['servings_size']; ?></p>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Food Image:</label><br><br>
                                                <div>
                                                    <?php 
                                                    // Display images if available
                                                    $images = explode(',', $recipe['recipe_image']);
                                                    foreach ($images as $image) {
                                                        echo "<img src='$image' class='img-fluid' alt='Food Image' />";
                                                    }
                                                    ?>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Recipe Video:</label>
                                                <br><br>
                                                <div>
                                                    <?php 
                                                    // Display video if available
                                                    $videos = explode(',', $recipe['recipe_video']);
                                                    foreach ($videos as $video) {
                                                        echo "<video controls class='img-fluid'><source src='$video' type='video/mp4'></video>";
                                                    }
                                                    ?>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <br>
                                            <div class="form-group">
                                                
                                                <label>Ingredients:</label>
                                                <ul>
                                                    <?php
                                                    // Assuming ingredients are stored as comma-separated values in the database
                                                    $ingredients = explode(', ', $recipe['ingredient']); // Split the string into an array using ', ' as the delimiter
                                                    foreach ($ingredients as $ingredient) {
                                                        echo "<li>$ingredient</li>"; // Display each ingredient in a list item
                                                    }
                                                    ?>
                                                </ul>
                                            </div>
                                        </div>


                                        <div class="col-md-6">
                                            <br>
                                            <div class="form-group">
                                                <label>Preparation Steps:</label>
                                                <ol>
                                                    <?php
                                                    // Loop through each step and display it as a numbered list item
                                                    foreach ($steps as $step) {
                                                        echo "<li>$step</li>"; // Display each step in a numbered list
                                                    }
                                                    ?>
                                                </ol>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="row mt-3">
                                        <div class="col">
                                            <!-- Back to Index Button -->
                                            <button type="button" class="btn btn-secondary" onclick="window.location.href='../recipe_management/index.php'">
                                                <i class="fa fa-arrow-left"></i> Back to Recipe List
                                            </button>
                                            
                                            <!-- Edit Recipe Button -->
                                            <button type="button" class="btn btn-primary" onclick="window.location.href='../recipe_management/edit_details.php?recipe_id=<?php echo $recipe_id; ?>'">
                                                <i class="fa fa-edit"></i> Edit Recipe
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
