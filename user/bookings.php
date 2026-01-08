<?php
session_start();
include('../db_connect.php');

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Handle cancellation
if(isset($_GET['cancel_booking'])){
    $booking_id = intval($_GET['cancel_booking']);
    $conn->query("UPDATE bookings SET status='cancelled' WHERE id=$booking_id AND user_id=$user_id");
    echo "<script>alert('Booking cancelled successfully!'); window.location='bookings.php';</script>";
}

// Fetch all bookings for this user, excluding cancelled
$query = "
    SELECT b.*, 
           r.title AS room_title,
           r.location AS room_location, 
           r.price AS room_price, 
           r.id AS room_id,
           o.name AS owner_name,
           o.contact AS owner_contact,
           o.email AS owner_email
    FROM bookings b
    JOIN rooms r ON b.room_id = r.id
    JOIN owners o ON r.owner_id = o.id
    WHERE b.user_id = $user_id AND b.status != 'cancelled'
    ORDER BY b.created_at DESC
";
$bookings = $conn->query($query);

// Helper functions
function getStatusBadge($status){
    return match($status){
        'pending' => '<span class="badge bg-secondary"><i class="bi bi-hourglass-split"></i> Pending</span>',
        'approved' => '<span class="badge bg-success"><i class="bi bi-check-circle"></i> Approved</span>',
        'booked' => '<span class="badge bg-primary"><i class="bi bi-calendar-check"></i> Booked</span>',
        'cancelled' => '<span class="badge bg-danger"><i class="bi bi-x-circle"></i> Cancelled</span>',
        default => '<span class="badge bg-dark">Unknown</span>',
    };
}

function getPaymentBadge($status){
    if(empty($status) || strtolower($status) == 'pending'){
        return '<span class="badge bg-danger"><i class="bi bi-wallet2"></i> Pending</span>';
    }
    return match(strtolower($status)){
        'half' => '<span class="badge bg-warning text-dark"><i class="bi bi-cash-coin"></i> Partial Paid</span>',
        'completed' => '<span class="badge bg-success"><i class="bi bi-credit-card"></i> Paid</span>',
        default => '<span class="badge bg-danger"><i class="bi bi-wallet2"></i> Pending</span>',
    };
}

