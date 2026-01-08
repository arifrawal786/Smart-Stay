<?php
session_start();
include('../db_connect.php');

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['owner_id'])) {
    echo "<div style='padding:20px; color:red;'>Owner ID not provided!</div>";
    exit;
}

$owner_id = intval($_GET['owner_id']);

// Fetch owner details
$owner_query = $conn->query("SELECT * FROM owners WHERE id = $owner_id");
if ($owner_query->num_rows === 0) {
    echo "<div style='padding:20px; color:red;'>Owner not found!</div>";
    exit;
}
$owner = $owner_query->fetch_assoc();

// Fetch rooms posted by the owner
$rooms = $conn->query("
    SELECT id, title, price, room_status, room_type, state, district, city, area
    FROM rooms 
    WHERE owner_id = $owner_id
");
$room_count = $rooms->num_rows;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Owner Details | Admin Panel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<style>
body {
    background: linear-gradient(135deg, #e0f7fa, #f8f9fa);
    font-family: 'Poppins', sans-serif;
}
.container {
    max-width: 1200px;
    margin-top: 50px;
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
.card, .room-card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.card:hover, .room-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.2);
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
    border-bottom: 2px solid #0d6efd;
    display: inline-block;
    padding-bottom: 5px;
}
.room-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
}
.room-card {
    border-left: 6px solid #0d6efd;
    background-color: #ffffff;
    padding: 20px;
    border-radius: 12px;
    transition: all 0.3s ease;
}
.room-card h5 {
    font-weight: 600;
}
.room-card p {
    margin-bottom: 8px;
}
.room-card .btn-room {
    background-color: #0d6efd;
    color: white;
    border-radius: 8px;
    padding: 6px 12px;
    transition: all 0.3s;
}
.room-card .btn-room:hover {
    background-color: #084298;
    transform: scale(1.05);
}
</style>
</head>
<body>
<div class="container">
    <div class="header d-flex justify-content-between align-items-center">
        <h2 class="fw-bold mb-0"><i class="bi bi-person-badge"></i> Owner Details</h2>
        <a href="owners.php" class="btn btn-back"><i class="bi bi-arrow-left"></i> Back</a>
    </div>

    <!-- Owner Info -->
    <div class="card p-4 mb-4">
        <h4 class="text-primary mb-3"><i class="bi bi-person-lines-fill"></i> Personal Information</h4>
        <div class="row mb-3">
            <div class="col-md-6">
                <p><strong>Owner ID:</strong> <?= $owner['id']; ?></p>
                <p><strong>Name:</strong> <?= htmlspecialchars($owner['name']); ?></p>
                <p><strong>PG Name:</strong> <?= !empty($owner['pg_name']) ? htmlspecialchars($owner['pg_name']) : '<span class="text-muted">Not provided</span>'; ?></p>
                <p><strong>Gender:</strong> <?= !empty($owner['gender']) ? htmlspecialchars($owner['gender']) : '<span class="text-muted">Not provided</span>'; ?></p>
            </div>
            <div class="col-md-6">
                <p><strong>Email:</strong> <?= htmlspecialchars($owner['email']); ?></p>
                <p><strong>Phone:</strong> <?= !empty($owner['phone']) ? htmlspecialchars($owner['phone']) : '<span class="text-muted">Not provided</span>'; ?></p>
                <p><strong>Address:</strong><br><?= !empty($owner['address']) ? htmlspecialchars($owner['address']) : '<span class="text-muted">Not provided</span>'; ?></p>
            </div>
        </div>

        <div class="mt-3">
            <a href="owners.php?delete=<?= $owner['id'] ?>" class="btn btn-delete"
               onclick="return confirm('Are you sure you want to delete this owner permanently?');">
                <i class="bi bi-trash"></i> Delete Owner
            </a>
        </div>
    </div>

    <!-- Rooms Section -->
    <h4 class="section-title"><i class="bi bi-door-open"></i> Rooms Listed (<?= $room_count; ?>)</h4>
    <?php if ($room_count > 0): ?>
        <div class="room-grid">
        <?php while ($r = $rooms->fetch_assoc()): ?>
            <div class="room-card">
                <h5><?= htmlspecialchars($r['title']); ?></h5>
                <p><strong>Type:</strong> <?= htmlspecialchars($r['room_type']); ?></p>
                <p><strong>Full Address:</strong> 
                    <?= htmlspecialchars($r['city'] . ', ' . $r['district'] . ', ' . $r['state'] . ', ' . $r['area']); ?>
                </p>
                <p><strong>Price:</strong> ₹<?= number_format($r['price'], 2); ?></p>
                <p><strong>Status:</strong> <?= htmlspecialchars($r['room_status']); ?></p>
                <a href="rooms.php?room_id=<?= $r['id']; ?>" class="btn btn-room mt-2"><i class="bi bi-eye"></i> View Room</a>
            </div>
        <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="text-muted text-center py-5">
            <i class="bi bi-door-closed display-5"></i>
            <p class="mt-2">This owner hasn’t listed any rooms yet.</p>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
