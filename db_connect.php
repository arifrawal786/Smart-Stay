<?php
// db.php - database connection file

$servername = "localhost";
$username = "root";
$password = "";
$database = "smartpg_php";

$conn = new mysqli($servername, $username, $password, $database);

// Hide messages but handle failure silently
if ($conn->connect_error) {
    die("Database connection failed!");
}
?>


