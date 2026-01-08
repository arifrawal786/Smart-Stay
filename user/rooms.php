<?php
session_start();
include('../db_connect.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Handle booking form submission
$booking_msg = '';
if(isset($_POST['book_room'])){
    $room_id = intval($_POST['room_id']);
    $full_name = $conn->real_escape_string($_POST['full_name']);
    $address = $conn->real_escape_string($_POST['address']);
    $gender = $conn->real_escape_string($_POST['gender']);
    $room_type = $conn->real_escape_string($_POST['room_type'] ?? 'pg');
    $contact = $conn->real_escape_string($_POST['contact']);
    $email = $conn->real_escape_string($_POST['email']);
    $check_in = $conn->real_escape_string($_POST['check_in']);

    $insert = $conn->query("INSERT INTO bookings (user_id, room_id, full_name, address, gender, room_type, contact, email, check_in, status, payment_status, created_at)
                            VALUES ($user_id, $room_id, '$full_name', '$address', '$gender', '$room_type', '$contact', '$email', '$check_in', 'pending', 'pending', NOW())");
    if($insert){
        $booking_msg = '<div class="alert alert-success text-center" role="alert">Booking Request Sent Successfully!</div>';
    } else {
        $booking_msg = '<div class="alert alert-danger text-center" role="alert">Booking Failed! Try Again.</div>';
    }
}

// Filters
$stateFilter = $_GET['state'] ?? '';
$cityFilter = $_GET['city'] ?? '';
$typeFilter = $_GET['type'] ?? '';

$where = "1=1";
if($stateFilter !== '') $where .= " AND r.state LIKE '%".$conn->real_escape_string($stateFilter)."%' ";
if($cityFilter !== '') $where .= " AND r.city LIKE '%".$conn->real_escape_string($cityFilter)."%' ";
if($typeFilter !== '') $where .= " AND r.room_type='".$conn->real_escape_string($typeFilter)."' ";

// Define amenities
$amenities_list = [
    "wifi" => "WiFi",
    "ac" => "AC",
    "tv" => "TV",
    "food" => "Food",
    "water" => "Water",
    "parking" => "Parking",
    "security" => "Security"
];

// Fetch rooms
$rooms = $conn->query("SELECT r.*, o.name AS owner_name, o.contact AS owner_contact, o.email AS owner_email 
                       FROM rooms r 
                       LEFT JOIN owners o ON r.owner_id = o.id 
                       WHERE $where
                       ORDER BY r.created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Rooms - Smart PG Finder</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
body { font-family: 'Poppins', sans-serif; background: linear-gradient(135deg,#eef2f7,#cde1f9); color: #333; scroll-behavior: smooth; }
.header-section { text-align:center; margin-bottom:30px; }
.header-section h3 { font-weight:700; color:#1e3c72; font-size:1.8rem; }
.header-section i { color:#0d6efd; margin-right:8px; }

.filter-bar { background:#fff; border-radius:12px; padding:15px; box-shadow:0 6px 15px rgba(0,0,0,0.1); margin-bottom:25px; }
.filter-input { height:38px; }
.filter-input i { margin-right:5px; color:#0d6efd; }

.card-room { display:flex; background:#fff; border-radius:15px; overflow:hidden; box-shadow:0 6px 20px rgba(0,0,0,0.1); transition:0.5s; margin-bottom:18px; height:270px; opacity:0; transform:translateY(50px); }
.card-room.show-card { opacity:1; transform:translateY(0); }
.card-room:hover { transform:translateY(-5px); box-shadow:0 12px 28px rgba(0,0,0,0.18); }

.card-img-left { flex:0 0 40%; position:relative; overflow:hidden; border-right:1px solid #f1f1f1; height:100%; }
.card-img-left img { width:100%; height:100%; object-fit:cover; transition:0.3s; background:#f8f9fa; }
.card-img-left img:hover { transform:scale(1.05); }

.card-body-room { flex:0 0 45%; padding:15px; display:flex; flex-direction:column; justify-content:space-between; }
.card-body-room h5 { font-weight:700; color:#1e3c72; margin-bottom:5px; font-size:1.2rem; }
.card-body-room p { margin:3px 0; font-size:0.85rem; color:#555; }

.amenity-badge { display:inline-block; background:linear-gradient(90deg,#e8f0fe,#d0e2ff); color:#1e3c72; padding:5px 10px; border-radius:15px; margin:3px; font-size:0.75rem; font-weight:500; transition:0.3s; }
.amenity-badge i { margin-right:4px; }
.amenity-badge:hover { transform:scale(1.1); box-shadow:0 2px 6px rgba(0,0,0,0.2); }

.card-actions { flex:0 0 15%; background:#f8f9fa; display:flex; flex-direction:column; align-items:center; justify-content:center; padding:8px; gap:8px; transition:0.3s; height:100%; }
.card-actions .card-price { background: linear-gradient(45deg,#ff5722,#ff8a50); color:#fff; padding:8px 12px; border-radius:12px; font-weight:700; font-size:1rem; text-align:center; width:100%; box-shadow:0 2px 6px rgba(0,0,0,0.2); }

.booked-badge { position:absolute; top:10px; left:10px; background:#28a745; color:white; padding:5px 12px; border-radius:12px; font-size:0.75rem; font-weight:600; box-shadow:0 2px 6px rgba(0,0,0,0.2); }
.pending-badge { position:absolute; top:10px; left:10px; background:#ffc107; color:white; padding:5px 12px; border-radius:12px; font-size:0.75rem; font-weight:600; box-shadow:0 2px 6px rgba(0,0,0,0.2); }
.cancelled-badge { position:absolute; top:10px; left:10px; background:#dc3545; color:white; padding:5px 12px; border-radius:12px; font-size:0.75rem; font-weight:600; box-shadow:0 2px 6px rgba(0,0,0,0.2); }

.modal-content { border-radius:15px; overflow:hidden; animation:modalFade 0.5s ease; }
@keyframes modalFade { from {opacity:0; transform:translateY(-20px);} to {opacity:1; transform:translateY(0);} }

.modal-header { background: linear-gradient(45deg,#0d6efd,#1e3c72); color:white; }
.modal-header .btn-close { filter: brightness(10); }
.modal-body { background:#f4f6fa; }
.modal-footer { background:#fff; border-top:none; }

.modal-body .row > div { margin-bottom:10px; }
.modal-body input, .modal-body select, .modal-body textarea { border-radius:10px; padding:6px; }
.alert { border-radius:12px; font-weight:600; text-align:center; }
</style>
</head>
<body>

<?php include('navbar.php'); ?>

<div class="container mt-4 mb-4">
  <?php echo $booking_msg; ?>

  <div class="header-section">
      <h3><i class="bi bi-house-door-fill"></i> Explore & Book Your Ideal PG or Room</h3>
  </div>

  <div class="filter-bar">
    <div class="row g-2 align-items-center">
      <div class="col-md-3">
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-geo-alt-fill"></i></span>
          <input type="text" id="state" class="form-control filter-input" placeholder="Enter State" value="<?php echo htmlspecialchars($stateFilter); ?>">
        </div>
      </div>
      <div class="col-md-3">
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-building"></i></span>
          <input type="text" id="city" class="form-control filter-input" placeholder="Enter City" value="<?php echo htmlspecialchars($cityFilter); ?>">
        </div>
      </div>
      <div class="col-md-3">
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-door-open"></i></span>
          <select id="type" class="form-select filter-input">
            <option value="">Select Type</option>
            <option value="pg" <?php if($typeFilter=='pg') echo 'selected'; ?>>PG</option>
            <option value="room" <?php if($typeFilter=='room') echo 'selected'; ?>>Room</option>
          </select>
        </div>
      </div>
      <div class="col-md-3 text-center">
        <button id="searchBtn" class="btn btn-primary w-100"><i class="bi bi-search"></i> Search</button>
      </div>
    </div>
  </div>

  <div id="rooms-list">
    <?php while($room = $rooms->fetch_assoc()): ?>
      <?php
        $bookingResult = $conn->query("SELECT * FROM bookings WHERE room_id=".$room['id']." AND user_id=$user_id ORDER BY id DESC LIMIT 1");
        $booking = $bookingResult->fetch_assoc();
        $bookingStatus = $booking['status'] ?? null;
        
        $imagesResult = $conn->query("SELECT * FROM room_images WHERE room_id=".$room['id']);
        $images = [];
        if($imagesResult->num_rows>0){
            while($img = $imagesResult->fetch_assoc()){
                $images[] = $img['image_name'];
            }
        } else {
            $images[] = 'default.jpg';
        }

        $room_amenities = !empty($room['amenities']) ? explode(',', $room['amenities']) : [];
        $hasBooking = in_array($bookingStatus, ['pending','booked','approved']);
      ?>

      <div class="card-room show-card">
        <div class="card-img-left">
          <?php if($bookingStatus=='booked' || $bookingStatus=='approved'): ?>
            <div class="booked-badge">Booking Approved</div>
          <?php elseif($bookingStatus=='pending'): ?>
            <div class="pending-badge">Booking Request Sent</div>
          <?php elseif($bookingStatus=='cancelled'): ?>
            <div class="cancelled-badge">Booking Cancelled</div>
          <?php endif; ?>

          <div id="carousel<?php echo $room['id']; ?>" class="carousel slide h-100" data-bs-ride="carousel">
            <div class="carousel-inner h-100">
              <?php foreach($images as $index => $imgPath): 
                  $imgFull = "../images/room_images/".trim($imgPath);
                  if(!file_exists($imgFull)) $imgFull = "../images/room_images/default.jpg";
              ?>
                <div class="carousel-item <?php if($index==0) echo 'active'; ?> h-100">
                  <img src="<?php echo $imgFull; ?>" class="d-block w-100 h-100" alt="Room Image" style="object-fit:cover;">
                </div>
              <?php endforeach; ?>
            </div>
            <?php if(count($images)>1): ?>
            <button class="carousel-control-prev" type="button" data-bs-target="#carousel<?php echo $room['id']; ?>" data-bs-slide="prev">
              <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carousel<?php echo $room['id']; ?>" data-bs-slide="next">
              <span class="carousel-control-next-icon"></span>
            </button>
            <?php endif; ?>
          </div>
        </div>

        <div class="card-body-room">
          <div>
            <h5><?php echo htmlspecialchars($room['title']); ?> <small style="font-size:0.85rem;color:#0d6efd;">(<?php echo ucfirst($room['room_type']); ?>)</small></h5>
            <p><i class="bi bi-person-badge"></i> Owner: <?php echo htmlspecialchars($room['owner_name']); ?></p>
            <p><i class="bi bi-geo-alt-fill"></i> <?php echo htmlspecialchars($room['state'].', '.$room['city']); ?></p>

            <div>
              <?php foreach($room_amenities as $amenity): 
                      $amenity = trim($amenity);
                      if(isset($amenities_list[$amenity])): ?>
                <span class="amenity-badge">
                  <i class="bi <?php echo match($amenity){
                      'wifi'=>'bi-wifi',
                      'ac'=>'bi-snow',
                      'tv'=>'bi-tv',
                      'food'=>'bi-cup-hot',
                      'water'=>'bi-droplet',
                      'parking'=>'bi-car-front',
                      'security'=>'bi-shield-lock',
                      default=>'bi-check-circle'
                  }; ?>"></i>
                  <?php echo $amenities_list[$amenity]; ?>
                </span>
              <?php endif; endforeach; ?>
            </div>

            <p style="margin-top:5px;"><?php echo htmlspecialchars($room['description'] ?? 'No description available.'); ?></p>
          </div>
        </div>

        <div class="card-actions">
          <div class="card-price">₹<?php echo $room['price']; ?> /month</div>

          <?php if($hasBooking): ?>
            <form method="POST" action="cancel_booking.php">
              <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
              <button class="btn btn-danger btn-sm mt-1" type="submit">Cancel Booking</button>
            </form>
          <?php else: ?>
            <button class="btn btn-warning btn-sm mt-1" data-bs-toggle="modal" data-bs-target="#bookingModal<?php echo $room['id']; ?>">Request Booking</button>
          <?php endif; ?>

          <a href="room_details.php?room_id=<?php echo $room['id']; ?>" class="btn btn-info btn-sm mt-1">View Details</a>
        </div>
      </div>

      <!-- Booking Modal -->
      <div class="modal fade" id="bookingModal<?php echo $room['id']; ?>" tabindex="-1" aria-labelledby="bookingModalLabel<?php echo $room['id']; ?>" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
          <div class="modal-content">
            <form method="POST" action="">
              <div class="modal-header">
                <h5 class="modal-title" id="bookingModalLabel<?php echo $room['id']; ?>">Book: <?php echo htmlspecialchars($room['title']); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <input type="hidden" name="room_id" value="<?php echo $room['id']; ?>">
                <div class="row g-2">
                  <div class="col-md-6"><label>Full Name</label><input type="text" class="form-control" name="full_name" required></div>
                  <div class="col-md-6"><label>Contact Number</label><input type="text" class="form-control" name="contact" required></div>
                  <div class="col-md-6"><label>Email</label><input type="email" class="form-control" name="email" required></div>
                  <div class="col-md-6"><label>Check-in Date</label><input type="date" class="form-control" name="check_in" required></div>
                  <div class="col-md-6"><label>Gender</label>
                    <select class="form-select" name="gender" required>
                      <option value="">Select Gender</option>
                      <option value="male">Male</option>
                      <option value="female">Female</option>
                      <option value="other">Other</option>
                    </select>
                  </div>
                  <div class="col-md-6"><label>Room Type</label>
                    <select class="form-select" name="room_type" required>
                      <option value="pg" <?php if(($room['room_type'] ?? '')=='pg') echo 'selected'; ?>>PG</option>
                      <option value="room" <?php if(($room['room_type'] ?? '')=='room') echo 'selected'; ?>>Room</option>
                    </select>
                  </div>
                  <div class="col-12"><label>Address</label><textarea class="form-control" name="address" rows="2" required></textarea></div>
                </div>
              </div>
              <div class="modal-footer">
                <button type="submit" name="book_room" class="btn btn-primary">Send Booking Request</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              </div>
            </form>
          </div>
        </div>
      </div>

    <?php endwhile; ?>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('searchBtn').addEventListener('click', function(){
    const state = document.getElementById('state').value;
    const city = document.getElementById('city').value;
    const type = document.getElementById('type').value;
    window.location.href = `rooms.php?state=${encodeURIComponent(state)}&city=${encodeURIComponent(city)}&type=${encodeURIComponent(type)}`;
});
</script>
</body>
</html>
