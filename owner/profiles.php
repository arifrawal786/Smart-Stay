<?php
session_start();
include('../db_connect.php');

// Redirect if owner not logged in
if (!isset($_SESSION['owner_id'])) {
    header("Location: login.php");
    exit;
}

$owner_id = $_SESSION['owner_id'];

// Fetch owner details
$owner = $conn->query("SELECT * FROM owners WHERE id=$owner_id")->fetch_assoc();

// Handle profile update
if (isset($_POST['update_profile'])) {
    $name = $conn->real_escape_string($_POST['name'] ?? '');
    $username = $conn->real_escape_string($_POST['username'] ?? '');
    $pg_name = $conn->real_escape_string($_POST['pg_name'] ?? '');
    $gender = $conn->real_escape_string($_POST['gender'] ?? '');
    $address = $conn->real_escape_string($_POST['address'] ?? '');

    // Handle profile picture upload
    if (isset($_FILES['profile_img']) && $_FILES['profile_img']['error'] == 0) {
        $img_name = time() . '_' . basename($_FILES['profile_img']['name']);
        $target = "../images/owners/" . $img_name;
        move_uploaded_file($_FILES['profile_img']['tmp_name'], $target);
        $conn->query("UPDATE owners SET profile_img='$img_name' WHERE id=$owner_id");
    }

    // Update other profile details
    $conn->query("UPDATE owners SET name='$name', username='$username', pg_name='$pg_name', gender='$gender', address='$address' WHERE id=$owner_id");

    echo "<script>alert('Profile updated successfully!'); window.location='profiles.php';</script>";
}

