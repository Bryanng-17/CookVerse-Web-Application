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
$meal_plan_data = null;
$recipes_data = [];

if (isset($_GET['meal_plan_id'])) {
    $meal_plan_id = mysqli_real_escape_string($con, $_GET['meal_plan_id']);

    // Fetch meal plan details
    $sql_meal_plan = "SELECT mp.meal_plan_id, mp.meal_plan_name, mp.created_at
                        FROM meal_plan mp
                        WHERE mp.meal_plan_id = $meal_plan_id AND mp.user_key = $user_key";
    $result_meal_plan = mysqli_query($con, $sql_meal_plan);

    if ($result_meal_plan && mysqli_num_rows($result_meal_plan) > 0) {
        $row_meal_plan = mysqli_fetch_assoc($result_meal_plan);
        $meal_plan_data = $row_meal_plan;
        
        // Fetch recipes for this meal plan
        $sql_recipes = "SELECT r.recipe_id, r.recipe_title, r.cuisine_type, r.ingredient, r.recipe_image, 
                               r.cooking_time
                        FROM meal_plan_recipes mpr
                        JOIN recipe r ON mpr.recipe_id = r.recipe_id
                        WHERE mpr.meal_plan_id = $meal_plan_id";
        $result_recipes = mysqli_query($con, $sql_recipes);

        if ($result_recipes && mysqli_num_rows($result_recipes) > 0) {
            while ($row_recipe = mysqli_fetch_assoc($result_recipes)) {
                $recipes_data[] = $row_recipe;
            }
        }
        else if ($result_recipes) {
             //No recipes found
        }
         else {
            $error_message = "Error fetching recipes: " . mysqli_error($con);
        }
    } else if ($result_meal_plan) {
        $error_message = "Meal plan not found or you don't have permission to view it.";
    }
    else
    {
        $error_message = "Error fetching Meal Plan: " . mysqli_error($con);
    }
} else {
    $error_message = "Invalid meal plan ID.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $meal_plan_data ? htmlspecialchars($meal_plan_data['meal_plan_name']) : 'Meal Plan Details'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .recipe-card {
            transition: all 0.3s ease;
            height: 100%;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .recipe-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.15);
        }
        .recipe-image {
            height: 200px;
            object-fit: cover;
        }
        .plan-header {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .badge-cuisine {
            background-color: #6c757d;
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: normal;
        }
        .recipe-info {
            display: flex;
            gap: 15px;
            margin: 15px 0;
        }
        .info-item {
            display: flex;
            align-items: center;
            gap: 5px;
            color: #6c757d;
            font-size: 0.9rem;
        }
        .ingredients-list {
            max-height: 120px;
            overflow-y: auto;
            font-size: 0.9rem;
        }
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            background-color: #f8f9fa;
            border-radius: 10px;
            margin-top: 20px;
        }
        .empty-icon {
            font-size: 5rem;
            color: #adb5bd;
            margin-bottom: 20px;
        }
        .recipe-difficulty {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: normal;
            color: white;
        }
        .difficulty-easy {
            background-color: #28a745;
        }
        .difficulty-medium {
            background-color: #fd7e14;
        }
        .difficulty-hard {
            background-color: #dc3545;
        }
        .print-section {
            display: none;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            .print-section {
                display: block;
            }
            .recipe-card {
                box-shadow: none;
                border: 1px solid #dee2e6;
                page-break-inside: avoid;
                margin-bottom: 20px;
            }
            .container {
                width: 100%;
                max-width: 100%;
                padding: 0;
                margin: 0;
            }
        }
    </style>
    <?php include($path."include/header.php"); ?>
