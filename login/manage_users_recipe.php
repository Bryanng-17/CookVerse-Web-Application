<?php 
    include("../login/auth.php");
    require("../database/database.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage User Recipe</title>
    <?php include("../include/header.php"); ?>
</head>
<body>
    <?php include("../include/navbar.php"); ?>
    <br>
    <div class="main-container container-fluid">
        <div class="row">
            <div class="col">
                <h2>Manage User Recipes</h2>
            </div>
        </div>
        
        <div class="row">
            <div class="col">
                <table id="recipeTable" class="table table-striped table-bordered">  
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>User Name</th>
                            <th>Recipe Name</th>
                            <th>Cuisine Type</th>
                            <th>Difficulty Level</th>
                            <th>Cooking Time</th>
                            <th>Servings Size</th>
                            <th>Status</th>
                            <th>Edit</th>
                            <th>Delete</th>
                        </tr>
                    </thead>
                    <tbody>    
                        <?php
                        // SQL query to fetch user_name and recipe details
                            $query = "SELECT r.recipe_id, 
                                u.user_name, 
                                r.recipe_title AS recipe_name, 
                                r.cuisine_type, 
                                r.difficulty_level, 
                                r.cooking_time, 
                                r.servings_size,
                                r.recipe_status
                                FROM recipe r
                                INNER JOIN users u ON r.user_key = u.user_key
                            ";
                        
                            // Execute the query
                            $result = mysqli_query($con, $query);
                            
                            if ($result) {
                                $no = 1;
                                while ($row = mysqli_fetch_assoc($result)) {
                                    $user_name = $row['user_name'];
                                    $recipe_id = $row['recipe_id'];
                                    $recipe_name= $row['recipe_name'];
                                    $cuisine_type=  $row['cuisine_type'];
                                    $difficulty_lvl = $row['difficulty_level'];
                                    $cooking_time = $row['cooking_time'];
                                    $servings_size = $row['servings_size'];
                                    $recipe_status = $row['recipe_status'];
                            ?>
                        <tr>
                            <td><?php echo $no; ?></td>
                            <td><?php echo $user_name; ?></td>
                            <td><?php echo $recipe_name; ?></td>
                            <td><?php echo $cuisine_type; ?></td>
                            <td><?php echo $difficulty_lvl; ?></td>
                            <td><?php echo $cooking_time; ?></td>
                            <td><?php echo $servings_size; ?></td>
                            <td><?php echo $recipe_status; ?></td>
                            <td><a href="edit_users_recipe.php?recipe_id=<?php echo $recipe_id; ?>" class='btn btn-warning'><i class="fa fa-edit"></i>Edit</a></td>
                            <td><button type="button" class="btn btn-danger" onclick="confirmDeleteUsersRecipe(<?php echo $recipe_id; ?>)"><i class="fa fa-trash"></i> Delete</button></td>
                                
                    <?php $no++; }};?>                
                </div>
                
            </div>
        </div>
        
        <?php include("../include/footer.php"); ?>
    </body>
</html>

