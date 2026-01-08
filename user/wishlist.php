<?php
session_start();
include('../db_connect.php');

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Handle removing from wishlist
if(isset($_GET['remove'])){
    $room_id = intval($_GET['remove']);
    $conn->query("DELETE FROM wishlist WHERE user_id=$user_id AND room_id=$room_id");
    header("Location: wishlist.php");
    exit;
}

// Fetch wishlist data (rooms joined with wishlist)
$sql = "SELECT r.*, w.id AS wishlist_id 
        FROM rooms r 
        JOIN wishlist w ON r.id = w.room_id 
        WHERE w.user_id=$user_id 
        ORDER BY w.id DESC";
$wishlist = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Wishlist | Smart PG Finder</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Poppins', sans-serif;
    background: #f4f6fa;
    color: #333;
}
h3 {
    font-weight: 700;
    color: #0d6efd;
    text-align: center;
    margin-bottom: 40px;
}

/* Card Styles */
.card-room {
    background:#fff;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 6px 20px rgba(0,0,0,0.1);
    transition: transform 0.4s, box-shadow 0.4s;
    display: flex;
    flex-direction: column;
    height: 100%;
}
.card-room:hover {
    transform: translateY(-5px);
    box-shadow: 0 14px 28px rgba(0,0,0,0.18);
}

.card-img-top {
    width: 100%;
    height: 220px;
    object-fit: cover;
    transition: transform 0.4s;
}
.card-img-top:hover {
    transform: scale(1.08);
}

.card-body-room {
    padding: 15px 18px;
}
.card-body-room h5 {
    font-weight:700;
    color:#1e3c72;
    margin-bottom:8px;
    font-size:1.05rem;
}
.card-body-room p {
    margin:4px 0;
    font-size:0.88rem;
    color:#555;
}
.amenity-badge {
    display:inline-block;
    background:#e8f0fe;
    color:#1e3c72;
    padding:4px 8px;
    border-radius:12px;
    margin:3px 3px 3px 0;
    font-size:11px;
    font-weight:500;
}
.amenity-badge i {
    margin-right:4px;
    font-size:0.85rem;
}

.card-actions {
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:10px 15px;
    background:#f8f9fa;
    border-top:1px solid #e0e0e0;
    flex-wrap: wrap;
    gap:6px;
}
.card-price {
    background:linear-gradient(45deg,#ff5722,#ff8a50);
    color:#fff;
    padding:6px 12px;
    border-radius:10px;
    font-weight:700;
    font-size:1rem;
    text-align:center;
}

.btn-sm {
    font-size:0.78rem;
    padding:5px 8px;
    border-radius:8px;
    transition: all 0.3s;
}

/* Empty state */
.empty-state {
    text-align:center;
    margin-top:120px;
    color:#777;
}
.empty-state i {
    font-size:3.5rem;
    color:#dc3545;
}
.empty-state p {
    margin-top:18px;
    font-size:1.1rem;
}
.empty-state a {
    margin-top:10px;
}
</style>
</head>
<body>

<?php include('navbar.php'); ?>

<div class="container mt-4">
  <h3>My Wishlist</h3>

  <div class="row g-4">
    <?php if($wishlist->num_rows > 0): ?>
      <?php while($room = $wishlist->fetch_assoc()): ?>
        <?php
          // Fetch the first uploaded image for each room from room_images table
          $imgQuery = $conn->query("SELECT image_name FROM room_images WHERE room_id=".$room['id']." LIMIT 1");
          if($imgQuery && $imgQuery->num_rows > 0){
              $imgData = $imgQuery->fetch_assoc();
              $imagePath = "../images/room_images/" . $imgData['image_name'];
          } else {
              $imagePath = "../images/room_images/default.jpg";
          }

          // Fetch amenities (stored as comma separated values)
          $amenities = [];
          if (!empty($room['amenities'])) {
              $amenities = explode(',', $room['amenities']);
          }

          // Define amenity icons
          $amenityIcons = [
              'wifi' => 'bi-wifi',
              'ac' => 'bi-thermometer-half',
              'parking' => 'bi-car-front',
              'water' => 'bi-droplet',
              'security' => 'bi-shield-lock',
              'led' => 'bi-tv',
              'furnished room' => 'bi-house-check',
              'food' => 'bi-cup-hot'
          ];
        ?>
        <div class="col-12 col-md-6 col-lg-4">
          <div class="card-room">
            <!-- Image -->
            <img src="<?php echo htmlspecialchars($imagePath); ?>" class="card-img-top" alt="Room Image">

            <!-- Details -->
            <div class="card-body-room">
              <h5><?php echo htmlspecialchars($room['title']); ?> (<?php echo ucfirst($room['room_type'] ?? 'PG'); ?>)</h5>
              <p><i class="bi bi-geo-alt-fill"></i> <?php echo htmlspecialchars($room['location']); ?></p>
              <div>
                <?php if(!empty($amenities)): ?>
                    <?php foreach($amenities as $a): 
                        $a = strtolower(trim($a));
                        $icon = isset($amenityIcons[$a]) ? $amenityIcons[$a] : 'bi-check-circle';
                    ?>
                        <span class="amenity-badge">
                            <i class="bi <?php echo $icon; ?>"></i>
                            <?php echo ucfirst($a); ?>
                        </span>
                    <?php endforeach; ?>
                <?php endif; ?>
              </div>
            </div>

            <!-- Price & Buttons -->
            <div class="card-actions">
              <div class="card-price">₹<?php echo $room['price']; ?> /month</div>
              <a href="room_details.php?room_id=<?php echo $room['id']; ?>" class="btn btn-primary btn-sm">
                <i class="bi bi-eye"></i> View
              </a>
              <a href="wishlist.php?remove=<?php echo $room['id']; ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Remove this room from wishlist?');">
                <i class="bi bi-trash"></i> Remove
              </a>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <div class="empty-state col-12">
        <i class="bi bi-heartbreak"></i>
        <p>Your wishlist is empty.<br><a href='rooms.php' class='btn btn-primary mt-2'>Explore Rooms</a></p>
      </div>
    <?php endif; ?>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
