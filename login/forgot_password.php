<?php
session_start();
require('../database/database.php');

if (isset($_POST['user_name']) && isset($_POST['user_email'])) {
    $user_name = stripslashes($_POST['user_name']);
    $user_name = mysqli_real_escape_string($con, $user_name);
    $user_email = stripslashes($_POST['user_email']);
    $user_email = mysqli_real_escape_string($con, $user_email);

    // Check if the username and email exist and match in the database
    $query = "SELECT user_key FROM users WHERE user_name='$user_name' AND user_email='$user_email'";
    $result = mysqli_query($con, $query) or die(mysqli_error($con));
    $user = mysqli_fetch_assoc($result);

    if ($user) {
        $user_key = $user['user_key'];
        $token = bin2hex(random_bytes(16)); // Generate a unique token

        // Store the token and user_key in the session
        $_SESSION['reset_token'] = $token;
        $_SESSION['reset_user_key'] = $user_key;

        // Redirect to the reset password form page
        header("Location: reset_password_form.php?token=$token");
        exit();
    } else {
        $_SESSION['error_message'] = "Username and email combination not found.";
        header("Location: forgot_password.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Forgot Password</title>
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
        <h1>Forgot Password</h1>

<?php
if (isset($_SESSION['error_message'])) {
    echo "<div style='color: red;'>" . $_SESSION['error_message'] . "</div><br>";
    unset($_SESSION['error_message']); // Clear message after displaying
}
?>

<form action="" method="post">
    <label for="user_name"> User Name: </label><br>
    <input type="text" name="user_name" placeholder="User Name" required /><br><br>
    <label for="user_email"> Email Address: </label><br>
    <input type="email" name="user_email" placeholder="Email Address" required /><br><br>
    <input name="submit" class="btn btn-primary" type="submit" value="Reset Password" />
</form>
<br>
<p><a href='login.php' class="btn btn-primary"><i class="fa fa-arrow-left"></i> Back to Login</a></p>
        </div>
    </div>
</body>
</html>