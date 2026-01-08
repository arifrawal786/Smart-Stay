<?php
session_start();
include('../db_connect.php');

if(!isset($_SESSION['owner_id'])){
    header("Location: login.php");
    exit;
}

$owner_id = $_SESSION['owner_id'];
$message = "";

// Define available amenities
$amenities_list = [
    "wifi" => "WiFi",
    "ac" => "AC",
    "parking" => "Parking",
    "hot_cold_water" => "Hot/Cold Water",
    "security" => "Security",
    "led" => "LED",
    "furnished" => "Furnished",
    "food" => "Food"
];

// Add Room
if(isset($_POST['add_room'])){
    $title = $conn->real_escape_string($_POST['title']);
    $room_type = $conn->real_escape_string($_POST['room_type']);
    $country = $conn->real_escape_string($_POST['country']);
    $state = $conn->real_escape_string($_POST['state']);
    $district = $conn->real_escape_string($_POST['district']);
    $city = $conn->real_escape_string($_POST['city']);
    $area = $conn->real_escape_string($_POST['area']);
    $price = floatval($_POST['price']);
    $description = $conn->real_escape_string($_POST['description']);

    $selected_amenities = $_POST['amenities'] ?? [];
    $amenities = implode(',', $selected_amenities);

    $conn->query("INSERT INTO rooms(owner_id, title, room_type, country, state, district, city, area, price, description, amenities, created_at) 
                  VALUES($owner_id, '$title', '$room_type', '$country', '$state', '$district', '$city', '$area', $price, '$description', '$amenities', NOW())");
    $room_id = $conn->insert_id;

    // Handle multiple images upload
    if(isset($_FILES['images'])){
        foreach($_FILES['images']['tmp_name'] as $index => $tmp_name){
            if($_FILES['images']['error'][$index] == 0){
                $ext = pathinfo($_FILES['images']['name'][$index], PATHINFO_EXTENSION);
                $image_name = time()."_".$owner_id."_".$index.".".$ext;
                move_uploaded_file($tmp_name, "../images/room_images/".$image_name);
                $conn->query("INSERT INTO room_images(room_id, image_name) VALUES($room_id, '$image_name')");
            }
        }
    }

    $message = "Room added successfully!";
}

// Delete Room
if(isset($_GET['delete'])){
    $room_id = intval($_GET['delete']);
    $conn->query("DELETE FROM rooms WHERE id=$room_id AND owner_id=$owner_id");
    $conn->query("DELETE FROM room_images WHERE room_id=$room_id");
    header("Location: add_room.php");
    exit;
}

// Fetch rooms with images
$rooms = $conn->query("SELECT * FROM rooms WHERE owner_id=$owner_id ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Rooms - Owner Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
body { font-family:'Poppins',sans-serif; background:#f4f7fb; }
.section-title { font-weight:700; margin-bottom:20px; color:#1e3c72; text-align:center; }

/* Form styles */
.form-control, .form-select, textarea { border-radius:10px; }

/* Drag & Drop */
.drag-drop { border:2px dashed #1e3c72; border-radius:10px; padding:20px; text-align:center; cursor:pointer; transition:0.3s; margin-bottom:10px; }
.drag-drop.dragover { background: #e8f0fe; }
#preview { display:flex; flex-wrap:wrap; gap:10px; margin-top:10px; }
#preview img { width:80px; height:80px; object-fit:cover; border:1px solid #ddd; border-radius:5px; }

/* Room card */
.room-card { background:#fff; border-radius:15px; overflow:hidden; box-shadow:0 4px 15px rgba(0,0,0,0.1); transition: transform 0.3s ease, box-shadow 0.3s ease; }
.room-card:hover { transform: translateY(-10px); box-shadow:0 12px 30px rgba(0,0,0,0.25); }
.room-price { position:absolute; top:10px; right:10px; background:#28a745; color:#fff; padding:5px 10px; border-radius:5px; font-weight:600; font-size:0.85rem; }
.badge-room-type { position:absolute; top:10px; left:10px; background:#1e3c72; color:#fff; padding:5px 10px; border-radius:5px; font-size:0.8rem; font-weight:600; }
.card-buttons a { font-size:0.85rem; }

/* Carousel images */
.carousel-inner img { height:220px; object-fit:cover; border-radius:10px; }

/* Amenities icons */
.amenity-icon { display:inline-flex; align-items:center; gap:5px; margin-right:8px; font-size:0.85rem; background:#e8f0fe; padding:4px 8px; border-radius:10px; color:#1e3c72; }
.amenity-icon i { font-size:1rem; color:#1e3c72; }

/* Custom checkbox for amenities */
.amenity-checkbox label { margin-right:15px; }

/* Room card hover effect */
.room-card:hover .room-price { background:#1e3c72; }

@media(max-width:767px){ .carousel-inner img { height:180px; } }
</style>
</head>
<body>
<?php include('navbars.php'); ?>

<div class="container mt-5">
<h3 class="section-title">Add New Room</h3>
<?php if($message): ?><div class="alert alert-success"><?php echo $message; ?></div><?php endif; ?>

<form method="post" enctype="multipart/form-data" class="mb-5">
    <div class="row g-3">
        <div class="col-md-6"><input type="text" name="title" class="form-control" placeholder="Room Title" required></div>
        <div class="col-md-6">
            <select name="room_type" class="form-select" required>
                <option value="">Select Room Type</option>
                <option value="PG">PG</option>
                <option value="Room">Room</option>
            </select>
        </div>
        <div class="col-md-3"><input type="text" name="country" class="form-control" placeholder="Country" required></div>
        <div class="col-md-3"><input type="text" name="state" class="form-control" placeholder="State" required></div>
        <div class="col-md-3"><input type="text" name="district" class="form-control" placeholder="District" required></div>
        <div class="col-md-3"><input type="text" name="city" class="form-control" placeholder="City" required></div>
        <div class="col-md-4"><input type="text" name="area" class="form-control" placeholder="Area" required></div>
        <div class="col-md-4"><input type="number" name="price" class="form-control" placeholder="Price" required></div>
        <div class="col-md-4">
            <div class="drag-drop" id="drag-drop">Drag & Drop Images Here or Click to Select</div>
            <input type="file" name="images[]" id="image-input" multiple hidden>
        </div>
        <div class="col-md-12" id="preview"></div>
        <div class="col-md-12"><textarea name="description" class="form-control" placeholder="Description"></textarea></div>

        <div class="col-md-12 amenity-checkbox">
            <label><strong>Amenities:</strong></label><br>
            <?php foreach($amenities_list as $key => $value): ?>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" name="amenities[]" value="<?php echo $key; ?>" id="amenity_<?php echo $key; ?>">
                    <label class="form-check-label" for="amenity_<?php echo $key; ?>"><?php echo $value; ?></label>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="col-12"><button type="submit" name="add_room" class="btn btn-primary w-100"><i class="bi bi-plus-circle"></i> Add Room</button></div>
    </div>
</form>

<h3 class="section-title">My Rooms</h3>
<div class="row g-4">
<?php if($rooms->num_rows>0): ?>
<?php while($room=$rooms->fetch_assoc()):
$images = $conn->query("SELECT * FROM room_images WHERE room_id=".$room['id']);
$room_amenities = explode(',', $room['amenities']);
?>
<div class="col-md-4">
    <div class="room-card position-relative">
        <!-- Carousel for multiple images -->
        <div id="carousel<?php echo $room['id']; ?>" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <?php 
            if($images->num_rows>0):
                $first=true;
                while($img=$images->fetch_assoc()): ?>
                <div class="carousel-item <?php if($first){echo 'active'; $first=false;} ?>">
                  <img src="../images/room_images/<?php echo $img['image_name']; ?>" class="d-block w-100" alt="Room Image">
                </div>
            <?php endwhile; 
            else: ?>
                <div class="carousel-item active"><img src="../images/room_images/default.jpg" class="d-block w-100" alt="Room Image"></div>
            <?php endif; ?>
          </div>
          <?php if($images->num_rows>1): ?>
          <button class="carousel-control-prev" type="button" data-bs-target="#carousel<?php echo $room['id']; ?>" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#carousel<?php echo $room['id']; ?>" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
          </button>
          <?php endif; ?>
        </div>

        <div class="badge-room-type"><?php echo htmlspecialchars($room['room_type']); ?></div>
        <div class="room-price">₹<?php echo $room['price']; ?></div>

        <div class="p-3">
            <h5><?php echo htmlspecialchars($room['title']); ?></h5>
            <p style="font-size:0.85rem; color:#555;"><?php echo htmlspecialchars($room['area']); ?> | <?php echo htmlspecialchars($room['city']); ?>, <?php echo htmlspecialchars($room['district']); ?></p>
            <p style="font-size:0.85rem; color:#555;"><?php echo htmlspecialchars($room['description']); ?></p>
            
            <p style="font-size:0.85rem; color:#555;"><strong>Amenities:</strong>
                <?php foreach($room_amenities as $amenity): 
                    if(isset($amenities_list[$amenity])):
                        $icon = match($amenity){
                            'wifi' => 'bi-wifi',
                            'ac' => 'bi-snow',
                            'parking' => 'bi-car-front',
                            'hot_cold_water' => 'bi-droplet',
                            'security' => 'bi-shield-lock',
                            'led' => 'bi-lightbulb',
                            'furnished' => 'bi-house-door',
                            'food' => 'bi-basket',
                            default => 'bi-check-circle'
                        };
                ?>
                    <span class="amenity-icon"><i class="bi <?php echo $icon; ?>"></i> <?php echo $amenities_list[$amenity]; ?></span>
                <?php endif; endforeach; ?>
            </p>

            <div class="d-flex justify-content-between mt-2 card-buttons">
                <a href="edit_room.php?edit=<?php echo $room['id']; ?>" class="btn btn-primary btn-sm"><i class="bi bi-pencil-square"></i> Edit</a>
                <a href="add_room.php?delete=<?php echo $room['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?');"><i class="bi bi-trash"></i> Delete</a>
            </div>
        </div>
    </div>
</div>
<?php endwhile; ?>
<?php else: ?>
<p class="text-center">No rooms uploaded yet.</p>
<?php endif; ?>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Drag & Drop Image Upload
const dragDrop = document.getElementById('drag-drop');
const imageInput = document.getElementById('image-input');
const preview = document.getElementById('preview');

dragDrop.addEventListener('click', ()=> imageInput.click());
dragDrop.addEventListener('dragover', (e)=> { e.preventDefault(); dragDrop.classList.add('dragover'); });
dragDrop.addEventListener('dragleave', ()=> dragDrop.classList.remove('dragover'));
dragDrop.addEventListener('drop', (e)=> {
    e.preventDefault(); dragDrop.classList.remove('dragover');
    const files = e.dataTransfer.files;
    imageInput.files = files;
    showPreview(files);
});

imageInput.addEventListener('change', ()=> showPreview(imageInput.files));

function showPreview(files){
    preview.innerHTML = '';
    Array.from(files).forEach(file => {
        const reader = new FileReader();
        reader.onload = function(e){
            const img = document.createElement('img');
            img.src = e.target.result;
            preview.appendChild(img);
        }
        reader.readAsDataURL(file);
    });
}
</script>
</body>
</html>
