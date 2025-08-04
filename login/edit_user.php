<?php
    include("auth.php");
    require('../database/database.php');
    $path="../";

    // Check if ID is passed
    if (isset($_GET['user_key'])) {
        $user_id = intval($_GET['user_key']);

        // Fetch user data
        $query = "SELECT * FROM users WHERE user_key = ?";
        $stmt = mysqli_prepare($con, $query);
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);

        if (!$user) {
            echo "<script>alert('User not found!'); window.location.href='manage_users.php';</script>";
            exit();
        }
    } else {
        echo "<script>alert('Invalid request!'); window.location.href='manage_users.php';</script>";
        exit();
    }

    // Update user details
    if (isset($_POST['update_user'])) {
        $user_name = mysqli_real_escape_string($con, $_POST['user_name']);
        $user_email = mysqli_real_escape_string($con, $_POST['user_email']); // Get the new email
        $user_status = mysqli_real_escape_string($con, $_POST['user_status']);
        $user_type = mysqli_real_escape_string($con, $_POST['user_type']);
        $user_password = trim($_POST['user_password']); // Trim to check if empty

        $user_deleted = ($user_status == "DELETED") ? "Y" : "N";


        if (!empty($user_password)) {
            // If password is provided, update it
            $update_query = "UPDATE users SET user_name = ?, user_email = ?, user_password = ?, user_type = ?, user_status = ?, user_deleted = ? WHERE user_key = ?";
            $stmt = mysqli_prepare($con, $update_query);
            mysqli_stmt_bind_param($stmt, "ssssssi", $user_name, $user_email, md5($user_password), $user_type, $user_status, $user_deleted, $user_id);
        } else {
            // If password is empty, do not update it
            $update_query = "UPDATE users SET user_name = ?, user_email = ?, user_type = ?, user_status = ?, user_deleted = ? WHERE user_key = ?";
            $stmt = mysqli_prepare($con, $update_query);
            mysqli_stmt_bind_param($stmt, "sssssi", $user_name, $user_email, $user_type, $user_status, $user_deleted, $user_id);
        }

        if (mysqli_stmt_execute($stmt)) {
            echo "<script>alert('User updated successfully!'); window.location.href='manage_users.php';</script>";
            exit();
        } else {
            echo "<script>alert('Error updating user!');</script>";
        }
    }

?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Edit User</title>
        <?php include($path . "include/header.php"); ?>
    </head>
    <body>
        <?php include($path."include/navbar.php"); ?>

        <div class="container">
            <h2>Edit User</h2>
            <form method="POST">
                <div class="form-group">
                    <label>User Name:</label>
                    <input type="text" name="user_name" value="<?php echo htmlspecialchars($user['user_name']); ?>" class="form-control" required>
                </div>
                <br>
                <div class="form-group">
                    <label>User Email:</label>
                    <input type="email" name="user_email" value="<?php echo htmlspecialchars($user['user_email']); ?>" class="form-control" required>
                </div>
                <br>
                <div class="form-group">
                    <label>User Password:</label>
                    <input type="password" name="user_password" class="form-control"> <small style="color: red;">*Leave blank to keep current password</small>
                </div>
                <br>
                <div class="form-group">
                    <label>User Type:</label>
                    <select name="user_type" class="form-control" required>
                        <option value="1" <?php if ($user['user_type'] == '1') echo 'selected'; ?>>Admin</option>
                        <option value="2" <?php if ($user['user_type'] == '2') echo 'selected'; ?>>User</option>
                    </select>
                </div>
                <br>
                <div class="form-group">
                    <label>User Status:</label>
                    <select name="user_status" class="form-control" required>
                        <option value="ACTIVATED" <?php if ($user['user_status'] == 'ACTIVATED') echo 'selected'; ?>>ACTIVATE</option>
                        <option value="DELETED" <?php if ($user['user_status'] == 'DELETED') echo 'selected'; ?>>DELETE</option>
                        <option value="DEACTIVATED" <?php if ($user['user_status'] == 'DEACTIVATED') echo 'selected'; ?>>DEACTIVATE</option>
                    </select>
                </div>
                <br>
                <button type="submit" name="update_user" class="btn btn-primary">Update User</button>
                <a href="manage_users.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </body>
    <?php include($path."include/footer.php"); ?>
</html>