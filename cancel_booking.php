<?php
session_start();
include('../db_connect.php');

if(!isset($_SESSION['user_id'])) exit;
$user_id = $_SESSION['user_id'];

if(isset($_POST['booking_id'])){
    $booking_id = intval($_POST['booking_id']);
    $conn->query("UPDATE bookings SET status='cancelled' WHERE id=$booking_id AND user_id=$user_id");
}

header("Location: rooms.php");
exit;
?>
