<?php
session_start();
include('../db_connect.php');

if(!isset($_SESSION['owner_id'])){
    header("Location: login.php");
    exit;
}

$owner_id = $_SESSION['owner_id'];
$owner_name = $_SESSION['owner_name'] ?? 'Owner';
$message = "";

// Redirect if no room id
if(!isset($_GET['edit'])) {
    header("Location: add_room.php");
    exit;
}

$room_id = intval($_GET['edit']);
$room_query = $conn->query("SELECT * FROM rooms WHERE id=$room_id AND owner_id=$owner_id");
if($room_query->num_rows == 0){
    header("Location: add_room.php");
    exit;
}
$room = $room_query->fetch_assoc();

// Define amenities including Food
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

// Delete image if requested
if(isset($_GET['delete_img'])){
    $img_id = intval($_GET['delete_img']);
    $img_data = $conn->query("SELECT image_name FROM room_images WHERE id=$img_id AND room_id=$room_id")->fetch_assoc();
    if($img_data){
        $img_path = "../images/room_images/".$img_data['image_name'];
        if(file_exists($img_path)) unlink($img_path);
        $conn->query("DELETE FROM room_images WHERE id=$img_id");
        header("Location: edit_room.php?edit=$room_id");
        exit;
    }
}

// Handle update
if(isset($_POST['update_room'])){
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

    $conn->query("UPDATE rooms SET title='$title', room_type='$room_type', country='$country', state='$state', district='$district', city='$city', area='$area', price=$price, description='$description', amenities='$amenities' WHERE id=$room_id AND owner_id=$owner_id");

    // Handle new images upload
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

    $message = "Room updated successfully!";
    $room = $conn->query("SELECT * FROM rooms WHERE id=$room_id")->fetch_assoc();
}

