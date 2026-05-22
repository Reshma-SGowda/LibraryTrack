<?php
// includes/db_connect.php

$host = "localhost";      // Server name
$user = "root";           // MySQL username (default for XAMPP)
$pass = "";               // MySQL password (leave blank if none)
$dbname = "libratrack_db"; // Database name

// Create connection
$conn = mysqli_connect($host, $user, $pass, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
