<?php
    include("auth.php");
    require('../database/database.php');
    $path="../";
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Dashboard - Secured Page</title>
        <?php include($path."include/header.php"); ?>
    </head>
    <body>
    <?php include($path."include/navbar.php"); ?>

    <div style="
        display: flex;
        justify-content: center;
        align-items: center;
        height: 90vh;
    ">
        <div style="text-align: center;">
            <h2><strong>Welcome Back, <?php echo $_SESSION["user_name"]; ?>!</strong></h2><br>

            <?php if ($_SESSION["user_type"] == "Admin" && $_SESSION['user_status'] == "ACTIVATED") { ?>
                <h3>Admin Dashboard</h3>
                <div>
                    <p style="font-size: 28px"><a href="manage_users.php"><i class="fa-solid fa-user-pen"></i> Manage Users</a></p>
                    <p style="font-size: 28px"><a href="manage_users_recipe.php"><i class="fa-solid fa-file-pen"></i> Manage Users' Recipe</a></p>
                    <p style="font-size: 28px"><a href="../meal_planning/view_meal_plan.php"><i class="fa-solid fa-eye"></i> View Meal Plans</a></p>
                    <p style="font-size: 28px"><a href="../competitions/create_competitions.php"><i class="fa-solid fa-pen-to-square"></i> Create Competition</a></p>
                    <p style="font-size: 28px"><a href="../competitions/view_comp.php"><i class="fa-regular fa-file-lines"></i> View Competition</a></p>
                    <p style="font-size: 28px"><a href="../community_engagement/view_discussions.php"><i class="fa-solid fa-people-group"></i> View Discussions</a></p>
                </div>
            <?php } else if ($_SESSION["user_type"] == "User" && $_SESSION['user_status'] == "ACTIVATED"){ ?>
                <h3>User Dashboard</h3>
                <div>
                    <p style="font-size: 28px"><a href="profile.php"><i class="fa-solid fa-user"></i> View Profile & Change Password</a></p>
                    <p style="font-size: 28px"><a href="../recipe_management/index.php"><i class="fa-regular fa-file-lines"></i> View My Recipes</a></p>
                    <p style="font-size: 28px"><a href="../recipe_management/recipe_form.php"><i class="fa-solid fa-file-pen"></i> Insert Recipe</a></p>
                    <p style="font-size: 28px"><a href="../competitions/userview_comp.php"><i class="fa-regular fa-rectangle-list"></i> View Competition</a></p>
                    <p style="font-size: 28px"><a href="../meal_planning/view_meal_plan.php"><i class="fa-solid fa-eye"></i> View Meal Plans</a></p>
                    <p style="font-size: 28px"><a href="../meal_planning/create_meal_plan.php"><i class="fa-solid fa-utensils"></i> Create Meal Plans</a></p>
                    <p style="font-size: 28px"><a href="../community_engagement/view_discussions.php"><i class="fa-solid fa-people-group"></i> View Discussions</a></p>
                    <p style="font-size: 28px"><a href="../community_engagement/create_discussion.php"><i class="fa-solid fa-pen-to-square"></i> Create Discussion</a></p>
                    <p style="font-size: 28px"><a href="../community_engagement/view_community_recipes.php"><i class="fa-solid fa-receipt"></i> View Community Recipes</a></p>
                </div>
            <?php } ?>
        </div>
    </div>
</body>
</html>