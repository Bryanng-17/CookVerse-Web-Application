<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CookVerse</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Optional: Add your own styles -->
    <style>
        .navbar-brand img {
            height: 40px;
            margin-right: 10px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-secondary">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="../login/dashboard.php">
            <img src="../include/images/cookverse_logo.png" alt="Logo">
            CookVerse
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="../login/dashboard.php">Home</a>
                </li>

                <?php if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == "User"): ?>
                    <li class="nav-item"><a class="nav-link" href="../recipe_management/index.php">Recipe Management</a></li>
                    <li class="nav-item"><a class="nav-link" href="../recipe_management/recipe_form.php">Insert Recipe</a></li>
                    <li class="nav-item"><a class="nav-link" href="../meal_planning/view_meal_plan.php">Meal Plans</a></li>
                    <li class="nav-item"><a class="nav-link" href="../competitions/userview_comp.php">Competitions</a></li>
                    <li class="nav-item"><a class="nav-link" href="../community_engagement/view_discussions.php">Discussions</a></li>
                <?php endif; ?>

                <?php if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == "Admin"): ?>
                    <li class="nav-item"><a class="nav-link" href="../login/manage_users.php">Manage Users</a></li>
                    <li class="nav-item"><a class="nav-link" href="../login/manage_users_recipe.php">Manage Users' Recipe</a></li>
                    <li class="nav-item"><a class="nav-link" href="../meal_planning/view_meal_plan.php">Meal Plans</a></li>
                    <li class="nav-item"><a class="nav-link" href="../competitions/view_comp.php">Competitions</a></li>
                    <li class="nav-item"><a class="nav-link" href="../competitions/create_competitions.php">Create Competitions</a></li>
                    <li class="nav-item"><a class="nav-link" href="../community_engagement/view_discussions.php">Discussions</a></li>
                <?php endif; ?>

                <li class="nav-item">
                    <a class="nav-link" href="../login/logout.php">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Bootstrap 5 JS + Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
