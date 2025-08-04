<?php 
    include("../login/auth.php");
    require("../database/database.php");
    $path = "../";
    $user_key = $_SESSION['user_key'];
    $user_type = $_SESSION['user_type'];
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Insert Recipe</title>
        <?php include($path . "include/header.php"); ?>
    </head>
    <body>

        <?php include($path."include/navbar.php"); ?>

        <div class="main-container container-fluid">
            <div class="row">
                <div class="col">
                    <h2>Insert Recipe</h2>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <div class="accordion mb-3" id="accordionInsrtRecipe">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseInsrtRecipe"
                                    aria-expanded="false" aria-controls="collapseInsrtRecipe">
                                    <h3 id="insrtRecipe"><i class="fa-solid fa-pen"></i>&nbsp Recipe Insert Form</h3>
                                </button> <!-- deafault is collapse status -->
                            </h2>
                            <div id="collapseInsrtRecipe" class="accordion-collapse show" data-bs-parent="#accordionInsrtRecipe">
                                <!-- deafault is collapse status -->
                                <div class="accordion-body">

                                    <form id="recipeForm" enctype="multipart/form-data" onsubmit="submitrecipeForm(event)">

                                        <input type="hidden" id="user_key" name="user_key" value="<?php echo $user_key; ?>">

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group ">
                                                    <label for="recipe_Name">Recipe Title:</label>
                                                    <input class="form-control" type="text" id="recipe_Name" name="recipe_Name" placeholder="Please enter the Recipe Title" required><br>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="recipe_desc">Recipe Description:</label>
                                                    <textarea class="form-control" id="recipe_desc" name="recipe_desc" rows="4" placeholder="--Optional--"></textarea><br>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="cuisineType">Cuisine Type</label>
                                                    <select class="form-control" id="cuisineType" name="cuisineType" required>
                                                        <option value="" selected disabled>--Please Select--</option>
                                                        <option value="Malay">Malay</option>
                                                        <option value="India">India</option>
                                                        <option value="Chinese">Chinese</option>
                                                    </select><br>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="difficultyLvl">Difficulty Level:</label>
                                                    <div class="rating">
                                                        <input type="radio" id="star5" name="difficultyLvl" value="5" required />
                                                        <label for="star5" title="5 stars">★</label>
                                                        
                                                        <input type="radio" id="star4" name="difficultyLvl" value="4" required />
                                                        <label for="star4" title="4 stars">★</label>
                                                        
                                                        <input type="radio" id="star3" name="difficultyLvl" value="3" required />
                                                        <label for="star3" title="3 stars">★</label>
                                                        
                                                        <input type="radio" id="star2" name="difficultyLvl" value="2" required />
                                                        <label for="star2" title="2 stars">★</label>
                                                        
                                                        <input type="radio" id="star1" name="difficultyLvl" value="1" required />
                                                        <label for="star1" title="1 star">★</label>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                <label for="cooking_time">Period for cook:</label>
                                                <input type="text" class="form-control" id="cooking_time" name="cooking_time" placeholder="Cooking Time" required/><br>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                <label for="servings_size">Servings (people):</label>
                                                <input type="number" class="form-control" id="servings_size" name="servings_size" placeholder="Please enter" required/><br>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="recipeImages">Food Image:</label><br>
                                                    <input type="file" class="form-control" id="recipeImages" name="recipeImages[]" accept="image/*" multiple required>
                                                </div>
                                                <div id="imagePreview" class="preview-container"></div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="recipeVideo">Recipe Video: </label><br>
                                                    <input type="file" class="form-control" id="recipeVideo" name="recipeVideo[]" accept="video/*" multiple required>
                                                </div>
                                                <div id="videoPreview" class="preview-container"></div>
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="ingredientName">Ingredient Name:</label>
                                                    <div id="ingredientContainer">
                                                        <div class="input-group ingredient-input">
                                                            <input type="text" class="form-control" name="ingredientName[]" placeholder="Please enter ingredient 1" required>
                                                            <button type="button" class="btn btn-success add-ingredient">+</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="preparationSteps">Preparation Steps:</label>
                                                    <div id="preparationContainer">
                                                        <div class="input-group preparation-input">
                                                            <input type="text" class="form-control" name="preparationSteps[]" placeholder="Please enter preparation step 1" required>
                                                            <button type="button" class="btn btn-success add-preparation-step">+</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            
                                        </div>
                                        <br>
                                        <button type="submit" id='EditRecipeForm' class="btn btn-primary">Submit</button>
                                        <div class="col-md-12">
                                            <div class="alert mt-3" style="display: none" id="errorMsgEditUser">
                                                <span></span>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="mb-3">
                    <a href="../login/dashboard.php" class="btn btn-primary">
                        <i class="fa fa-arrow-left"></i> Back to Dashboard
                    </a>
                </div>
            </div>
        </div>
    </body>
    <?php include($path."include/footer.php"); ?>
</html>
