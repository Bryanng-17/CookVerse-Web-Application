<?php
session_start(); 

// Check if the user is logged in
if (!isset($_SESSION["user_name"])) { 
    header("Location: ../login/login.php"); 
    exit(); 
}

// Check if the user is DELETED
if ($_SESSION["user_status"] == "DELETED" && $_SESSION["user_deleted"] == "Y") {
    session_unset();  // Clear session
    session_destroy();
    session_start();
    $_SESSION["error_message"] = "Your account has been deleted.";
    header("Location: ../login/login.php");
    exit();
}

// Check if the user is DEACTIVATED
if ($_SESSION["user_status"] == "DEACTIVATED" && $_SESSION["user_deleted"] == "N") {
    session_unset();
    session_destroy();
    session_start();
    $_SESSION["error_message"] = "Your account is deactivated. Please contact the admin for assistance.";
    header("Location: ../login/login.php");
    exit();
}
?>
