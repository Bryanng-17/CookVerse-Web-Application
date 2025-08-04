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
        <title>Community Recipes</title>
        <?php include($path . "include/header.php"); ?>
    </head>
    <body>

        <?php include($path."include/navbar.php"); ?>

        <div class="main-container container-fluid">
            <div class="row">
                <div class="col">
                    <h2>Community Recipes</h2>
                </div>
            </div>

            <div class="row">
                <div class="col">
                    <div class="accordion mb-3" id="accordionCommunityRecipeList">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseCommunityRecipeList" aria-expanded="true" aria-controls="collapseCommunityRecipeList">
                                    <h3 id="CommunityRecipeList"><i class="fa-solid fa-file-alt"></i>&nbsp Community Recipe List</h3>
                                </button>
                            </h2>
                            <div id="collapseCommunityRecipeList" class="accordion-collapse show" data-bs-parent="#accordionCommunityRecipeList">
                                <div class="accordion-body">
                                    <div class="col-md-12">
                                        <h3 style="font-weight: bold;">
                                            Available Recipes
                                        </h3><br>
                                    </div>
                                    <div>
                                        <table id="communityRecipeTable" class="table table-striped table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>No.</th>
                                                    <th>Recipe Name</th>
                                                    <th>Cuisine Type</th>
                                                    <th>Difficulty Level</th>
                                                    <th>Cooking Time</th>
                                                    <th>Servings Size</th>
                                                    <th>Created By</th>
                                                    <th>View</th>
                                                    <th>Edit</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    $count = 1;
                                                    $sel_query = "SELECT r.recipe_id, r.recipe_title, r.cuisine_type, r.difficulty_level, r.cooking_time, r.servings_size, u.user_name, r.user_key AS recipe_owner_key
                                                                  FROM recipe r
                                                                  JOIN users u ON r.user_key = u.user_key
                                                                  WHERE r.recipe_status = 'ACTIVE' AND r.recipe_deleted = 'N'
                                                                  ORDER BY r.recipe_id DESC"; // Display latest recipes first
                                                    $result = mysqli_query($con,$sel_query);
                                                    while($row = mysqli_fetch_assoc($result)) {
                                                        $recipe_id = $row['recipe_id'];
                                                        $recipe_name = $row['recipe_title'];
                                                        $cuisine_type = $row['cuisine_type'];
                                                        $difficulty_level = $row['difficulty_level'];
                                                        $cooking_time = $row['cooking_time'];
                                                        $servings_size = $row['servings_size'];
                                                        $created_by = $row['user_name'];
                                                        $recipe_owner_key = $row['recipe_owner_key'];
                                                ?>
                                                    <tr>
                                                        <td><?php echo $count; ?></td>
                                                        <td><?php echo htmlspecialchars($recipe_name); ?></td>
                                                        <td><?php echo htmlspecialchars($cuisine_type); ?></td>
                                                        <td><?php echo htmlspecialchars($difficulty_level); ?></td>
                                                        <td><?php echo htmlspecialchars($cooking_time); ?></td>
                                                        <td><?php echo htmlspecialchars($servings_size); ?></td>
                                                        <td><?php echo htmlspecialchars($created_by); ?></td>
                                                        <td><a href='view_recipe_details.php?recipe_id=<?php echo $recipe_id; ?>' class='btn btn-success'><i class="fa fa-file"></i> View</a></td>
                                                        <td>
                                                            <?php if ($user_key == $recipe_owner_key): ?>
                                                                <a href='../recipe_management/edit_details.php?recipe_id=<?php echo $recipe_id; ?>' class='btn btn-warning'><i class="fa fa-edit"></i> Edit</a>
                                                            <?php else: ?>
                                                                <button class="btn btn-secondary" disabled><i class="fa fa-edit"></i> Edit</button>
                                                            <?php endif; ?>
                                                        </td>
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