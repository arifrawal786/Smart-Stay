<?php
session_start();
include('../db_connect.php');

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// Fetch all rooms with owner info
$rooms = $conn->query("
    SELECT r.id, r.title, r.price, r.room_type, r.room_status, r.location, r.state, r.district, r.city, r.area, o.name AS owner_name
    FROM rooms r
    LEFT JOIN owners o ON r.owner_id = o.id
    ORDER BY r.id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Rooms | Admin Panel</title>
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
    background: linear-gradient(90deg, #00bcd4, #009688);
    color: white;
    border-radius: 15px;
    padding: 20px;
    margin-bottom: 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}
.card-room {
    border-left: 6px solid #0d6efd;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    padding: 20px;
    margin-bottom: 20px;
    background-color: white;
    transition: transform 0.3s, box-shadow 0.3s;
}
.card-room:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.15);
}
.room-title {
    font-size: 1.3rem;
    font-weight: 600;
    color: #007bff;
    margin-bottom: 10px;
}
.room-info p {
    margin-bottom: 5px;
}
.status-available {
    color: #198754;
    font-weight: 600;
}
.status-booked {
    color: #dc3545;
    font-weight: 600;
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
</style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2 class="fw-bold mb-0"><i class="bi bi-door-open"></i> All Rooms</h2>
        <a href="dashboard.php" class="btn btn-back"><i class="bi bi-arrow-left"></i> Back to Dashboard</a>
    </div>

    <?php if ($rooms->num_rows > 0): ?>
        <?php while ($r = $rooms->fetch_assoc()): ?>
            <div class="card-room">
                <div class="room-title"><?= htmlspecialchars($r['title']); ?></div>
                <div class="row room-info">
                    <div class="col-md-6">
                        <p><strong>Owner:</strong> <?= htmlspecialchars($r['owner_name']); ?></p>
                        <p><strong>Type:</strong> <?= htmlspecialchars($r['room_type']); ?></p>
                        <p><strong>Price:</strong> ₹<?= number_format($r['price'], 2); ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Status:</strong> 
                            <span class="status-<?= strtolower($r['room_status']); ?>">
                                <?= ucfirst($r['room_status']); ?>
                            </span>
                        </p>
                        <p><strong>Address:</strong> 
                            <?= htmlspecialchars($r['location']); ?>, <?= htmlspecialchars($r['area']); ?>, <?= htmlspecialchars($r['city']); ?>, <?= htmlspecialchars($r['district']); ?>, <?= htmlspecialchars($r['state']); ?>
                        </p>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="text-center py-5 text-muted">
            <i class="bi bi-door-closed display-4"></i>
            <p class="mt-3">No rooms found in the system.</p>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
