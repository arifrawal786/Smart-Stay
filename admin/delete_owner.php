<?php
session_start();
include('../db_connect.php');

if(!isset($_SESSION['admin_id'])){ header("Location: login.php"); exit; }

if(isset($_GET['id'])){
    $id = intval($_GET['id']);
    $conn->query("DELETE FROM owners WHERE id=$id");
}
header("Location: dashboard.php");
exit;
