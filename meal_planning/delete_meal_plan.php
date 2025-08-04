<?php
$path = "../";
include '../database/database.php';
include("../login/auth.php");
include($path."include/navbar.php");

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Start output buffering to prevent any early output
ob_start();

$user_key = $_SESSION['user_key'];
$error_message = "";
$success_message = "";

if (isset($_GET['meal_plan_id'])) {
    $meal_plan_id = mysqli_real_escape_string($con, $_GET['meal_plan_id']);

    $sql_check_ownership = "SELECT meal_plan_id
                              FROM meal_plan
                              WHERE meal_plan_id = $meal_plan_id AND user_key = $user_key";
    $result_check_ownership = mysqli_query($con, $sql_check_ownership);

    if (mysqli_num_rows($result_check_ownership) > 0) {
        // First, delete records from meal_plan_recipes
        $sql_delete_mpr = "DELETE FROM meal_plan_recipes WHERE meal_plan_id = $meal_plan_id";
        if (mysqli_query($con, $sql_delete_mpr)) {
            // Then, delete the meal plan itself
            $sql_delete_plan = "DELETE FROM meal_plan WHERE meal_plan_id = $meal_plan_id AND user_key = $user_key";
            if (mysqli_query($con, $sql_delete_plan)) {
                $success_message = "Meal plan deleted successfully.";
            } else {
                $error_message = "Error deleting meal plan: " . mysqli_error($con);
            }
        } else {
            $error_message = "Error deleting recipes from the meal plan: " . mysqli_error($con);
        }
    } else {
        $error_message = "You do not have permission to delete this meal plan.";
    }
} else {
    $error_message = "Invalid meal plan ID.";
}

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Delete Meal Plan</title>
    <style>
        .error {
            color: red;
            margin-top: 10px;
        }
        .success {
            color: green;
            margin-top: 10px;
        }
    </style>
    <?php include($path."include/header.php"); ?>
</head>
<body>
    <div style="margin: 30px;">
        <h2>Delete Meal Plan</h2>
        <?php if (!empty($error_message)): ?>
            <p class="error"><?php echo $error_message; ?></p>
        <?php endif; ?>
        <?php if (!empty($success_message)): ?>
            <p class="success"><?php echo $success_message; ?></p>
            <p><a href="view_meal_plan.php">Back to Meal Plans</a></p>
        <?php else: ?>
            <p>Are you sure you want to delete this meal plan?</p>
            <p><a href="view_meal_plan.php">No, go back</a></p>
            <?php
            if (isset($_GET['meal_plan_id']) && empty($error_message)):
            ?>
                <p><a href="delete_meal_plan.php?meal_plan_id=<?php echo htmlspecialchars($_GET['meal_plan_id']); ?>&confirm=1" style="color: red;">Yes, delete it</a></p>
            <?php
            endif;
            ?>
        <?php endif; ?>
    </div>
</body>
</html>
<?php
// End output buffering and send to the browser
ob_end_flush();
mysqli_close($con);
?>