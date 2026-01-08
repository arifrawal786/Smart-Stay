<?php
$conn = new mysqli("localhost", "root", "", "smartpg_php");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "Connected successfully!";
?>
