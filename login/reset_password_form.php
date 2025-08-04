<?php
session_start();
require('../database/database.php');

// Check if the token and user_key are in the session
if (!isset($_SESSION['reset_token']) || !isset($_SESSION['reset_user_key']) || !isset($_GET['token']) || $_GET['token'] !== $_SESSION['reset_token']) {
    $_SESSION['error_message'] = "Invalid or expired reset link.";
    header("Location: login.php"); // Or your login page
    exit();
}

$user_key = $_SESSION['reset_user_key'];

if (isset($_POST['new_password']) && isset($_POST['confirm_password'])) {
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if ($new_password === $confirm_password) {
        $hashed_password = md5($new_password); // Again, strongly recommend bcrypt or Argon2

        $update_query = "UPDATE users SET user_password='$hashed_password' WHERE user_key='$user_key'";
        if (mysqli_query($con, $update_query)) {
            $_SESSION['success_message'] = "Your password has been reset successfully. Please log in with your new password.";
            unset($_SESSION['reset_token']); // Clear the token
            unset($_SESSION['reset_user_key']); // Clear the user key
            header("Location: login.php");
            exit();
        } else {
            $_SESSION['error_message'] = "Failed to update your password. Please try again later.";
        }
    } else {
        $_SESSION['error_message'] = "New password and confirm password do not match.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reset Your Password</title>
    <?php include("../include/header.php"); ?>
</head>
<body>
    <div class="main-container container-fluid">
        <div class="row">
            <div class="col">
                <div class="form">
                    <h1>Reset Your Password</h1>
                    <?php
                    if (isset($_SESSION['error_message'])) {
                        echo "<div style='color: red;'>" . $_SESSION['error_message'] . "</div><br>";
                        unset($_SESSION['error_message']);
                    }
                    
                    if (isset($_SESSION['success_message'])) {
                        echo "<div style='color: green;'>" . $_SESSION['success_message'] . "</div><br>";
                        unset($_SESSION['success_message']);
                    }
                    ?>
                    <form method="post">
                        <label for="new_password">New Password:</label><br>
                        <input type="password" name="new_password" required><br><br>
                        <label for="confirm_password">Confirm New Password:</label><br>
                        <input type="password" name="confirm_password" required><br><br>
                        <input type="submit" value="Reset Password">
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
