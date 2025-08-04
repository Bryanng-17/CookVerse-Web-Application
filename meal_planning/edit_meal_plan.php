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
$meal_plan_description = ""; 

if (isset($_GET['meal_plan_id'])) {
    $meal_plan_id = mysqli_real_escape_string($con, $_GET['meal_plan_id']);

    // Fetch existing meal plan data (name only)
    $sql_get_plan_name = "SELECT meal_plan_name
                           FROM meal_plan
                           WHERE meal_plan_id = $meal_plan_id AND user_key = $user_key";
    $result_get_plan_name = mysqli_query($con, $sql_get_plan_name);
    $meal_plan_data = mysqli_fetch_assoc($result_get_plan_name);

    if (!$meal_plan_data) {
        echo "<div class='container mt-5'><div class='alert alert-danger'><p>Meal plan not found or you don't have permission to edit it.</p>";
        echo "<a href='view_meal_plan.php' class='btn btn-primary mt-3'>Back to Meal Plans</a></div></div>";
        exit();
    }

    // Fetch the description from one of the associated meal_plan_recipes (if any)
    $sql_get_description = "SELECT description
                              FROM meal_plan_recipes
                              WHERE meal_plan_id = $meal_plan_id
                              LIMIT 1"; // Assuming the description might be the same for all initially
    $result_get_description = mysqli_query($con, $sql_get_description);
    if ($row_description = mysqli_fetch_assoc($result_get_description)) {
        $meal_plan_description = htmlspecialchars($row_description['description']);
    }

    // Fetch currently selected recipes for this meal plan
    $sql_current_recipes = "SELECT r.recipe_id, r.recipe_title
                              FROM meal_plan_recipes mpr
                              JOIN recipe r ON mpr.recipe_id = r.recipe_id
                              WHERE mpr.meal_plan_id = $meal_plan_id";
    $result_current_recipes = mysqli_query($con, $sql_current_recipes);
    $current_recipes = [];
    while ($row = mysqli_fetch_assoc($result_current_recipes)) {
        $current_recipes[$row['recipe_id']] = $row['recipe_title'];
    }

    // --- Handle Form Submission ---
    if (isset($_POST['edit_meal_plan_action'])) {
        $updated_meal_plan_name = mysqli_real_escape_string($con, $_POST['meal_plan_name']);
        $updated_description = mysqli_real_escape_string($con, $_POST['description']);
        $selected_recipes = isset($_POST['selected_recipes']) ? $_POST['selected_recipes'] : [];
        $number_of_recipes = count($selected_recipes);

        if (empty($updated_meal_plan_name) || empty($updated_description)) {
            $error_message = "Please fill in all required fields.";
        } else {
            // Update meal_plan table (name only)
            $sql_update_plan = "UPDATE meal_plan
                                SET meal_plan_name = '$updated_meal_plan_name'
                                WHERE meal_plan_id = $meal_plan_id AND user_key = $user_key";
            if (!mysqli_query($con, $sql_update_plan)) {
                $error_message = "Error updating meal plan name: " . mysqli_error($con);
            } else {
                // Remove existing recipes from meal_plan_recipes
                $sql_delete_recipes = "DELETE FROM meal_plan_recipes WHERE meal_plan_id = $meal_plan_id";
                if (mysqli_query($con, $sql_delete_recipes)) {
                    // Insert newly selected recipes
                    if (!empty($selected_recipes)) {
                        foreach ($selected_recipes as $recipe_id) {
                            $sql_insert_mpr = "INSERT INTO meal_plan_recipes (meal_plan_id, recipe_id, description, number_of_recipes)
                                                VALUES ($meal_plan_id, $recipe_id, '$updated_description', $number_of_recipes)";
                            if (!mysqli_query($con, $sql_insert_mpr)) {
                                $error_message .= "Error adding recipe to meal plan: " . mysqli_error($con) . "<br>";
                            }
                        }
                    }
                    if (empty($error_message)) {
                        $success_message = "Meal plan '<strong>" . htmlspecialchars($updated_meal_plan_name) . "</strong>' updated successfully!";
                        header("Location: view_meal_plan.php");
                        exit();
                    }
                } else {
                    $error_message = "Error removing existing recipes: " . mysqli_error($con);
                }
            }
        }
    }
} else {
    echo "<div class='container mt-5'><div class='alert alert-danger'><p>Invalid meal plan ID.</p>";
    echo "<a href='view_meal_plan.php' class='btn btn-primary mt-3'>Back to Meal Plans</a></div></div>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Meal Plan - <?php echo htmlspecialchars($meal_plan_data['meal_plan_name']); ?></title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <style>
        .recipe-card {
            transition: all 0.3s ease;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            height: 100%;
        }
        .recipe-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.15);
        }
        .recipe-image {
            height: 180px;
            object-fit: cover;
            width: 100%;
        }
        .recipe-checkbox {
            width: 22px;
            height: 22px;
        }
        .form-check-input:checked {
            background-color: #28a745;
            border-color: #28a745;
        }
        .page-header {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .recipe-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            z-index: 1;
        }
        .selected-recipe {
            border: 2px solid #28a745;
            background-color: rgba(40, 167, 69, 0.05);
        }
        .ingredient-list {
            max-height: 120px;
            overflow-y: auto;
        }
        .current-recipes-section {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
        }
        .recipe-tag {
            display: inline-block;
            background: #e9ecef;
            padding: 5px 10px;
            border-radius: 20px;
            margin: 3px;
            transition: all 0.2s;
        }
        .recipe-tag:hover {
            background: #dee2e6;
        }
        .search-box {
            position: relative;
            margin-bottom: 20px;
        }
        .search-box .fa-search {
            position: absolute;
            top: 12px;
            left: 15px;
            color: #adb5bd;
        }
        .search-box input {
            padding-left: 40px;
            border-radius: 50px;
        }
    </style>
    <?php include($path."include/header.php"); ?>