// Fetch room images
$images = $conn->query("SELECT * FROM room_images WHERE room_id=$room_id");
$room_amenities = explode(',', $room['amenities']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Room - Owner Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
body { font-family:'Poppins',sans-serif; background:#f4f7fb; }
.section-title { font-weight:700; margin-bottom:20px; color:#1e3c72; text-align:center; }
.form-control, .form-select, textarea { border-radius:10px; }
.amenity-checkbox label { margin-right:15px; }
.room-card { background:#fff; border-radius:15px; overflow:hidden; box-shadow:0 4px 15px rgba(0,0,0,0.1); padding:20px; transition: transform 0.3s ease, box-shadow 0.3s ease; }
.room-card:hover { transform: translateY(-8px); box-shadow:0 12px 30px rgba(0,0,0,0.2); }
.carousel-inner img { height:180px; object-fit:cover; border-radius:10px; }
#preview { display:flex; flex-wrap:wrap; gap:5px; margin-top:10px; }
#preview img { border-radius:5px; border:1px solid #ddd; width:80px; height:80px; object-fit:cover; }
.drag-drop { border:2px dashed #1e3c72; border-radius:10px; padding:20px; text-align:center; cursor:pointer; transition:0.3s; }
.drag-drop.dragover { background: #e8f0fe; }
.image-wrapper { position: relative; display:inline-block; margin-right:5px; margin-bottom:5px; }
.delete-img { position:absolute; top:2px; right:2px; background:rgba(255,0,0,0.8); color:#fff; border:none; border-radius:50%; width:20px; height:20px; font-size:12px; cursor:pointer; }
</style>
</head>
<body>
<?php include('navbars.php'); ?>

<div class="container mt-5">
<h3 class="section-title">Edit Room</h3>
<?php if($message): ?><div class="alert alert-success"><?php echo $message; ?></div><?php endif; ?>

<div class="room-card">
<form method="post" enctype="multipart/form-data">
    <div class="row g-3">
        <div class="col-md-6"><input type="text" name="title" class="form-control" placeholder="Room Title" value="<?php echo htmlspecialchars($room['title']); ?>" required></div>
        <div class="col-md-6">
            <select name="room_type" class="form-select" required>
                <option value="">Select Room Type</option>
                <option value="PG" <?php if($room['room_type']=='PG') echo 'selected'; ?>>PG</option>
                <option value="Room" <?php if($room['room_type']=='Room') echo 'selected'; ?>>Room</option>
            </select>
        </div>
        <div class="col-md-3"><input type="text" name="country" class="form-control" placeholder="Country" value="<?php echo htmlspecialchars($room['country']); ?>" required></div>
        <div class="col-md-3"><input type="text" name="state" class="form-control" placeholder="State" value="<?php echo htmlspecialchars($room['state']); ?>" required></div>
        <div class="col-md-3"><input type="text" name="district" class="form-control" placeholder="District" value="<?php echo htmlspecialchars($room['district']); ?>" required></div>
        <div class="col-md-3"><input type="text" name="city" class="form-control" placeholder="City" value="<?php echo htmlspecialchars($room['city']); ?>" required></div>
        <div class="col-md-4"><input type="text" name="area" class="form-control" placeholder="Area" value="<?php echo htmlspecialchars($room['area']); ?>" required></div>
        <div class="col-md-4"><input type="number" name="price" class="form-control" placeholder="Price" value="<?php echo $room['price']; ?>" required></div>
        <div class="col-md-4">
            <div class="drag-drop" id="drag-drop">Drag & Drop Images or Click to Select</div>
            <input type="file" name="images[]" id="image-input" multiple hidden>
        </div>
        <div class="col-12" id="preview"></div>
        <div class="col-12"><textarea name="description" class="form-control" placeholder="Description"><?php echo htmlspecialchars($room['description']); ?></textarea></div>

        <div class="col-12 amenity-checkbox">
            <label><strong>Amenities:</strong></label><br>
            <?php foreach($amenities_list as $key => $value): ?>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" name="amenities[]" value="<?php echo $key; ?>" id="amenity_<?php echo $key; ?>" <?php if(in_array($key,$room_amenities)) echo 'checked'; ?>>
                    <label class="form-check-label" for="amenity_<?php echo $key; ?>"><?php echo $value; ?></label>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="col-12"><button type="submit" name="update_room" class="btn btn-success w-100"><i class="bi bi-save"></i> Save Changes</button></div>
    </div>
</form>

<h5 class="mt-4">Existing Images</h5>
<div class="mb-3">
<?php if($images->num_rows>0): while($img=$images->fetch_assoc()): ?>
    <div class="image-wrapper">
        <img src="../images/room_images/<?php echo $img['image_name']; ?>" class="img-fluid rounded" alt="Room Image" width="100">
        <a href="edit_room.php?edit=<?php echo $room_id; ?>&delete_img=<?php echo $img['id']; ?>" class="delete-img" onclick="return confirm('Delete this image?')">&times;</a>
    </div>
<?php endwhile; else: ?>
<p class="text-muted">No images uploaded yet.</p>
<?php endif; ?>
</div>

<a href="add_room.php" class="btn btn-secondary mt-3"><i class="bi bi-arrow-left"></i> Back to My Rooms</a>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
const dragDrop = document.getElementById('drag-drop');
const imageInput = document.getElementById('image-input');
const preview = document.getElementById('preview');

dragDrop.addEventListener('click', () => imageInput.click());

dragDrop.addEventListener('dragover', e => {
    e.preventDefault();
    dragDrop.classList.add('dragover');
});
dragDrop.addEventListener('dragleave', e => {
    dragDrop.classList.remove('dragover');
});
dragDrop.addEventListener('drop', e => {
    e.preventDefault();
    dragDrop.classList.remove('dragover');
    imageInput.files = e.dataTransfer.files;
    showPreview(e.dataTransfer.files);
});

imageInput.addEventListener('change', e => {
    showPreview(e.target.files);
});

function showPreview(files){
    preview.innerHTML = '';
    Array.from(files).forEach(file => {
        const reader = new FileReader();
        reader.onload = e => {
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
