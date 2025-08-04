<?php
    require('../database/database.php');
    $id=$_GET['user_key'];
    $user_status="DELETED";
    $user_deleted= "Y";
    $query = "UPDATE users SET user_status = '$user_status', user_deleted = '$user_deleted'  WHERE user_key=$id"; 
    $result = mysqli_query($con,$query) or die ( mysqli_error($con));
    header("Location: ../login/manage_users.php"); 
    exit();
?>