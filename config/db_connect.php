<?php
// Database connection
$servername = "localhost";
$username   = "root";
$password   = "";
$database   = "cinema_db"; // replace with your real database name
$port       = 3306; // use 3306 if your MySQL uses default port

$conn = mysqli_connect($servername, $username, $password, $database, $port);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
