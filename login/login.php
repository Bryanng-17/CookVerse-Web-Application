<?php
session_start();
require('../database/database.php');

if (isset($_POST['user_name'])) {
    $user_name = stripslashes($_POST['user_name']);
    $user_name = mysqli_real_escape_string($con, $user_name);
    $user_password = stripslashes($_POST['user_password']);
    $user_password = mysqli_real_escape_string($con, $user_password);

    // Fetch user data including user type
    $query = "SELECT users.*, user_type.user_type_name 
              FROM users 
              JOIN user_type ON users.user_type = user_type.user_type_key 
              WHERE user_name='$user_name' 
              AND user_password='" . md5($user_password) . "'";

    $result = mysqli_query($con, $query) or die(mysqli_error($con));
    $user = mysqli_fetch_assoc($result);

    if ($user) {
        // Store session variables
        $_SESSION['user_name'] = $user['user_name'];
        $_SESSION['user_type'] = $user['user_type_name']; 
        $_SESSION['user_key'] = $user['user_key'];
        $_SESSION['user_status'] = $user['user_status'];
        $_SESSION['user_deleted'] = $user['user_deleted'];

        // Check user status and deletion flag
        if ($_SESSION['user_status'] == "DELETED" && $_SESSION['user_deleted'] == "Y") {
            $_SESSION['error_message'] = "Your account has been deleted.";
            header("Location: login.php");
            exit();
        }

        if ($_SESSION['user_status'] == "DEACTIVATED" && $_SESSION['user_deleted'] == "N") {
            $_SESSION['error_message'] = "Your account is deactivated. Please contact the admin for assistance.";
            header("Location: login.php");
            exit();
        }

        // Redirect based on user type
        header("Location: dashboard.php");
        exit();
    } else {
        $_SESSION['error_message'] = "Username or password is incorrect.";
        header("Location: login.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>User Login</title>
    <?php include("../include/header.php"); ?>
    <style>
    .centered-container {
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .form {
        background: #f8f9fa;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        width: 100%;
        max-width: 450px;
    }
    </style>
</head>
<body>
    <div class="container-fluid centered-container">
        <div class="form text-center">
        <h1>User Log In</h1>
                    
                    <?php
                    if (isset($_SESSION['error_message'])) {
                        echo "<div style='color: red;'>" . $_SESSION['error_message'] . "</div><br>";
                        unset($_SESSION['error_message']); // Clear message after displaying
                    }
                    ?>
            
                    <form action="" method="post">
                        <label for="user_name"> User Name: </label><br>
                        <input type="text" name="user_name" placeholder="User Name" required /><br><br>
                        <label for="user_password"> User Password: </label><br>
                        <input type="password" name="user_password" placeholder="Password" required /><br><br>
                        <input name="submit" class="btn btn-primary" type="submit" value="Login" />
                    </form>
                    <p>Not registered yet? <a href='registration.php'>Register Here</a></p>
                    <p>Forgot password? <a href='forgot_password.php'>Click Here</a></p>
        </div>
    </div>
</body>
</html>
