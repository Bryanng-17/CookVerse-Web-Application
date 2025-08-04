<?php
$path = "../";
include '../database/database.php';
include("../login/auth.php");

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Start output buffering to prevent any early output
ob_start();

$user_key = $_SESSION['user_key'];
$error_message = "";
$success_message = "";

// --- Handle Meal Plan Submission ---
if (isset($_POST['create_meal_plan_action'])) {
    $meal_plan_name = mysqli_real_escape_string($con, $_POST['meal_plan_name']);
    $meal_plan_description = mysqli_real_escape_string($con, $_POST['meal_plan_description']);
    $selected_recipes = isset($_POST['selected_recipes']) ? $_POST['selected_recipes'] : [];
    $created_at = date("Y-m-d H:i:s");
    $number_of_recipes = count($selected_recipes);

    if (empty($meal_plan_name) || empty($meal_plan_description)) {
        $error_message = "Please fill in all required fields.";
    } else {
        // Insert into meal_plan table
        $sql_insert_meal_plan = "INSERT INTO meal_plan (user_key, meal_plan_name, created_at)
                                 VALUES ($user_key, '$meal_plan_name', '$created_at')";

        if (mysqli_query($con, $sql_insert_meal_plan)) {
            $meal_plan_id = mysqli_insert_id($con);

            // Insert into meal_plan_recipes table
            if (!empty($selected_recipes)) {
                foreach ($selected_recipes as $recipe_id) {
                    $sql_insert_mpr = "INSERT INTO meal_plan_recipes (meal_plan_id, recipe_id, description, number_of_recipes)
                                        VALUES ($meal_plan_id, $recipe_id, '$meal_plan_description', $number_of_recipes)";
                    if (!mysqli_query($con, $sql_insert_mpr)) {
                        $error_message .= "Error inserting recipe into meal_plan_recipes: " . mysqli_error($con) . "<br>";
                    }
                }
            }

            if (empty($error_message)) {
                $success_message = "Meal plan '<strong>" . htmlspecialchars($meal_plan_name) . "</strong>' created successfully with $number_of_recipes recipes!";
                header("Location: view_meal_plan.php"); 
                exit();
            }
        } else {
            $error_message = "Error creating meal plan: " . mysqli_error($con);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create New Meal Plan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .recipe-card {
            transition: all 0.3s ease;
            height: 100%;
        }
        .recipe-card:hover {
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transform: translateY(-3px);
        }
        .recipe-image {
            height: 180px;
            object-fit: cover;
            border-radius: 8px 8px 0 0;
        }
        .recipe-card.selected {
            border: 2px solid #198754;
            background-color: rgba(25, 135, 84, 0.05);
        }
        .recipe-count {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1000;
        }
        .ingredients-text {
            max-height: 100px;
            overflow-y: auto;
        }
        .form-section {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }
    </style>
    <?php include($path."include/header.php"); ?>
</head>
<body>
    <?php include($path."include/navbar.php"); ?>
    
    <div class="container py-4">
        <div class="row mb-4">
            <div class="col-md-8">
                <h1 class="mb-3">Create New Meal Plan</h1>
                <p class="text-muted">Select recipes and create a personalized meal plan for your week</p>
            </div>
        </div>

        <?php if (!empty($error_message)): ?>
            <div class="alert alert-danger" role="alert">
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($success_message)): ?>
            <div class="alert alert-success" role="alert">
                <?php echo $success_message; ?>
            </div>
        <?php endif; ?>

        <form method="post" action="" id="meal-plan-form">
            <div class="form-section mb-4">
                <h3 class="mb-3">Plan Details</h3>
                <div class="mb-3">
                    <label for="meal_plan_name" class="form-label">Meal Plan Name</label>
                    <input type="text" class="form-control" id="meal_plan_name" name="meal_plan_name" placeholder="e.g., Weekly Dinner Plan" required>
                </div>
                
                <div class="mb-3">
                    <label for="meal_plan_description" class="form-label">Description</label>
                    <textarea class="form-control" id="meal_plan_description" name="meal_plan_description" rows="3" placeholder="Describe your meal plan..." required></textarea>
                </div>
            </div>

            <div class="form-section">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3>Select Recipes</h3>
                    <div class="input-group w-50">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" class="form-control" id="recipe-search" placeholder="Search recipes..." aria-label="Search recipes">
                    </div>
                </div>

                <div class="recipe-count badge bg-primary p-2 d-none" id="selected-count">
                    Selected: <span id="count">0</span>
                </div>

                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4" id="recipe-container">
                <?php
                $sql_recipes = "SELECT recipe_id, recipe_title, cuisine_type, ingredient, recipe_image
                                 FROM recipe
                                 WHERE recipe_status = 'active'";
                $result_recipes = mysqli_query($con, $sql_recipes);

                if (mysqli_num_rows($result_recipes) > 0) {
                    while ($row = mysqli_fetch_assoc($result_recipes)) {
                        $recipe_id = $row['recipe_id'];
                        $recipe_title = htmlspecialchars($row['recipe_title']);
                        $cuisine_type = htmlspecialchars($row['cuisine_type']);
                        $ingredients = htmlspecialchars($row['ingredient']);
                        $image = htmlspecialchars($row['recipe_image']);
                        
                        echo "
                        <div class='col recipe-item'>
                            <div class='card recipe-card h-100'>
                                <img src='$image' class='recipe-image' alt='$recipe_title'>
                                <div class='card-body'>
                                    <h5 class='card-title'>$recipe_title</h5>
                                    <span class='badge bg-secondary mb-2'>$cuisine_type</span>
                                    <div class='ingredients-text small text-muted mb-3'>
                                        <strong>Ingredients:</strong> $ingredients
                                    </div>
                                    <div class='form-check'>
                                        <input class='form-check-input recipe-checkbox' type='checkbox' name='selected_recipes[]' value='$recipe_id' id='recipe-$recipe_id'>
                                        <label class='form-check-label' for='recipe-$recipe_id'>
                                            Add to meal plan
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>";
                    }
                } else {
                    echo "<div class='col-12'><div class='alert alert-info'>No recipes available. Please create some recipes first.</div></div>";
                }
                ?>
                </div>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href='view_meal_plan.php' class='btn btn-outline-secondary'>Back to Meal Plans</a>
                <button type="submit" name="create_meal_plan_action" class="btn btn-primary" id="submit-btn" disabled>Create Meal Plan</button>
            </div>
        </form>
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const recipeCards = document.querySelectorAll('.recipe-card');
            const checkboxes = document.querySelectorAll('.recipe-checkbox');
            const countBadge = document.getElementById('selected-count');
            const countDisplay = document.getElementById('count');
            const submitBtn = document.getElementById('submit-btn');
            const searchInput = document.getElementById('recipe-search');
            const recipeItems = document.querySelectorAll('.recipe-item');
            
            // Update selected count and submit button state
            function updateSelectedCount() {
                const selectedCount = document.querySelectorAll('.recipe-checkbox:checked').length;
                countDisplay.textContent = selectedCount;
                
                if (selectedCount > 0) {
                    countBadge.classList.remove('d-none');
                    submitBtn.disabled = false;
                } else {
                    countBadge.classList.add('d-none');
                    submitBtn.disabled = true;
                }
            }
            
            // Toggle card selection
            checkboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    const card = this.closest('.recipe-card');
                    if (this.checked) {
                        card.classList.add('selected');
                    } else {
                        card.classList.remove('selected');
                    }
                    updateSelectedCount();
                });
            });
            
            // Recipe search functionality
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                
                recipeItems.forEach(item => {
                    const title = item.querySelector('.card-title').textContent.toLowerCase();
                    const cuisine = item.querySelector('.badge').textContent.toLowerCase();
                    const ingredients = item.querySelector('.ingredients-text').textContent.toLowerCase();
                    
                    if (title.includes(searchTerm) || cuisine.includes(searchTerm) || ingredients.includes(searchTerm)) {
                        item.style.display = '';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
            
            const mealPlanForm = document.getElementById('meal-plan-form');
            mealPlanForm.addEventListener('submit', function(e) {
                const nameInput = document.getElementById('meal_plan_name');
                const descInput = document.getElementById('meal_plan_description');
                const selectedRecipes = document.querySelectorAll('.recipe-checkbox:checked').length;
                
                if (nameInput.value.trim() === '' || descInput.value.trim() === '') {
                    e.preventDefault();
                    alert('Please fill in all required fields');
                    return false;
                }
                
                if (selectedRecipes === 0) {
                    e.preventDefault();
                    alert('Please select at least one recipe');
                    return false;
                }
                
                return true;
            });
        });
    </script>
</body>
</html>
<?php
// End output buffering and send to the browser
ob_end_flush();
mysqli_close($con);
?>