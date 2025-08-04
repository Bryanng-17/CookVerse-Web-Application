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
        <title>Recipe Management</title>
        <?php include($path . "include/header.php"); ?>
    </head>
    <body>

        <?php include($path."include/navbar.php"); ?>

        <div class="main-container container-fluid">
            <div class="row">
                <div class="col">
                    <h2>Recipe Management</h2>
                </div>
            </div>

            <div class="row">
                <div class="col">
                    <div class="accordion mb-3" id="accordionRecipeList">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseRecipeList" aria-expanded="false" aria-controls="collapseRecipeList">
                                    <h3 id="RecipeList"><i class="fa-solid fa-file"></i>&nbsp My Recipe List</h3>
                                </button>
                            </h2>
                            <div id="collapseRecipeList" class="accordion-collapse show" data-bs-parent="#accordionRecipeList">
                                <div class="accordion-body">
                                    <div class="col-md-12">
                                        <h3 style="font-weight: bold;">
                                            Recipe Details
                                        </h3><br>
                                    </div>
                                    <div>
                                        <table id="recipeTable" class="table table-striped table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>No.</th>
                                                    <th>Recipe Name</th>
                                                    <th>Cuisine Type</th>
                                                    <th>Difficulty Level</th>
                                                    <th>Cooking Time</th>
                                                    <th>Servings Size</th>
                                                    <th>View</th>
                                                    <th>Edit</th>
                                                    <th>Delete</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php 
                                                    $count = 1;
                                                    $sel_query = "SELECT recipe_id, recipe_title, cuisine_type, difficulty_level, cooking_time, servings_size FROM recipe WHERE user_key = '$user_key' AND recipe_status = 'ACTIVE' AND recipe_deleted= 'N'";
                                                    $result = mysqli_query($con,$sel_query);
                                                    while($row = mysqli_fetch_assoc($result)) { 
                                                        $recipe_id = $row['recipe_id'];
                                                        $recipe_name = $row['recipe_title'];
                                                        $cuisine_type = $row['cuisine_type'];
                                                        $difficulty_level = $row['difficulty_level'];
                                                        $cooking_time = $row['cooking_time'];
                                                        $servings_size = $row['servings_size'];
                                                ?>
                                                <tr>
                                                    <td><?php echo $count; ?></td>
                                                    <td><?php echo $recipe_name; ?></td>
                                                    <td><?php echo $cuisine_type; ?></td>
                                                    <td><?php echo $difficulty_level; ?></td>
                                                    <td><?php echo $cooking_time; ?></td>
                                                    <td><?php echo $servings_size; ?></td>
                                                    <td><a href='../recipe_management/view_details.php?recipe_id=<?php echo $recipe_id; ?>' class='btn btn-success'><i class="fa fa-file"></i> View</a></td>
                                                    <td><a href='../recipe_management/edit_details.php?recipe_id=<?php echo $recipe_id; ?>' class='btn btn-warning'><i class="fa fa-edit"></i> Edit</a></td>
                                                    <td><button type="button" class="btn btn-danger" onclick="confirmDelete(<?php echo $recipe_id; ?>)"><i class="fa fa-trash"></i> Delete</button></td>
                                                </tr>
                                                <?php $count++; }?>
                                                
                                            </tbody>
                                        </table>
                                    </div>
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
