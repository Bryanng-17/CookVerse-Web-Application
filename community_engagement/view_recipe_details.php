<?php
include("../login/auth.php");
require("../database/database.php");
$path = "../";
$user_key = $_SESSION['user_key'];

if (isset($_GET['recipe_id']) && is_numeric($_GET['recipe_id'])) {
    $recipe_id = mysqli_real_escape_string($con, $_GET['recipe_id']);

    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['comment_content']) && isset($_POST['rating'])) {
        $comment_content = mysqli_real_escape_string($con, $_POST['comment_content']);
        $rating = intval($_POST['rating']);
        
        if ($rating < 1 || $rating > 5) {
            $comment_error = "Rating must be between 1 and 5 stars";
        } else {
            $insert_query = "INSERT INTO comments (user_key, recipe_id, content, rating) VALUES (?, ?, ?, ?)";
            $stmt = $con->prepare($insert_query);
            $stmt->bind_param("sisi", $user_key, $recipe_id, $comment_content, $rating);

            if ($stmt->execute()) {
                $comment_submitted = true;
            } else {
                $comment_error = "Error adding comment: " . $stmt->error;
            }
        }
    }

    $recipe_query = "SELECT r.*, u.user_name, u.user_key AS recipe_owner_key
                     FROM recipe r
                     JOIN users u ON r.user_key = u.user_key
                     WHERE r.recipe_id = '$recipe_id' AND r.recipe_status = 'ACTIVE' AND r.recipe_deleted = 'N'";
    $recipe_result = mysqli_query($con, $recipe_query);

    if ($recipe_result && mysqli_num_rows($recipe_result) > 0) {
        $recipe = mysqli_fetch_assoc($recipe_result);
        $recipe_owner_key = $recipe['recipe_owner_key'];

        $steps = [];
        $steps_result = mysqli_query($con, "SELECT * FROM preparation_steps WHERE recipe_id = '$recipe_id' ORDER BY step_id");
        while ($step = mysqli_fetch_assoc($steps_result)) {
            $steps[] = $step['step_instruction'];
        }

        $rating_stats = [];
        for ($i = 1; $i <= 5; $i++) {
            $rating_stats[$i] = 0; 
        }
        
        $rating_query = "SELECT rating, COUNT(*) as count FROM comments 
                         WHERE recipe_id = '$recipe_id' AND rating > 0
                         GROUP BY rating ORDER BY rating";
        $rating_result = mysqli_query($con, $rating_query);
        
        if ($rating_result) {
            while ($row = mysqli_fetch_assoc($rating_result)) {
                $rating_stats[$row['rating']] = $row['count'];
            }
        }
        
        $total_ratings = array_sum($rating_stats);
        
        $avg_rating = 0;
        if ($total_ratings > 0) {
            $sum = 0;
            foreach ($rating_stats as $rating => $count) {
                $sum += $rating * $count;
            }
            $avg_rating = $sum / $total_ratings;
        }

        function displayComments($con, $recipe_id) {
        $sql = "SELECT c.*, u.user_name
            FROM comments c
            JOIN users u ON c.user_key = u.user_key
            WHERE c.recipe_id = ?
            ORDER BY c.created_at DESC";
    
        $stmt = $con->prepare($sql);
        $stmt->bind_param("i", $recipe_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            echo "<p>No comments yet. Be the first to rate and comment!</p>";
            return;
        }

        while ($row = $result->fetch_assoc()) {
            echo "<div class='comment'>";
            echo "<div class='rating-display'>";
            for ($i = 1; $i <= 5; $i++) {
                if ($i <= $row['rating']) {
                    echo "<span class='star filled'>★</span>";
                } else {
                echo "<span class='star'>☆</span>";
                }
            }
            echo " <strong>" . $row['rating'] . "/5</strong>";
            echo "</div>";
            echo "<p><strong>" . htmlspecialchars($row['user_name']) . ":</strong> " . nl2br(htmlspecialchars($row['content'])) . " <small class='text-muted'>(" . $row['created_at'] . ")</small></p>";
            echo "</div>";
        }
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
        <title>Community Recipe Details</title>
        <link rel="stylesheet" href="../css/v1.css">
        <style>
            .comment {
                margin-bottom: 15px;
                padding: 10px;
                border: 1px solid #eee;
                border-radius: 5px;
            }
            .star {
                font-size: 20px;
                color: lightgray;
            }
            .star.filled {
                color: gold;
            }
            .rating-stats {
                margin: 20px 0;
                padding: 15px;
                background-color: #f9f9f9;
                border-radius: 5px;
            }
            .rating-bar {
                display: flex;
                align-items: center;
                margin-bottom: 5px;
            }
            .rating-label {
                min-width: 60px;
            }
            .rating-progress {
                flex-grow: 1;
                height: 15px;
                margin: 0 10px;
                background-color: #e9ecef;
                border-radius: 4px;
                overflow: hidden;
            }
            .rating-progress-fill {
                height: 100%;
                background-color: gold;
            }
            .rating-count {
                min-width: 40px;
                text-align: right;
            }
            .rating-display {
                margin-bottom: 10px;
            }
            .form-rating {
                margin-bottom: 20px;
            }
        </style>
        <?php include($path . "include/header.php"); ?>
    </head>
    <body>

        <?php include($path."include/navbar.php"); ?>

        <div class="main-container container-fluid">
            <div class="row">
                <div class="col">
                    <h2>Community Recipe Details</h2>
                </div>
            </div>

            <div class="row">
                <div class="col">
                    <div class="accordion mb-3" id="accordionRecipeDetails">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseRecipeDetails" aria-expanded="true" aria-controls="collapseRecipeDetails">
                                    <h3 id="insrtRecipe"><i class="fa-solid fa-file-alt"></i>&nbsp Recipe Details</h3>
                                </button>
                            </h2>
                            <div id="collapseRecipeDetails" class="accordion-collapse show" data-bs-parent="#accordionRecipeDetails">
                                <div class="accordion-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Recipe Title:</label>
                                                <p><?php echo htmlspecialchars($recipe['recipe_title']); ?></p>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Recipe Description:</label>
                                                <p><?php echo nl2br(htmlspecialchars($recipe['recipe_description'])); ?></p>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Cuisine Type:</label>
                                                <p><?php echo htmlspecialchars($recipe['cuisine_type']); ?></p>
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
                                                <p><?php echo htmlspecialchars($recipe['cooking_time']); ?></p>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Servings (people):</label>
                                                <p><?php echo htmlspecialchars($recipe['servings_size']); ?></p>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Created By:</label>
                                                <p><?php echo htmlspecialchars($recipe['user_name']); ?></p>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Food Image:</label><br><br>
                                                <div class="preview-container">
                                                    <?php
                                                    $images = explode(',', $recipe['recipe_image']);
                                                    foreach ($images as $image) {
                                                        if (trim($image) !== '') {
                                                            echo "<div class='preview-box'>";
                                                            echo "<img src='" . htmlspecialchars($image) . "' class='preview-image' alt='Food Image' />";
                                                            echo "</div>";
                                                        }
                                                    }
                                                    ?>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Recipe Video:</label>
                                                <br><br>
                                                <div class="preview-container">
                                                    <?php
                                                    $videos = explode(',', $recipe['recipe_video']);
                                                    foreach ($videos as $video) {
                                                        if (trim($video) !== '') {
                                                            echo "<div class='preview-box'>";
                                                            echo "<video controls class='preview-video'><source src='" . htmlspecialchars($video) . "' type='video/mp4'></video>";
                                                            echo "</div>";
                                                        }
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
                                                    $ingredients = explode(', ', $recipe['ingredient']);
                                                    foreach ($ingredients as $ingredient) {
                                                        if (trim($ingredient) !== '') {
                                                            echo "<li>" . htmlspecialchars($ingredient) . "</li>";
                                                        }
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
                                                    foreach ($steps as $step) {
                                                        echo "<li>" . htmlspecialchars($step) . "</li>";
                                                    }
                                                    ?>
                                                </ol>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="row mt-3">
                                        <div class="col">
                                            <button type="button" class="btn btn-secondary" onclick="window.location.href='../community_engagement/view_community_recipes.php'">
                                                <i class="fa-solid fa-list"></i> Back to Community Recipes
                                            </button>

                                            <button type="button" class="btn btn-secondary" onclick="window.location.href='../login/dashboard.php'">
                                                <i class="fa-solid fa-home"></i> Back to Dashboard
                                            </button>

                                            <?php if ($user_key == $recipe_owner_key): ?>
                                                <button type="button" class="btn btn-primary" onclick="window.location.href='../recipe_management/edit_details.php?recipe_id=<?php echo $recipe_id; ?>'">
                                                    <i class="fa fa-edit"></i> Edit Recipe
                                                </button>
                                            <?php else: ?>
                                                <button type="button" class="btn btn-secondary" disabled>
                                                    <i class="fa fa-edit"></i> Edit Recipe
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h3>Recipe Ratings</h3>
                        </div>
                        <div class="card-body">
                        <div class="text-center mb-3">
                                <h4>Average Rating: <?php echo number_format($avg_rating, 1); ?> / 5</h4>
                                <div class="d-flex justify-content-center">
                                    <?php
                                    for ($i = 1; $i <= 5; $i++) {
                                        if ($i <= round($avg_rating)) {
                                            echo "<span class='star filled'>★</span>";
                                        } else {
                                            echo "<span class='star'>☆</span>";
                                        }
                                    }
                                    ?>
                                </div>
                                <p><?php echo $total_ratings; ?> user ratings</p>
                            </div>
                            
                            <div class="rating-stats">
                                <?php for ($i = 5; $i >= 1; $i--): ?>
                                    <div class="rating-bar">
                                        <div class="rating-label"><?php echo $i; ?> Stars</div>
                                        <div class="rating-progress">
                                            <?php
                                            $percentage = $total_ratings > 0 ? ($rating_stats[$i] / $total_ratings) * 100 : 0;
                                            ?>
                                            <div class="rating-progress-fill" style="width: <?php echo $percentage; ?>%"></div>
                                        </div>
                                        <div class="rating-count"><?php echo $rating_stats[$i]; ?></div>
                                    </div>
                                <?php endfor; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col">
                    <h3>Comments & Ratings</h3>

                    <?php
                    if (isset($comment_submitted)) {
                        echo "<div class='alert alert-success'>Your rating and comment were submitted successfully!</div>";
                    }
                    if (isset($comment_error)) {
                        echo "<div class='alert alert-danger'>".$comment_error."</div>";
                    }

                    displayComments($con, $recipe_id);
                    ?>

                    <div class="card mt-4">
                        <div class="card-header">
                            <h3>Rate & Comment</h3>
                        </div>
                        <div class="card-body">
                            <form method="POST">
                                <div class="mb-3 form-rating">
                                    <label class="form-label">Your Rating:</label>
                                    <div class="rating">
                                        <?php for ($i = 5; $i >= 1; $i--): ?>
                                            <input type="radio" id="rate<?php echo $i; ?>" name="rating" value="<?php echo $i; ?>" required/>
                                            <label for="rate<?php echo $i; ?>">★</label>
                                        <?php endfor; ?>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="comment_content" class="form-label">Your Comment:</label>
                                    <textarea name="comment_content" id="comment_content" placeholder="Write your comment..." rows="4" class="form-control" required></textarea>
                                </div>
                                
                                <button type="submit" class="btn btn-primary">Submit Rating & Comment</button>
                                <input type="hidden" name="recipe_id" value="<?php echo $recipe['recipe_id']; ?>">
                            </form>
                        </div>
                    </div>
                    <br>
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