// Function to get first image of room
function getRoomImage($conn, $room_id){
    $res = $conn->query("SELECT image_name FROM room_images WHERE room_id=$room_id ORDER BY id ASC LIMIT 1");
    if($res && $res->num_rows > 0){
        $row = $res->fetch_assoc();
        $imgPath = "../images/room_images/".trim($row['image_name']);
        if(file_exists($imgPath)){
            return $imgPath;
        }
    }
    return "../images/room_images/default_room.jpg"; // fallback image
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Bookings | Smart PG Finder</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
body { background-color:#f4f7fb; font-family:'Poppins',sans-serif; }
.section-title { font-weight:700; margin-bottom:30px; color:#1e3c72; text-align:center; }

.card-booking {
    border:none;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 6px 18px rgba(0,0,0,0.1);
    transition: transform 0.3s, box-shadow 0.3s;
    margin-bottom:25px;
    background: linear-gradient(145deg,#ffffff,#e8f0fe);
}
.card-booking:hover {
    transform: translateY(-5px);
    box-shadow:0 12px 28px rgba(0,0,0,0.18);
}

.room-img {
    width:100%;
    height:220px;
    object-fit:cover;
    border-radius:15px;
    transition: transform 0.4s;
}
.room-img:hover {
    transform: scale(1.05);
}

.card-body-booking h5 {
    font-weight:700;
    color:#1e3c72;
    margin-bottom:6px;
}
.card-body-booking p {
    margin:3px 0;
    font-size:0.9rem;
    color:#555;
}

.badge-custom {
    font-size:0.85rem;
    padding:5px 10px;
    border-radius:12px;
    margin-right:5px;
}

.btn-pay, .btn-cancel {
    color:#fff; border:none; font-weight:600; font-size:16px; padding:10px 28px; border-radius:12px; transition:0.3s; display:inline-block;
}
.btn-pay { background: linear-gradient(90deg, #1e3c72, #2a5298); }
.btn-pay:hover { transform:scale(1.05); }
.btn-pay:disabled { background:#999; cursor:not-allowed; }

.btn-cancel { background: linear-gradient(90deg, #dc3545,#e85a5a); }
.btn-cancel:hover { transform:scale(1.05); }
.btn-cancel:disabled { background:#999; cursor:not-allowed; }

.card-info {
    display:flex; flex-wrap:wrap; gap:15px; margin-top:8px;
}
.card-info span { display:flex; align-items:center; gap:5px; font-size:0.9rem; color:#333; }
.card-info i { font-size:1.05rem; color:#1e3c72; }
</style>
</head>
<body>

<?php include('navbar.php'); ?>

<div class="container mt-5">
    <h3 class="section-title">My Bookings</h3>

    <?php if($bookings->num_rows > 0): ?>
        <div class="row g-4">
            <?php while($b = $bookings->fetch_assoc()): ?>
                <?php
                    $paid = $b['payment_amount'] ?? 0;
                    $total_price = $b['room_price'] ?? 0;
                    $pending = max($total_price - $paid, 0);
                    $btn_disabled = ($b['status'] == 'pending' || $b['status'] == 'cancelled') ? 'disabled' : '';
                    $can_cancel = in_array($b['status'], ['approved', 'booked']);

                    // Get first image of the room
                    $room_image = getRoomImage($conn, $b['room_id']);
                ?>
                <div class="col-md-12">
                    <div class="card card-booking p-3">
                        <div class="row g-0 align-items-center">
                            <!-- Image -->
                            <div class="col-md-4">
                                <img src="<?php echo $room_image; ?>" class="room-img" alt="Room Image">
                            </div>

                            <!-- Details -->
                            <div class="col-md-8 ps-4">
                                <div class="card-body card-body-booking">
                                    <h5><?php echo htmlspecialchars($b['room_title']); ?> 
                                        <small class="text-muted">(<?php echo htmlspecialchars($b['room_location']); ?>)</small>
                                    </h5>

                                    <div class="card-info">
                                        <span><i class="bi bi-person-badge"></i> <?php echo htmlspecialchars($b['owner_name']); ?></span>
                                        <span><i class="bi bi-calendar-event"></i> <?php echo date("d M, Y", strtotime($b['check_in'])); ?></span>
                                        <span><i class="bi bi-telephone-fill"></i> 
                                            <a href="tel:<?php echo htmlspecialchars($b['owner_contact']); ?>">
                                                <?php echo htmlspecialchars($b['owner_contact']); ?>
                                            </a>
                                        </span>
                                        <span><i class="bi bi-envelope-fill"></i> 
                                            <a href="mailto:<?php echo htmlspecialchars($b['owner_email']); ?>">
                                                <?php echo htmlspecialchars($b['owner_email']); ?>
                                            </a>
                                        </span>
                                    </div>

                                    <hr>
                                    <div class="card-info">
                                        <span><i class="bi bi-cash-stack"></i> Total: ₹<?php echo number_format($total_price); ?></span>
                                        <span><i class="bi bi-cash-coin"></i> Paid: ₹<?php echo number_format($paid); ?></span>
                                        <span><i class="bi bi-wallet2"></i> Pending: ₹<?php echo number_format($pending); ?></span>
                                    </div>

                                    <div class="mt-3">
                                        <?php echo getStatusBadge($b['status']); ?>
                                        <?php echo getPaymentBadge($b['payment_status']); ?>
                                    </div>

                                    <!-- Action Buttons -->
                                    <div class="mt-3">
                                        <a href="payment.php?booking_id=<?php echo $b['id']; ?>" class="btn btn-pay" <?php echo $btn_disabled; ?>>
                                            <i class="bi bi-credit-card"></i> Make Payment
                                        </a>

                                        <?php if($can_cancel): ?>
                                            <a href="bookings.php?cancel_booking=<?php echo $b['id']; ?>" class="btn btn-cancel" onclick="return confirm('Are you sure you want to cancel this booking?');">
                                                <i class="bi bi-x-circle"></i> Cancel Booking
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="text-center mt-5">
            <i class="bi bi-journal-x" style="font-size:3rem;color:#dc3545;"></i>
            <p class="mt-3">You haven’t booked any rooms yet.</p>
            <a href="rooms.php" class="btn btn-primary">Explore Rooms</a>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
