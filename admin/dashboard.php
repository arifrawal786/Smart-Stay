<?php
session_start();
include('../db_connect.php');

// Check admin login
if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit;
}

// Fetch counts
$total_users = $conn->query("SELECT COUNT(*) as c FROM users")->fetch_assoc()['c'];
$total_owners = $conn->query("SELECT COUNT(*) as c FROM owners")->fetch_assoc()['c'];
$total_rooms = $conn->query("SELECT COUNT(*) as c FROM rooms")->fetch_assoc()['c'];
$total_bookings = $conn->query("SELECT COUNT(*) as c FROM bookings")->fetch_assoc()['c'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard - Smart PG Finder</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
body {
    font-family:'Poppins',sans-serif;
    background: linear-gradient(135deg,#dceefb,#f8f9fa);
}

/* Sidebar */
.sidebar {
    width: 220px;
    min-height: 100vh;
    background: #1e3c72;
    color: #fff;
    padding: 20px;
    position: fixed;
}
.sidebar h3 {
    font-weight: 700;
    margin-bottom: 30px;
    text-align: center;
    font-size: 1.5rem;
}
.sidebar a {
    display: block;
    color: #fff;
    text-decoration: none;
    padding: 12px 15px;
    margin-bottom: 10px;
    border-radius: 10px;
    transition: 0.3s;
}
.sidebar a:hover { background: #2a5298; }
.sidebar a.active { background: #ffcc00; color: #000; }

/* Main Content */
.main-content {
    margin-left: 240px;
    padding: 30px;
}
.card {
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    transition: transform 0.3s, box-shadow 0.3s;
    cursor: pointer;
}
.card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.25);
}
.card h5 { margin-bottom: 0.5rem; font-weight: 600; }
.card-icon { font-size: 2.5rem; margin-bottom: 10px; }

/* Card Colors */
.bg-primary { background: linear-gradient(135deg,#1e3c72,#2a5298); color: #fff; }
.bg-success { background: linear-gradient(135deg,#11998e,#38ef7d); color: #fff; }
.bg-warning { background: linear-gradient(135deg,#f7971e,#ffd200); color: #fff; }
.bg-danger { background: linear-gradient(135deg,#ff416c,#ff4b2b); color: #fff; }
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h3>Smart Stay Admin</h3>
    <a href="dashboard.php" class="active"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="users.php"><i class="bi bi-people-fill"></i> Users</a>
    <a href="owners.php"><i class="bi bi-building"></i> Owners</a>
    <a href="rooms.php"><i class="bi bi-door-open"></i> Rooms</a>
    <a href="bookings.php"><i class="bi bi-calendar-check"></i> Bookings</a>
    <a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
    
</div>

<!-- Main Content -->
<div class="main-content">
    <h2 class="fw-bold text-primary mb-4">Welcome, <?= $_SESSION['admin_name']; ?> 👋</h2>
    <div class="row g-4">

        <div class="col-md-3">
            <a href="users.php" style="text-decoration:none;">
            <div class="card text-center p-4 bg-primary">
                <div class="card-icon"><i class="bi bi-people-fill"></i></div>
                <h5>Users</h5>
                <h4><?= $total_users; ?></h4>
            </div>
            </a>
        </div>

        <div class="col-md-3">
            <a href="owners.php" style="text-decoration:none;">
            <div class="card text-center p-4 bg-success">
                <div class="card-icon"><i class="bi bi-building"></i></div>
                <h5>Owners</h5>
                <h4><?= $total_owners; ?></h4>
            </div>
            </a>
        </div>

        <div class="col-md-3">
            <a href="rooms.php" style="text-decoration:none;">
            <div class="card text-center p-4 bg-warning">
                <div class="card-icon"><i class="bi bi-door-open"></i></div>
                <h5>Rooms</h5>
                <h4><?= $total_rooms; ?></h4>
            </div>
            </a>
        </div>

        <div class="col-md-3">
            <a href="bookings.php" style="text-decoration:none;">
            <div class="card text-center p-4 bg-danger">
                <div class="card-icon"><i class="bi bi-calendar-check"></i></div>
                <h5>Bookings</h5>
                <h4><?= $total_bookings; ?></h4>
            </div>
            </a>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
