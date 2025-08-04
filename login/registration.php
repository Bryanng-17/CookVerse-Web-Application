<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>User Registration</title>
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
    <?php
    //Require this file(if cannot find this file will prompt error)
    require('../database/database.php');

    // Fetch user types before displaying the form
    $user_type_query = "SELECT * FROM user_type";
    $user_type_result = mysqli_query($con, $user_type_query);

    //Condition checking - PHP
    if (isset($_REQUEST['username'])) {
        $username = stripslashes($_REQUEST['username']);
        $username = mysqli_real_escape_string($con, $username);
        $email = stripslashes($_REQUEST['email']);
        $email = mysqli_real_escape_string($con, $email);
        $password = stripslashes($_REQUEST['password']);
        $password = mysqli_real_escape_string($con, $password);
        $user_type = 2; // Convert to integer

        //SQL - Prepared statement
        $query = "INSERT into `users` (user_name, user_email, user_password, user_type) VALUES ('$username', '$email', '" . md5($password) . "', '$user_type')";
        $result = mysqli_query($con, $query);
        if ($result) {
            echo "<div class='form'> <h3>You are registered successfully.</h3> <br/>Click here to <a href='login.php'>Login</a></div>";
        } else {
            echo "<div class='form'> <h3>Registration failed. Please try again.</h3> <br/>Error: " . mysqli_error($con) . "</div>";
        }
    } else {
        ?>
        <div class="container-fluid centered-container">
            <div class="form text-center">
            <h1>User Registration</h1>
                        <form name="registration" action="" method="post">
                            <label for="username">User Name: </label><br>
                            <input type="text" name="username" placeholder="Username" required /><br><br>
                            <label for="email">Email: </label><br>
                            <input type="email" name="email" placeholder="Email" required /><br><br>
                            <label for="password">Password:</label><br>
                            <input type="password" name="password" placeholder="Password" required /><br><br>
                            <input type="submit" class="btn btn-primary" name="submit" value="Register" />
                        </form>
                        <br>
                        <p><a href='login.php' class="btn btn-primary"><i class="fa fa-arrow-left"></i> Back to Login</a></p>
            </div>
        </div>
    <?php } ?>
</body>
</html>