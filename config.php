<?php
// Remove the unused use statement
// use Dom\Mysql; // This line is unnecessary for basic MySQLi connection

$host = 'localhost';
$user = "root";
$pass = "";
$db = "munezero";
$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("connection failed:" . mysqli_connect_error());
} else {
    // Remove echo to avoid output before headers in other scripts
     echo "connect successfully";
}
?>