// Handle password change
if (isset($_POST['change_password'])) {
    $current = $_POST['current_password'] ?? '';
    $new = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (password_verify($current, $owner['password'])) {
        if ($new === $confirm) {
            $new_hash = password_hash($new, PASSWORD_DEFAULT);
            $conn->query("UPDATE owners SET password='$new_hash' WHERE id=$owner_id");
            echo "<script>alert('Password changed successfully!'); window.location='profiles.php';</script>";
        } else {
            $error_msg = "New password and confirm password do not match!";
        }
    } else {
        $error_msg = "Current password is incorrect!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Owner Profile - Smart PG Finder</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
body { font-family: 'Poppins', sans-serif; background: linear-gradient(135deg,#1e3c72,#2a5298); min-height: 100vh; color: #333; }
.navbar { background: linear-gradient(90deg,#0f2027,#203a43,#2c5364); box-shadow: 0 4px 15px rgba(0,0,0,0.2); }
.nav-link.active { color: #ffcc00 !important; font-weight: 600; }
.logo-img { transition: transform 0.3s ease; }
.logo-img:hover { transform: scale(1.2) rotate(-5deg); }
.section-title { color: #fff; font-weight: 700; margin-bottom: 30px; text-align:center; }
.card-profile { border-radius: 20px; background: #fff; box-shadow: 0 10px 25px rgba(0,0,0,0.2); transition: transform 0.3s, box-shadow 0.3s; }
.card-profile:hover { transform: translateY(-5px); }
.profile-img { width: 150px; height: 150px; object-fit: cover; border-radius: 50%; border: 5px solid #fff; box-shadow: 0 5px 20px rgba(0,0,0,0.3); transition: transform 0.3s; }
.profile-img:hover { transform: scale(1.05); }
.info-label { font-weight: 600; color: #1e3c72; }
.btn-primary { background: linear-gradient(90deg,#1e3c72,#2a5298); border:none; transition: 0.3s; }
.btn-primary:hover { background: linear-gradient(90deg,#2a5298,#1e3c72); }
.btn-warning { background: linear-gradient(90deg,#ffb347,#ffcc33); border:none; color:#fff; }
.btn-success, .btn-danger { border-radius: 10px; }
.modal-content { border-radius: 20px; }
.form-control, .form-select { border-radius: 10px; }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="../index.php">
      <img src="../images/pg logo.jpg" alt="Logo" class="rounded-circle logo-img me-2" width="40" height="40">
      Smart PG Finder
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link active" href="profiles.php">Profile</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Profile Section -->
<div class="container my-5">
    <h3 class="section-title">Owner Profile</h3>

    <div class="row justify-content-center">
        <div class="col-md-4 text-center mb-4">
            <img src="../images/owners/<?php echo !empty($owner['profile_img']) ? $owner['profile_img'] : 'default.png'; ?>" 
                 alt="Profile" class="profile-img mb-3">
            <button class="btn btn-primary btn-sm w-100" data-bs-toggle="collapse" data-bs-target="#editProfile">
                <i class="bi bi-pencil-square"></i> Edit Profile
            </button>
            <button class="btn btn-warning btn-sm w-100 mt-2" data-bs-toggle="modal" data-bs-target="#passwordModal">
                <i class="bi bi-key-fill"></i> Change Password
            </button>
        </div>

        <div class="col-md-8">
            <!-- Edit Profile Form -->
            <div class="collapse card-profile p-4 mb-4" id="editProfile">
                <form method="post" enctype="multipart/form-data">
                    <div class="mb-3 text-center">
                        <label class="form-label">Change Profile Picture</label>
                        <!-- Accept only images and allow mobile gallery/camera -->
                        <input type="file" name="profile_img" class="form-control" accept="image/*" capture="environment">
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label>Name</label>
                            <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($owner['name'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label>Username</label>
                            <input type="text" name="username" class="form-control" value="<?php echo htmlspecialchars($owner['username'] ?? ''); ?>" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label>PG/Room Name</label>
                            <input type="text" name="pg_name" class="form-control" value="<?php echo htmlspecialchars($owner['pg_name'] ?? ''); ?>">
                        </div>
                        <div class="col-md-6">
                            <label>Gender</label>
                            <select name="gender" class="form-select">
                                <option value="">Select Gender</option>
                                <option value="Male" <?php if(($owner['gender'] ?? '')=='Male') echo 'selected'; ?>>Male</option>
                                <option value="Female" <?php if(($owner['gender'] ?? '')=='Female') echo 'selected'; ?>>Female</option>
                                <option value="Other" <?php if(($owner['gender'] ?? '')=='Other') echo 'selected'; ?>>Other</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label>Address</label>
                        <input type="text" name="address" class="form-control" value="<?php echo htmlspecialchars($owner['address'] ?? ''); ?>">
                    </div>
                    <button type="submit" name="update_profile" class="btn btn-success w-100">Save Changes</button>
                </form>
            </div>

            <!-- Profile Info Card -->
            <div class="card-profile p-4">
                <div class="row mb-2">
                    <div class="col-md-6"><i class="bi bi-person-fill me-2"></i><span class="info-label">Name:</span> <?php echo htmlspecialchars($owner['name'] ?? '-'); ?></div>
                    <div class="col-md-6"><i class="bi bi-person-badge-fill me-2"></i><span class="info-label">Username:</span> <?php echo htmlspecialchars($owner['username'] ?? '-'); ?></div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-6"><i class="bi bi-house-door-fill me-2"></i><span class="info-label">PG Name:</span> <?php echo htmlspecialchars($owner['pg_name'] ?? '-'); ?></div>
                    <div class="col-md-6"><i class="bi bi-gender-trans me-2"></i><span class="info-label">Gender:</span> <?php echo htmlspecialchars($owner['gender'] ?? '-'); ?></div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-6"><i class="bi bi-envelope-fill me-2"></i><span class="info-label">Email:</span> <?php echo htmlspecialchars($owner['email'] ?? '-'); ?></div>
                    <div class="col-md-6"><i class="bi bi-geo-alt-fill me-2"></i><span class="info-label">Address:</span> <?php echo htmlspecialchars($owner['address'] ?? '-'); ?></div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-6"><i class="bi bi-calendar-check-fill me-2"></i><span class="info-label">Registered On:</span> <?php echo date("d M, Y", strtotime($owner['created_at'] ?? date("Y-m-d"))); ?></div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Password Change Modal -->
<div class="modal fade" id="passwordModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content p-3">
      <div class="modal-header border-0">
        <h5 class="modal-title">Change Password</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <?php if(isset($error_msg)) echo "<div class='alert alert-danger'>$error_msg</div>"; ?>
        <form method="post">
            <div class="mb-3">
                <label>Current Password</label>
                <input type="password" name="current_password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>New Password</label>
                <input type="password" name="new_password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Confirm New Password</label>
                <input type="password" name="confirm_password" class="form-control" required>
            </div>
            <button type="submit" name="change_password" class="btn btn-danger w-100">Update Password</button>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
