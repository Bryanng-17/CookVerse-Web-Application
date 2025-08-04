<?php 
    include("auth.php");
    require('../database/database.php');
    $path="../";
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Manage Users</title>
        <?php include($path . "include/header.php"); ?>
    </head>

    <body>
        <?php include($path."include/navbar.php"); ?>
        <div class="main-container container-fluid">
            <div class="row">
                <div class="col">
                    <h2>Manage Users</h2>
                </div>
            </div>

            <div class="row">
                <div class="col">
                    <table id="userTable" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th><strong>No.</strong></th>
                                <th><strong>User Name</strong></th>
                                <th><strong>User Password</strong></th>
                                <th><strong>User Type</strong></th>
                                <th><strong>User Status</strong></th>
                                <th><strong>Edit</strong></th>
                                <th><strong>Delete</strong></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $count=1;
                                $sel_query="SELECT users.*, user_type.user_type_name FROM users 
                                INNER JOIN user_type ON users.user_type = user_type.user_type_key ORDER BY users.user_key;";
                                $result = mysqli_query($con, $sel_query);
                                while ($row = mysqli_fetch_assoc($result)) { 
                            ?>
                            <tr>
                                <td><?php echo $count; ?></td>
                                <td><?php echo $row['user_name']; ?></td>
                                <td><?php echo $row['user_password']; ?></td>
                                <td><?php echo $row['user_type_name']; ?></td>
                                <td><?php echo $row['user_status']; ?></td>
                                <td>
                                    <a href="edit_user.php?user_key=<?php echo $row['user_key']; ?>" class="btn btn-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td>
                                <td>
                                    <a href="delete_user.php?user_key=<?php echo $row['user_key']; ?>" 
                                    onclick="return confirm('Are you sure you want to delete this user?')" 
                                    class="btn btn-danger">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php $count++; } ?>
                        </tbody>
                    </table>
                </div>
            <div>
        </div>
    </body>

    <?php include($path."include/footer.php"); ?>
</html>