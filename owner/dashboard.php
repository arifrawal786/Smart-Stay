<?php
session_start();
include('../db_connect.php');

if(!isset($_SESSION['owner_id'])){
    header("Location: login.php");
    exit;
}

$owner_id = $_SESSION['owner_id'];
$owner_name = $_SESSION['owner_name'] ?? 'Owner';

// Fetch rooms uploaded by this owner
$rooms = $conn->query("SELECT * FROM rooms WHERE owner_id=$owner_id ORDER BY created_at DESC");

// Fetch bookings for owner's rooms
$bookings = $conn->query("
    SELECT b.*, r.title as room_title, r.location, u.name as user_name, u.contact as user_contact, r.id as room_id
    FROM bookings b
    JOIN rooms r ON b.room_id = r.id
    JOIN users u ON b.user_id = u.id
    WHERE r.owner_id = $owner_id
    ORDER BY b.created_at DESC
");

// Summary counts
$total_rooms = $rooms->num_rows;
$total_bookings = $bookings->num_rows;

// Calculate total revenue for Paid and Partial Paid bookings using SQL
$revenue_result = $conn->query("
    SELECT SUM(amount) as total
    FROM bookings b
    JOIN rooms r ON b.room_id = r.id
    WHERE r.owner_id = $owner_id AND LOWER(b.status) IN ('paid','partial paid')
");
$total_revenue = $revenue_result->fetch_assoc()['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Owner Dashboard - Smart PG Finder</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
body { font-family: 'Poppins', sans-serif; background: #f0f4f8; color:#333; }
.section-title { font-weight: 700; margin-bottom: 20px; color:#1e3c72; text-align:center; }

/* Summary cards */
.summary-card { border-radius:15px; color:#fff; padding:20px; text-align:center; transition: transform 0.3s, box-shadow 0.3s; }
.summary-card:hover { transform: translateY(-5px); box-shadow:0 10px 25px rgba(0,0,0,0.2);}
.summary-icon { font-size:2.5rem; margin-bottom:10px; }

/* Cards */
.card { border-radius: 15px; overflow: hidden; transition: transform 0.3s, box-shadow 0.3s; }
.card:hover { transform: translateY(-8px); box-shadow: 0 15px 35px rgba(0,0,0,0.2); }

/* Card gradient header */
.card-img-top { height: 200px; object-fit: cover; transition: transform 0.3s; }
.card:hover .card-img-top { transform: scale(1.05); }

/* Buttons */
.btn-primary { background: linear-gradient(90deg,#1e3c72,#2a5298); border: none; }
.btn-primary:hover { background: linear-gradient(90deg,#2a5298,#1e3c72); }

/* Card body text */
.card-body h5 { font-weight: 600; color:#1e3c72; }
.card-body p { font-size:0.9rem; color:#555; }

/* Booking card gradient and status colors */
.booking-card { color:#fff; border-radius:15px; overflow:hidden; transition: transform 0.3s, box-shadow 0.3s; }
.booking-card.paid { background: linear-gradient(135deg,#28a745,#20c997); } /* Green */
.booking-card.partial { background: linear-gradient(135deg,#ffc107,#ffdd57); color:#333;} /* Yellow */
.booking-card.pending { background: linear-gradient(135deg,#dc3545,#ff6b6b); } /* Red */
.booking-card .card-body { background:#fff; color:#333; border-radius:0 0 15px 15px; padding:15px; }
</style>
</head>
<body>
<?php include('navbars.php'); ?>

<div class="container mt-5">
    <h3 class="section-title">Welcome, <?php echo htmlspecialchars($owner_name); ?>!</h3>
    <p class="text-center mb-5">Manage your rooms and bookings efficiently.</p>

    <!-- Summary Cards -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="summary-card" style="background: linear-gradient(135deg,#1e3c72,#2a5298);">
                <i class="bi bi-house-door summary-icon"></i>
                <h4><?php echo $total_rooms; ?></h4>
                <p>Total Rooms</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="summary-card" style="background: linear-gradient(135deg,#6a11cb,#2575fc);">
                <i class="bi bi-journal-check summary-icon"></i>
                <h4><?php echo $total_bookings; ?></h4>
                <p>Total Bookings</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="summary-card" style="background: linear-gradient(135deg,#ff416c,#ff4b2b);">
                <i class="bi bi-currency-rupee summary-icon"></i>
                <h4>₹<?php echo number_format($total_revenue,2); ?></h4>
                <p>Total Revenue</p>
            </div>
        </div>
    </div>

    <!-- Rooms Section -->
    <h4 class="section-title">My Rooms</h4>
    <div class="row g-4 mb-5">
        <?php
        $rooms->data_seek(0);
        if($rooms->num_rows > 0):
            while($room = $rooms->fetch_assoc()):
                $img_res = $conn->query("SELECT image_name FROM room_images WHERE room_id=".$room['id']." LIMIT 1");
                $img_path = ($img_res->num_rows > 0) ? "../images/room_images/".$img_res->fetch_assoc()['image_name'] : "../images/room_images/default.jpg";
        ?>
        <div class="col-md-4" id="room-<?php echo $room['id']; ?>">
            <div class="card shadow-sm">
                <img src="<?php echo $img_path; ?>" class="card-img-top" alt="Room Image">
                <div class="card-body">
                    <h5 class="card-title"><?php echo htmlspecialchars($room['title']); ?></h5>
                    <p class="card-text">
                        <i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($room['location']); ?><br>
                        <i class="bi bi-currency-rupee"></i> <?php echo $room['price']; ?>
                    </p>
                    <a href="rooms.php?room_id=<?php echo $room['id']; ?>" class="btn btn-primary btn-sm"><i class="bi bi-eye"></i> View Room</a>
                </div>
            </div>
        </div>
        <?php endwhile; else: ?>
            <p class="text-center">No rooms uploaded yet.</p>
        <?php endif; ?>
    </div>

    <!-- Bookings Section -->
    <h4 class="section-title">Recent Bookings</h4>
    <div class="row g-4 mb-5">
        <?php
        $bookings->data_seek(0);
        if($bookings->num_rows > 0):
            while($b = $bookings->fetch_assoc()):
                $img_res = $conn->query("SELECT image_name FROM room_images WHERE room_id=".$b['room_id']." LIMIT 1");
                $room_img = ($img_res->num_rows > 0) ? "../images/room_images/".$img_res->fetch_assoc()['image_name'] : "../images/room_images/default.jpg";

                // Set booking card class based on status
                $status_class = "pending";
                $status_lower = strtolower($b['status']);
                if($status_lower == "paid") $status_class = "paid";
                elseif($status_lower == "partial paid") $status_class = "partial";
        ?>
        <div class="col-md-4">
            <div class="card shadow-sm booking-card <?php echo $status_class; ?>">
                <img src="<?php echo $room_img; ?>" class="card-img-top" alt="Room Image">
                <div class="card-body">
                    <h5 class="card-title"><?php echo htmlspecialchars($b['room_title']); ?></h5>
                    <p class="card-text">
                        <i class="bi bi-person"></i> <?php echo htmlspecialchars($b['user_name']); ?><br>
                        <i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($b['location']); ?><br>
                        <i class="bi bi-currency-rupee"></i> <?php echo $b['amount']; ?><br>
                        <i class="bi bi-info-circle"></i> Status: <?php echo ucfirst($b['status']); ?>
                    </p>
                    <a href="bookings.php?booking_id=<?php echo $b['id']; ?>" class="btn btn-primary btn-sm"><i class="bi bi-eye"></i> Manage Booking</a>
                </div>
            </div>
        </div>
        <?php endwhile; else: ?>
            <p class="text-center">No bookings yet.</p>
        <?php endif; ?>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
