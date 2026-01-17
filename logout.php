<?php
session_start();
session_destroy();
header("location: login.php");
exit(); // Added exit to stop script execution
?>