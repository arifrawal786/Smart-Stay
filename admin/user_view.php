<?php
session_start();
include('../db_connect.php');

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['user_id'])) {
    echo "<div style='padding:20px; color:red;'>User ID not provided!</div>";
    exit;
}

$user_id = intval($_GET['user_id']);

// Fetch user details
$user_query = $conn->query("SELECT * FROM users WHERE id = $user_id");
if ($user_query->num_rows === 0) {
    echo "<div style='padding:20px; color:red;'>User not found!</div>";
    exit;
}
$user = $user_query->fetch_assoc();

// Fetch bookings made by the user
$bookings = $conn->query("
    SELECT b.id AS booking_id, r.title, r.price, r.room_type, b.created_at 
    FROM bookings b 
    JOIN rooms r ON b.room_id = r.id 
    WHERE b.user_id = $user_id
");
$booking_count = $bookings->num_rows;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Details | Admin Panel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<style>
body {
    background: linear-gradient(135deg, #dceefb, #f8f9fa);
    font-family: 'Poppins', sans-serif;
    min-height: 100vh;
}
.container {
    max-width: 1200px;
    margin-top: 40px;
}
.card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
}
.card:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.15);
}
.header {
    background: linear-gradient(90deg, #007bff, #6f42c1);
    color: white;
    border-radius: 15px;
    padding: 15px 25px;
    margin-bottom: 25px;
    text-align: center;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}
.btn-back {
    background: #6c757d;
    color: #fff;
    border-radius: 8px;
    transition: 0.3s;
}
.btn-back:hover {
    background: #5c636a;
    transform: scale(1.05);
}
.btn-delete {
    background-color: #dc3545;
    color: white;
    border-radius: 8px;
    transition: all 0.3s;
}
.btn-delete:hover {
    background-color: #b02a37;
    transform: scale(1.05);
}
.section-title {
    color: #0d6efd;
    font-weight: 700;
    margin: 25px 0 15px;
}
.booking-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
}
.booking-card {
    border-left: 5px solid #0d6efd;
    background-color: white;
    padding: 20px;
    border-radius: 12px;
    transition: 0.3s;
}
.booking-card:hover {
    transform: scale(1.02);
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}
.icon-text {
    color: #0d6efd;
    margin-right: 5px;
}
</style>
</head>

<body>
<div class="container">
    <div class="header d-flex justify-content-between align-items-center">
        <h2 class="fw-bold mb-0"><i class="bi bi-person-circle"></i> User Details</h2>
        <a href="users.php" class="btn btn-back"><i class="bi bi-arrow-left"></i> Back</a>
    </div>

    <!-- User Information -->
    <div class="card p-4 mb-4">
        <h4 class="text-primary mb-3"><i class="bi bi-person-lines-fill"></i> Personal Information</h4>
        <div class="row">
            <div class="col-md-6">
                <p><i class="bi bi-hash icon-text"></i><strong>User ID:</strong> <?= $user['id']; ?></p>
                <p><i class="bi bi-person icon-text"></i><strong>Name:</strong> <?= htmlspecialchars($user['name']); ?></p>
                <p><i class="bi bi-envelope icon-text"></i><strong>Email:</strong> <?= htmlspecialchars($user['email']); ?></p>
                <p><i class="bi bi-telephone icon-text"></i><strong>Phone:</strong> <?= htmlspecialchars($user['phone']); ?></p>
            </div>
            <div class="col-md-6">
                <p><i class="bi bi-geo-alt icon-text"></i><strong>Address:</strong><br><?= htmlspecialchars($user['address']); ?></p>
            </div>
        </div>
        <div class="mt-3">
            <a href="users.php?delete=<?= $user['id'] ?>" class="btn btn-delete"
               onclick="return confirm('Are you sure you want to delete this user permanently?');">
                <i class="bi bi-trash"></i> Delete User
            </a>
        </div>
    </div>

    <!-- Booking Section -->
    <h4 class="section-title"><i class="bi bi-calendar-check"></i> Bookings (<?= $booking_count; ?>)</h4>
    <?php if ($booking_count > 0): ?>
        <div class="booking-grid">
        <?php while ($b = $bookings->fetch_assoc()): ?>
            <div class="booking-card">
                <h5 class="fw-bold text-dark"><i class="bi bi-house-door"></i> <?= htmlspecialchars($b['title']); ?></h5>
                <p><strong>Type:</strong> <?= htmlspecialchars($b['room_type']); ?></p>
                <p><strong>Price:</strong> ₹<?= number_format($b['price'], 2); ?></p>
                <p class="text-muted"><i class="bi bi-clock"></i> Booked on <?= date("d M Y, h:i A", strtotime($b['created_at'])); ?></p>
            </div>
        <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="text-muted text-center py-5">
            <i class="bi bi-calendar-x display-4"></i>
            <p class="mt-2">No bookings found for this user.</p>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