</head>
<body>
    <div class="no-print">
        <?php include($path."include/navbar.php"); ?>
    </div>
    
    <div class="container py-4">
        <?php if (!empty($error_message)): ?>
            <div class="alert alert-danger" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i> <?php echo $error_message; ?>
            </div>
            <div class="text-center mt-4">
                <a href="view_meal_plan.php" class="btn btn-primary">
                    <i class="fas fa-arrow-left me-2"></i> Back to Meal Plans
                </a>
            </div>
        <?php else: ?>
            <?php if ($meal_plan_data): ?>
            <div class="print-section mb-4">
                <h1 class="text-center"><?php echo htmlspecialchars($meal_plan_data['meal_plan_name']); ?></h1>
                <p class="text-center text-muted">Created on <?php echo date("F j, Y", strtotime($meal_plan_data['created_at'])); ?></p>
                <hr>
            </div>
            
            <div class="plan-header no-print">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h1><?php echo htmlspecialchars($meal_plan_data['meal_plan_name']); ?></h1>
                        <p class="text-muted mb-2">
                            <i class="far fa-calendar-alt me-2"></i> Created on <?php echo date("F j, Y", strtotime($meal_plan_data['created_at'])); ?>
                        </p>
                        <?php if (!empty($meal_plan_data['description'])): ?>
                            <p class="mb-0"><?php echo htmlspecialchars($meal_plan_data['description']); ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-4 text-end">
                        <div class="btn-group">
                            <a href="edit_meal_plan.php?meal_plan_id=<?php echo $meal_plan_id; ?>" class="btn btn-outline-primary">
                                <i class="fas fa-edit me-1"></i> Edit Plan
                            </a>
                            <button class="btn btn-outline-success" onclick="window.print()">
                                <i class="fas fa-print me-1"></i> Print
                            </button>
                        </div>
                        <div class="mt-2">
                            <a href="view_meal_plan.php" class="btn btn-link">
                                <i class="fas fa-arrow-left me-1"></i> Back to Meal Plans
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="d-flex align-items-center mb-4 no-print">
                <h2 class="mb-0">
                    <i class="fas fa-utensils me-2"></i> Recipes in this Plan
                </h2>
                <span class="ms-3 badge bg-primary rounded-pill">
                    <?php echo count($recipes_data); ?> <?php echo count($recipes_data) == 1 ? 'Recipe' : 'Recipes'; ?>
                </span>
            </div>
            
            <?php if (count($recipes_data) > 0): ?>
                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                    <?php foreach ($recipes_data as $recipe): ?>
                        <div class="col">
                            <div class="recipe-card card h-100">
                                <img src="<?php echo htmlspecialchars($recipe['recipe_image']); ?>" class="recipe-image card-img-top" alt="<?php echo htmlspecialchars($recipe['recipe_title']); ?>">
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo htmlspecialchars($recipe['recipe_title']); ?></h5>
                                    
                                    <span class="badge-cuisine">
                                        <?php echo htmlspecialchars($recipe['cuisine_type']); ?>
                                    </span>
                                    
                                    <div class="recipe-info">
                                        <?php if (!empty($recipe['cooking_time'])): ?>
                                        <div class="info-item">
                                            <i class="far fa-clock"></i>
                                            <?php echo htmlspecialchars($recipe['cooking_time']); ?> min
                                        </div>
                                        <?php endif; ?>
                                        
                                        <?php if (!empty($recipe['recipe_difficulty'])): ?>
                                        <div class="info-item">
                                            <?php 
                                            $difficulty_class = 'difficulty-medium';
                                            if (strtolower($recipe['recipe_difficulty']) == 'easy') {
                                                $difficulty_class = 'difficulty-easy';
                                            } elseif (strtolower($recipe['recipe_difficulty']) == 'hard') {
                                                $difficulty_class = 'difficulty-hard';
                                            }
                                            ?>
                                            <span class="recipe-difficulty <?php echo $difficulty_class; ?>">
                                                <?php echo htmlspecialchars($recipe['recipe_difficulty']); ?>
                                            </span>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="mt-3">
                                        <h6>Ingredients:</h6>
                                        <div class="ingredients-list">
                                            <?php
                                            $ingredients = explode(',', $recipe['ingredient']);
                                            echo '<ul class="ps-3 mb-0">';
                                            foreach ($ingredients as $ingredient) {
                                                echo '<li>' . htmlspecialchars(trim($ingredient)) . '</li>';
                                            }
                                            echo '</ul>';
                                            ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer bg-transparent">
                                    <a href="../recipe_management/view_details.php?recipe_id=<?php echo $recipe['recipe_id']; ?>" class="btn btn-sm btn-outline-primary w-100">
                                        <i class="fas fa-eye me-1"></i> View Full Recipe
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <h3>No Recipes in this Plan</h3>
                    <p class="text-muted mb-4">This meal plan doesn't have any recipes yet.</p>
                    <a href="edit_meal_plan.php?meal_plan_id=<?php echo $meal_plan_id; ?>" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i> Add Recipes
                    </a>
                </div>
            <?php endif; ?>
            
            <div class="d-md-none text-center mt-4 no-print">
                <a href="view_meal_plan.php" class="btn btn-primary">
                    <i class="fas fa-arrow-left me-2"></i> Back to Meal Plans
                </a>
            </div>
           <?php endif; ?> 
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
// End output buffering and send to the browser
ob_end_flush();
if(isset($con)) {
    mysqli_close($con);
}

?>
