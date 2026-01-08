<?php 
session_start();
include('../db_connect.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'] ?? 'User';

if (!isset($_GET['room_id'])) {
    header("Location: rooms.php");
    exit;
}

$room_id = intval($_GET['room_id']);

// Fetch room + owner details
$sql = "SELECT r.*, o.name AS owner_name, o.email AS owner_email, o.contact AS owner_contact 
        FROM rooms r 
        LEFT JOIN owners o ON r.owner_id = o.id 
        WHERE r.id = $room_id";
$room = $conn->query($sql)->fetch_assoc();
if (!$room) die("<div class='alert alert-danger text-center mt-5'>Room not found.</div>");

// Fetch all images
$images = [];
$img_result = $conn->query("SELECT image_name FROM room_images WHERE room_id=$room_id");
if ($img_result->num_rows > 0) {
    while ($img_row = $img_result->fetch_assoc()) {
        $images[] = $img_row['image_name'];
    }
} else {
    $images[] = 'default.jpg';
}

// Booking check
$booking_result = $conn->query("SELECT * FROM bookings WHERE user_id=$user_id AND room_id=$room_id ORDER BY id DESC LIMIT 1");
$booking = $booking_result->fetch_assoc();
$booking_status = $booking['status'] ?? 'none';

// Booking message
$booking_msg = '';

