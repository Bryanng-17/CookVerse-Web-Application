<?php
include("../login/auth.php");
require("../database/database.php");

$user_key = $_SESSION['user_key'];  // Get the user who is deleting the recipe

if (isset($_GET['recipe_id'])) {
    $recipe_id = $_GET['recipe_id'];

    // Prepare the query for the soft delete
    $query = "UPDATE recipe 
              SET recipe_status = 'DELETED', 
                  recipe_deleted = 'Y',
                  updated_at = NOW(),
                  updated_by = '$user_key',
                  deleted_at = NOW(),
                  deleted_by = '$user_key'
              WHERE recipe_id = '$recipe_id'";

    if (mysqli_query($con, $query)) {
        // Return success response if the update is successful
        echo json_encode([
            'response' => 'ok',
            'message' => 'Recipe has been deleted.'
        ]);
    } else {
        // Return error response if the query fails
        echo json_encode([
            'response' => 'error',
            'message' => 'Error deleting recipe.'
        ]);
    }
} else {
    // If no recipe_id is provided, return an error
    echo json_encode([
        'response' => 'error',
        'message' => 'Recipe ID not provided.'
    ]);
}
?>