</head>
<body>

    <?php include($path."include/navbar.php"); ?>

    <div class="container py-4">
        <!-- Page Header -->
        <div class="page-header d-flex justify-content-between align-items-center">
            <div>
                <h1 class="mb-0">Edit Meal Plan</h1>
                <p class="text-muted mb-0">Update details and recipes for "<?php echo htmlspecialchars($meal_plan_data['meal_plan_name']); ?>"</p>
            </div>
            <a href="view_meal_plan.php" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i> Back to Meal Plans
            </a>
        </div>

        <?php if (!empty($error_message)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i> <?php echo $error_message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (!empty($success_message)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i> <?php echo $success_message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <form method="post" action="" id="editMealPlanForm">
            <input type="hidden" name="meal_plan_id" value="<?php echo $meal_plan_id; ?>">

            <div class="row">
                <!-- Left Column - Plan Details -->
                <div class="col-md-4">
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-light">
                            <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Plan Details</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="meal_plan_name" class="form-label">Meal Plan Name</label>
                                <input type="text" class="form-control" id="meal_plan_name" name="meal_plan_name" 
                                       value="<?php echo htmlspecialchars($meal_plan_data['meal_plan_name']); ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" 
                                          rows="4" required><?php echo $meal_plan_description; ?></textarea>
                                <div class="form-text">Describe the purpose or theme of this meal plan</div>
                            </div>
                        </div>
                    </div>

                    <!-- Current Recipes Section -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-light">
                            <h5 class="mb-0"><i class="fas fa-list-check me-2"></i>Currently Selected</h5>
                        </div>
                        <div class="card-body">
                            <div id="selectedRecipesCount" class="mb-3">
                                <span class="badge bg-primary rounded-pill fs-6">
                                    <i class="fas fa-utensils me-1"></i> 
                                    <span id="recipeCount"><?php echo count($current_recipes); ?></span> recipes selected
                                </span>
                            </div>
                            
                            <div id="selectedRecipesList">
                                <?php if (!empty($current_recipes)): ?>
                                    <?php foreach ($current_recipes as $recipe_id => $recipe_title): ?>
                                        <div class="recipe-tag" data-recipe-id="<?php echo $recipe_id; ?>">
                                            <?php echo htmlspecialchars($recipe_title); ?>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <p class="text-muted">No recipes currently selected.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" name="edit_meal_plan_action" class="btn btn-primary btn-lg">
                            <i class="fas fa-save me-2"></i> Save Changes
                        </button>
                    </div>
                </div>

                <!-- Right Column - Recipe Selection -->
                <div class="col-md-8">
                    <div class="card shadow-sm">
                        <div class="card-header bg-light">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0"><i class="fas fa-utensils me-2"></i>Available Recipes</h5>
                                <div class="search-box w-50">
                                    <i class="fas fa-search"></i>
                                    <input type="text" class="form-control" id="recipeSearch" placeholder="Search recipes...">
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <!-- Recipe Filter Buttons -->
                            <div class="mb-3">
                                <div class="btn-group" role="group" aria-label="Recipe filters">
                                    <button type="button" class="btn btn-outline-secondary active" data-filter="all">All Recipes</button>
                                    <button type="button" class="btn btn-outline-secondary" data-filter="selected">Selected Only</button>
                                </div>
                            </div>

                            <!-- Recipes Grid -->
                            <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3" id="recipesGrid">
                                <?php
                                $sql_all_recipes = "SELECT recipe_id, recipe_title, cuisine_type, ingredient, recipe_image
                                                   FROM recipe
                                                   WHERE recipe_status = 'active'";
                                $result_all_recipes = mysqli_query($con, $sql_all_recipes);

                                if (mysqli_num_rows($result_all_recipes) > 0) {
                                    while ($row = mysqli_fetch_assoc($result_all_recipes)) {
                                        $recipe_id = $row['recipe_id'];
                                        $checked = isset($current_recipes[$recipe_id]) ? 'checked' : '';
                                        $selected_class = isset($current_recipes[$recipe_id]) ? 'selected-recipe' : '';
                                ?>
                                        <div class="col recipe-item" data-title="<?php echo strtolower(htmlspecialchars($row['recipe_title'])); ?>" 
                                                                   data-cuisine="<?php echo strtolower(htmlspecialchars($row['cuisine_type'])); ?>">
                                            <div class="card recipe-card h-100 <?php echo $selected_class; ?>" id="recipe-card-<?php echo $recipe_id; ?>">
                                                <?php if ($checked): ?>
                                                    <div class="recipe-badge">
                                                        <span class="badge bg-success">
                                                            <i class="fas fa-check"></i> Selected
                                                        </span>
                                                    </div>
                                                <?php endif; ?>
                                                <img src="<?php echo htmlspecialchars($row['recipe_image']); ?>" class="recipe-image" alt="<?php echo htmlspecialchars($row['recipe_title']); ?>">
                                                <div class="card-body">
                                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                                        <h5 class="card-title"><?php echo htmlspecialchars($row['recipe_title']); ?></h5>
                                                        <div class="form-check">
                                                            <input class="form-check-input recipe-checkbox" type="checkbox" name="selected_recipes[]" 
                                                                value="<?php echo $recipe_id; ?>" id="recipe_<?php echo $recipe_id; ?>" <?php echo $checked; ?>>
                                                        </div>
                                                    </div>
                                                    <span class="badge bg-light text-dark mb-2"><?php echo htmlspecialchars($row['cuisine_type']); ?></span>
                                                    <div class="ingredient-list small">
                                                        <strong>Ingredients:</strong> <?php echo htmlspecialchars($row['ingredient']); ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                <?php
                                    }
                                } else {
                                    echo "<div class='col-12'><div class='alert alert-info'>No recipes available to add.</div></div>";
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

    <script>
        $(document).ready(function() {
            // Recipe search functionality
            $('#recipeSearch').on('keyup', function() {
                var value = $(this).val().toLowerCase();
                $('.recipe-item').filter(function() {
                    var text = $(this).data('title') + ' ' + $(this).data('cuisine');
                    $(this).toggle(text.indexOf(value) > -1);
                });
            });

            // Filter buttons
            $('[data-filter]').click(function() {
                $('[data-filter]').removeClass('active');
                $(this).addClass('active');
                
                var filter = $(this).data('filter');
                if (filter === 'all') {
                    $('.recipe-item').show();
                } else if (filter === 'selected') {
                    $('.recipe-item').hide();
                    $('.recipe-item:has(.form-check-input:checked)').show();
                }
            });

            // Recipe selection handling
            $('.recipe-checkbox').change(function() {
                var recipeId = $(this).val();
                var recipeCard = $('#recipe-card-' + recipeId);
                var recipeTitle = recipeCard.find('.card-title').text();
                
                if ($(this).is(':checked')) {
                    recipeCard.addClass('selected-recipe');
                    if (!recipeCard.find('.recipe-badge').length) {
                        recipeCard.prepend('<div class="recipe-badge"><span class="badge bg-success"><i class="fas fa-check"></i> Selected</span></div>');
                    }
                    if ($('#selectedRecipesList .recipe-tag[data-recipe-id="' + recipeId + '"]').length === 0) {
                        $('#selectedRecipesList').append('<div class="recipe-tag" data-recipe-id="' + recipeId + '">' + recipeTitle + '</div>');
                    }
                } else {
                    recipeCard.removeClass('selected-recipe');
                    recipeCard.find('.recipe-badge').remove();
                    $('#selectedRecipesList .recipe-tag[data-recipe-id="' + recipeId + '"]').remove();
                }
                
                // Update counter
                var count = $('.recipe-checkbox:checked').length;
                $('#recipeCount').text(count);
                if (count === 0) {
                    $('#selectedRecipesList').html('<p class="text-muted">No recipes currently selected.</p>');
                } else if (count === 1) {
                    $('#selectedRecipesList .text-muted').remove();
                }
            });

            // Allow clicking anywhere on the card to toggle the checkbox
            $('.recipe-card').click(function(e) {
                // Don't toggle if they clicked directly on the checkbox
                if (!$(e.target).is('.recipe-checkbox')) {
                    var checkbox = $(this).find('.recipe-checkbox');
                    checkbox.prop('checked', !checkbox.prop('checked')).change();
                }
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