// Booking form submission
if(isset($_POST['book_room'])){
    $full_name = $conn->real_escape_string($_POST['full_name']);
    $address = $conn->real_escape_string($_POST['address']);
    $gender = $conn->real_escape_string($_POST['gender']);
    $room_type = $conn->real_escape_string($_POST['room_type'] ?? 'PG');
    $contact = $conn->real_escape_string($_POST['contact']);
    $email = $conn->real_escape_string($_POST['email']);
    $check_in = $conn->real_escape_string($_POST['check_in']);

    $insert = $conn->query("INSERT INTO bookings (user_id, room_id, full_name, address, gender, room_type, contact, email, status, payment_status, created_at)
                            VALUES ($user_id, $room_id, '$full_name', '$address', '$gender', '$room_type', '$contact', '$email', 'pending', 'pending', NOW())");
    if($insert){
        $booking_msg = '<div class="alert alert-success text-center mt-3">Booking Request Sent Successfully!</div>';
        $booking_status = 'pending';
    } else {
        $booking_msg = '<div class="alert alert-danger text-center mt-3">Booking Failed! Try Again.</div>';
    }
}

// Cancel booking
if (isset($_POST['cancel_booking'])) {
    $conn->query("UPDATE bookings SET status='cancelled' WHERE user_id=$user_id AND room_id=$room_id");
    $booking_status = 'cancelled';
}

// Wishlist check
$wishlistCheck = $conn->query("SELECT * FROM wishlist WHERE room_id=$room_id AND user_id=$user_id");
$inWishlist = $wishlistCheck->num_rows > 0;
if (isset($_POST['add_wishlist']) && !$inWishlist) {
    $conn->query("INSERT INTO wishlist (user_id, room_id) VALUES ($user_id, $room_id)");
    $inWishlist = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($room['title']); ?> - Smart PG Finder</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg,#e3f2fd,#ffffff);
    min-height: 100vh;
}
.pg-header {
    text-align: center;
    margin-top: 40px;
    margin-bottom: 20px;
}
.pg-header h2 {
    font-weight: 800;
    color: #1e3c72;
    text-transform: capitalize;
}
.pg-header small {
    font-size: 1rem;
    color: #666;
}
.card-room {
    display: flex;
    background: rgba(255, 255, 255, 0.95);
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 12px 35px rgba(0,0,0,0.15);
    transition: all 0.4s ease;
}
.card-room:hover {
    transform: scale(1.02);
    box-shadow: 0 20px 45px rgba(0,0,0,0.25);
}
.card-img { flex:0 0 38%; position:relative; }
.card-img img { width:100%; height:100%; object-fit:cover; }
.card-body-room {
    flex:0 0 42%; padding:30px;
    background:linear-gradient(145deg,#f8f9fa,#ffffff);
    border-right:1px solid #eee;
}
.card-body-room h4 {
    font-weight:700;
    color:#1e3c72;
}
.card-body-room p {
    font-size:0.95rem;
    color:#555;
}
.card-right {
    flex:0 0 20%;
    background:#ffffffd9;
    padding:25px;
    text-align:center;
    border-left:1px solid #eee;
}
.price-badge {
    background:linear-gradient(45deg,#ff512f,#dd2476);
    color:#fff;
    padding:12px 20px;
    border-radius:16px;
    font-weight:700;
    font-size:1.2rem;
    box-shadow:0 5px 15px rgba(255,81,47,0.3);
    margin-bottom:10px;
}
.booking-status {
    font-weight:600;
    margin-top:10px;
    border-radius:8px;
    padding:8px;
    animation: fadeIn 0.6s ease;
}
.status-pending { background:#fff3cd; color:#856404; }
.status-approved { background:#d4edda; color:#155724; }
.status-cancelled { background:#f8d7da; color:#721c24; }
.amenities-list { 
    margin-top:10px;
    display:flex; 
    flex-wrap:wrap; 
    gap:8px; 
}
.badge-feature {
    background:#e3f2fd;
    color:#0d47a1;
    padding:6px 12px;
    border-radius:12px;
    font-size:13px;
    display:flex;
    align-items:center;
    gap:5px;
    transition: all 0.3s ease;
}
.badge-feature:hover {
    background:#bbdefb;
    transform:translateY(-2px);
}
.location-text {
    margin-top:15px;
    font-size:0.95rem;
    color:#444;
}
.btn {
    border-radius:12px;
    font-weight:500;
    transition: all 0.3s ease;
}
.btn:hover {
    transform: translateY(-3px);
    box-shadow:0 5px 12px rgba(0,0,0,0.15);
}
.contact-card {
    display:none;
    margin-top:10px;
    background:#fff;
    border-radius:12px;
    padding:15px;
    box-shadow:0 4px 15px rgba(0,0,0,0.15);
    transition: all 0.4s ease;
}
.modal-content {
    border-radius:18px;
    box-shadow:0 8px 25px rgba(0,0,0,0.2);
}
.modal-header {
    background: linear-gradient(45deg,#0d6efd,#1e3c72);
    color:white;
}
@keyframes fadeIn {
    from { opacity:0; transform:translateY(10px); }
    to { opacity:1; transform:translateY(0); }
}
</style>
</head>
<body>
<?php include('navbar.php'); ?>

<div class="pg-header">
    <h2><?php echo htmlspecialchars($room['title']); ?></h2>
    <small><i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($room['city']); ?>, <?php echo htmlspecialchars($room['state']); ?></small>
</div>

<div class="container mb-5">
    <?php echo $booking_msg; ?>
    <div class="card-room">
        <!-- Left - Carousel -->
        <div class="card-img">
            <div id="roomCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <?php foreach($images as $i => $img): ?>
                    <div class="carousel-item <?php echo $i==0?'active':''; ?>">
                        <img src="../images/room_images/<?php echo $img; ?>" alt="Room Image">
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php if(count($images)>1): ?>
                <button class="carousel-control-prev" type="button" data-bs-target="#roomCarousel" data-bs-slide="prev">
                  <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#roomCarousel" data-bs-slide="next">
                  <span class="carousel-control-next-icon"></span>
                </button>
                <?php endif; ?>
            </div>
        </div>

        <!-- Middle - Room Details -->
        <div class="card-body-room">
            <h4><i class="bi bi-building"></i> <?php echo ucfirst($room['type'] ?? 'PG'); ?></h4>
            <p><i class="bi bi-person-badge"></i> <b>Owner:</b> <?php echo htmlspecialchars($room['owner_name']); ?></p>
            <p><i class="bi bi-info-circle"></i> <?php echo nl2br(htmlspecialchars($room['description'])); ?></p>

            <div class="amenities-list">
                <?php
                $room_amenities = !empty($room['amenities']) ? explode(',', $room['amenities']) : [];
                $amenities_list = [
                    'wifi' => ['icon'=>'bi-wifi', 'name'=>'Wi-Fi'],
                    'ac' => ['icon'=>'bi-snow', 'name'=>'Air Conditioner'],
                    'parking' => ['icon'=>'bi-car-front', 'name'=>'Parking'],
                    'water' => ['icon'=>'bi-droplet', 'name'=>'Hot/Cold Water'],
                    'security' => ['icon'=>'bi-shield-lock', 'name'=>'Security'],
                    'led' => ['icon'=>'bi-tv', 'name'=>'LED TV'],
                    'furnished' => ['icon'=>'bi-house', 'name'=>'Furnished Room'],
                    'food' => ['icon'=>'bi-basket', 'name'=>'Food'],
                    'tv' => ['icon'=>'bi-tv', 'name'=>'TV']
                ];
                foreach($room_amenities as $amenity_key) {
                    $amenity_key = trim($amenity_key);
                    if(isset($amenities_list[$amenity_key])) {
                        $icon = $amenities_list[$amenity_key]['icon'];
                        $name = $amenities_list[$amenity_key]['name'];
                        echo "<span class='badge-feature'><i class='bi $icon'></i> $name</span>";
                    }
                }
                ?>
            </div>

            <div class="location-text">
                <i class="bi bi-geo-alt-fill"></i> Location: <b><?php echo htmlspecialchars($room['city']); ?>, <?php echo htmlspecialchars($room['state']); ?></b>
            </div>
        </div>

        <!-- Right - Actions -->
        <div class="card-right">
            <div class="price-badge"><i class="bi bi-currency-rupee"></i><?php echo $room['price']; ?>/mo</div>

            <form method="post" class="mt-2">
                <button type="submit" name="add_wishlist" class="btn btn-outline-danger w-100">
                    <i class="bi <?php echo $inWishlist?'bi-heart-fill':'bi-heart'; ?>"></i> 
                    <?php echo $inWishlist?'Added':'Wishlist'; ?>
                </button>
            </form>

            <?php if($booking_status=='none' || $booking_status=='cancelled'): ?>
                <button class="btn btn-warning w-100 mt-2" data-bs-toggle="modal" data-bs-target="#bookingModal">
                    <i class="bi bi-calendar-check"></i> Request Booking
                </button>
            <?php elseif($booking_status=='pending'): ?>
                <div class="booking-status status-pending"><i class="bi bi-hourglass-split"></i> Booking Pending</div>
                <form method="post"><button type="submit" name="cancel_booking" class="btn btn-danger w-100 mt-2"><i class="bi bi-x-circle"></i> Cancel</button></form>
            <?php elseif($booking_status=='approved'): ?>
                <div class="booking-status status-approved"><i class="bi bi-check-circle"></i> Booking Approved!</div>
                <form method="post"><button type="submit" name="cancel_booking" class="btn btn-danger w-100 mt-2"><i class="bi bi-x-circle"></i> Cancel</button></form>
            <?php elseif($booking_status=='cancelled'): ?>
                <div class="booking-status status-cancelled"><i class="bi bi-slash-circle"></i> Booking Cancelled</div>
            <?php endif; ?>

            <button class="btn btn-primary w-100 mt-2" id="contactBtn"><i class="bi bi-telephone"></i> Contact Owner</button>
            <div class="contact-card">
                <p><b><?php echo $room['owner_name']; ?></b></p>
                <p><a href="tel:<?php echo $room['owner_contact']; ?>"><i class="bi bi-phone"></i> <?php echo $room['owner_contact']; ?></a></p>
                <p><a href="mailto:<?php echo $room['owner_email']; ?>"><i class="bi bi-envelope"></i> <?php echo $room['owner_email']; ?></a></p>
            </div>
        </div>
    </div>
</div>

<!-- Booking Modal -->
<div class="modal fade" id="bookingModal" tabindex="-1" aria-labelledby="bookingModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="bi bi-calendar2-heart"></i> Booking Request</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form method="POST">
      <div class="modal-body">
        <input type="hidden" name="room_id" value="<?php echo $room_id; ?>">
        <div class="row g-3">
          <div class="col-md-6">
            <label>Full Name</label>
            <input type="text" name="full_name" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label>Gender</label>
            <select name="gender" class="form-select" required>
              <option value="">Select</option>
              <option>Male</option>
              <option>Female</option>
              <option>Other</option>
            </select>
          </div>
          <div class="col-md-6">
            <label>Contact</label>
            <input type="text" name="contact" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
          </div>
          <div class="col-md-12">
            <label>Address</label>
            <textarea name="address" class="form-control" rows="2" required></textarea>
          </div>
          <div class="col-md-6">
            <label>Room Type</label>
            <select name="room_type" class="form-select" required>
              <option value="">Select Type</option>
              <option value="PG">PG</option>
              <option value="Room">Room</option>
            </select>
          </div>
          <div class="col-md-6">
            <label>Check-in Date</label>
            <input type="date" name="check_in" class="form-control" required>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bi bi-x-circle"></i> Close</button>
        <button class="btn btn-success" type="submit" name="book_room"><i class="bi bi-send-check"></i> Send Request</button>
      </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script>
$('#contactBtn').click(function(){
    $('.contact-card').slideToggle();
});
</script>
</body>
</html>
