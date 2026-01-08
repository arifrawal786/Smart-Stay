<?php
session_start();
include('../db_connect.php');

if(!isset($_SESSION['owner_id'])){
    header("Location: login.php");
    exit;
}

$owner_id = $_SESSION['owner_id'];

// Handle Approve / Reject / Cancel actions
if(isset($_GET['action'], $_GET['booking_id'])){
    $booking_id = intval($_GET['booking_id']);
    $action = $_GET['action'];

    if($action == 'approve'){
        $conn->query("UPDATE bookings b
                      JOIN rooms r ON b.room_id = r.id
                      SET b.status='approved'
                      WHERE b.id=$booking_id AND r.owner_id=$owner_id");
    } elseif($action == 'reject' || $action == 'cancel'){
        $conn->query("UPDATE bookings b
                      JOIN rooms r ON b.room_id = r.id
                      SET b.status='cancelled'
                      WHERE b.id=$booking_id AND r.owner_id=$owner_id");
    }
    header("Location: bookings.php");
    exit;
}

// Fetch bookings for this owner, only non-cancelled
$bookings = $conn->query("
    SELECT b.*, 
           r.title AS room_title, 
           r.location AS room_location, 
           r.price AS room_price, 
           u.name AS guest_name,
           u.phone AS guest_contact,
           u.email AS guest_email
    FROM bookings b
    JOIN rooms r ON b.room_id = r.id
    JOIN users u ON b.user_id = u.id
    WHERE r.owner_id=$owner_id AND b.status != 'cancelled'
    ORDER BY b.created_at DESC
");

// Function to get the first room image
function getRoomImage($room_id, $conn){
    $imgQuery = $conn->query("SELECT image_name FROM room_images WHERE room_id=$room_id ORDER BY id ASC LIMIT 1");
    if($imgQuery && $imgQuery->num_rows > 0){
        $imgRow = $imgQuery->fetch_assoc();
        $imgPath = "../images/room_images/".trim($imgRow['image_name']);
        return file_exists($imgPath) ? $imgPath : "../images/room_images/default_room.jpg";
    }
    return "../images/room_images/default_room.jpg";
}

// Function to display status badge
function getStatusBadge($status){
    return match($status){
        'pending' => '<span class="badge bg-secondary"><i class="bi bi-hourglass-split"></i> Pending</span>',
        'approved' => '<span class="badge bg-success"><i class="bi bi-check-circle"></i> Approved</span>',
        'booked' => '<span class="badge bg-primary"><i class="bi bi-calendar-check"></i> Booked</span>',
        default => '<span class="badge bg-dark">Unknown</span>',
    };
}

// Function to display payment badge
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
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Owner Bookings | Smart PG Finder</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
body { background-color:#f4f7fb; font-family:'Poppins',sans-serif; }
.section-title { font-weight:700; margin-bottom:30px; color:#1e3c72; text-align:center; }

/* Card */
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

.card-info {
    display:flex; flex-wrap:wrap; gap:15px; margin-top:8px;
}
.card-info span { display:flex; align-items:center; gap:5px; font-size:0.9rem; color:#333; }
.card-info i { font-size:1.05rem; color:#1e3c72; }

.btn-action, .btn-cancel {
    color:#fff; border:none; font-weight:600; font-size:16px; padding:10px 28px; border-radius:12px; transition:0.3s; display:inline-block;
}
.btn-action { background: linear-gradient(90deg,#1e3c72,#2a5298); }
.btn-action:hover { transform:scale(1.05); }
.btn-cancel { background: linear-gradient(90deg,#dc3545,#e85a5a); }
.btn-cancel:hover { transform:scale(1.05); }
</style>
</head>
<body>

<?php include('navbars.php'); ?>

<div class="container mt-5">
    <h3 class="section-title">Bookings Received</h3>

    <?php if($bookings->num_rows > 0): ?>
        <div class="row g-4">
            <?php while($b = $bookings->fetch_assoc()): ?>
                <?php
                    $paid = $b['payment_amount'] ?? 0;
                    $total = $b['room_price'];
                    $pending = max($total - $paid,0);
                    $can_cancel = in_array($b['status'], ['approved', 'booked']);
                    $room_image = getRoomImage($b['room_id'], $conn);
                ?>
                <div class="col-12">
                    <div class="card card-booking p-3">
                        <div class="row g-0 align-items-center">
                            <div class="col-md-4">
                                <img src="<?php echo $room_image; ?>" class="room-img" alt="Room Image">
                            </div>
                            <div class="col-md-8 ps-4">
                                <div class="card-body card-body-booking">
                                    <h5><?php echo htmlspecialchars($b['room_title']); ?> <small class="text-muted">(<?php echo htmlspecialchars($b['room_location']); ?>)</small></h5>

                                    <div class="card-info">
                                        <span><i class="bi bi-person-badge"></i> <?php echo htmlspecialchars($b['guest_name']); ?></span>
                                        <span><i class="bi bi-calendar-event"></i> <?php echo date("d M, Y", strtotime($b['check_in'])); ?></span>
                                        <span><i class="bi bi-telephone-fill"></i> <?php echo htmlspecialchars($b['guest_contact']); ?></span>
                                        <span><i class="bi bi-envelope-fill"></i> <?php echo htmlspecialchars($b['guest_email']); ?></span>
                                    </div>

                                    <hr>
                                    <div class="card-info">
                                        <span><i class="bi bi-cash-stack"></i> Total: ₹<?php echo number_format($total); ?></span>
                                        <span><i class="bi bi-cash-coin"></i> Paid: ₹<?php echo number_format($paid); ?></span>
                                        <span><i class="bi bi-wallet2"></i> Pending: ₹<?php echo number_format($pending); ?></span>
                                    </div>

                                    <div class="mt-3">
                                        <?php echo getStatusBadge($b['status']); ?>
                                        <?php echo getPaymentBadge($b['payment_status']); ?>
                                    </div>

                                    <div class="mt-3">
                                        <?php if($b['status']=='pending'): ?>
                                            <a href="?action=approve&booking_id=<?php echo $b['id']; ?>" class="btn btn-action me-2">Approve</a>
                                            <a href="?action=reject&booking_id=<?php echo $b['id']; ?>" class="btn btn-cancel">Reject</a>
                                        <?php elseif($can_cancel): ?>
                                            <a href="?action=cancel&booking_id=<?php echo $b['id']; ?>" class="btn btn-cancel" onclick="return confirm('Are you sure you want to cancel this booking?');">
                                                Cancel Booking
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
            <p class="mt-3">No bookings received yet.</p>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
