<?php
session_start();
include('../db_connect.php');

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// Fetch bookings with user and room info
$bookings = $conn->query("
    SELECT b.id AS booking_id, b.created_at, u.name AS user_name, u.email AS user_email, r.title AS room_title, r.price, r.room_status
    FROM bookings b
    JOIN users u ON b.user_id = u.id
    JOIN rooms r ON b.room_id = r.id
    ORDER BY b.id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Bookings | Admin Panel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<style>
body {
    background: linear-gradient(135deg, #fff3e0, #f8f9fa);
    font-family: 'Poppins', sans-serif;
}
.container {
    max-width: 1200px;
    margin-top: 50px;
}
.header {
    background: linear-gradient(90deg, #ff9800, #ff5722);
    color: white;
    border-radius: 15px;
    padding: 20px;
    margin-bottom: 25px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.card-booking {
    border-left: 6px solid #0d6efd;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    padding: 20px;
    margin-bottom: 20px;
    background-color: white;
    transition: transform 0.3s, box-shadow 0.3s;
}
.card-booking:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.15);
}
.status-available {
    color: #198754;
    font-weight: 600;
}
.status-booked {
    color: #dc3545;
    font-weight: 600;
}
.booking-header {
    font-size: 1.2rem;
    font-weight: 600;
    margin-bottom: 10px;
    color: #ff5722;
}
.user-info, .room-info {
    margin-bottom: 10px;
}
</style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2 class="fw-bold mb-0"><i class="bi bi-calendar-check"></i> All Bookings</h2>
        <a href="dashboard.php" class="btn btn-light"><i class="bi bi-arrow-left"></i> Back to Dashboard</a>
    </div>

    <?php if ($bookings->num_rows > 0): ?>
        <?php while ($b = $bookings->fetch_assoc()): ?>
            <div class="card-booking">
                <div class="booking-header">Booking #<?= $b['booking_id']; ?> - <?= date("d M Y, h:i A", strtotime($b['created_at'])); ?></div>
                <div class="row">
                    <div class="col-md-6 user-info">
                        <h6><i class="bi bi-person-circle"></i> User Info</h6>
                        <p><strong>Name:</strong> <?= htmlspecialchars($b['user_name']); ?></p>
                        <p><strong>Email:</strong> <?= htmlspecialchars($b['user_email']); ?></p>
                    </div>
                    <div class="col-md-6 room-info">
                        <h6><i class="bi bi-door-open"></i> Room Info</h6>
                        <p><strong>Title:</strong> <?= htmlspecialchars($b['room_title']); ?></p>
                        <p><strong>Price:</strong> ₹<?= number_format($b['price'], 2); ?></p>
                        <p><strong>Status:</strong> 
                            <span class="status-<?= strtolower($b['room_status']); ?>">
                                <?= ucfirst($b['room_status']); ?>
                            </span>
                        </p>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="text-center py-5 text-muted">
            <i class="bi bi-calendar-x display-4"></i>
            <p class="mt-3">No bookings found in the system.</p>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
