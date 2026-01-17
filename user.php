<?php 
session_start();
if (!isset($_SESSION['user_id'])) {
    header("location: login.php");
    exit(); // Added exit to stop script execution
}
?>
<h2>welcome <?php echo $_SESSION['username']; ?></h2>
<a href="logout.php">logout</a>