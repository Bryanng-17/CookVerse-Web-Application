<?php
session_start();
//terminate/destroy/end the session
if(session_destroy())
{
header("Location: login.php");
exit();
}
?>