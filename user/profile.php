<?php
session_start();
include('../db_connect.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user = $conn->query("SELECT * FROM users WHERE id=$user_id")->fetch_assoc();

// Profile update
if (isset($_POST['update_profile'])) {
    $name = $conn->real_escape_string($_POST['name'] ?? '');
    $username = $conn->real_escape_string($_POST['username'] ?? '');
    $phone = $conn->real_escape_string($_POST['phone'] ?? '');
    $gender = $conn->real_escape_string($_POST['gender'] ?? '');
    $address = $conn->real_escape_string($_POST['address'] ?? '');

    if (isset($_FILES['profile_img']) && $_FILES['profile_img']['error'] == 0) {
        $img_name = time() . '_' . $_FILES['profile_img']['name'];
        move_uploaded_file($_FILES['profile_img']['tmp_name'], "../images/profiles/$img_name");
        $conn->query("UPDATE users SET profile_img='$img_name' WHERE id=$user_id");
    }

    $conn->query("UPDATE users SET name='$name', username='$username', phone='$phone', gender='$gender', address='$address' WHERE id=$user_id");
    echo "<script>alert('Profile updated successfully!'); window.location='profile.php';</script>";
}

// Change password
if (isset($_POST['change_password'])) {
    $current = $_POST['current_password'] ?? '';
    $new = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (password_verify($current, $user['password'])) {
        if ($new === $confirm) {
            $new_hash = password_hash($new, PASSWORD_DEFAULT);
            $conn->query("UPDATE users SET password='$new_hash' WHERE id=$user_id");
            echo "<script>alert('Password changed successfully!'); window.location='profile.php';</script>";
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
<title>User Profile - Smart PG Finder</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<style>
body {
    background: #f0f2f7;
    font-family: 'Poppins', sans-serif;
}

/* Gradient Profile Card */
.profile-card {
    position: relative;
    border-radius: 20px;
    background: linear-gradient(135deg, #1e3c72, #2a5298, #4e73df, #6a82fb, #8a94ff);
    color: #fff;
    padding: 40px 30px 30px 30px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    transition: transform 0.3s ease;
}
.profile-card:hover {
    transform: translateY(-5px);
}

/* Profile Image */
.profile-img {
    width: 160px;
    height: 160px;
    object-fit: cover;
    border-radius: 50%;
    border: 4px solid #fff;
    margin-bottom: 20px;
    box-shadow: 0 10px 20px rgba(0,0,0,0.3);
}

/* Labels and Info */
.info-label {
    font-weight: 600;
    color: #e2e8f0;
}
.info-value {
    color: #fff;
}

/* Buttons */
.btn {
    border-radius: 50px;
    transition: transform 0.2s;
}
.btn:hover {
    transform: translateY(-2px);
}

/* Form focus */
.form-control:focus {
    border-color: #4e73df;
    box-shadow: 0 0 5px rgba(78,115,223,0.5);
}
</style>
</head>
<body>

<?php include('navbar.php'); ?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="profile-card text-center">

                <!-- Profile Image -->
                <img src="../images/profiles/<?php echo $user['profile_img'] ?? 'default.png'; ?>" alt="Profile" class="profile-img">

                <!-- User Name and Username -->
                <h3><?php echo htmlspecialchars($user['name'] ?? '-'); ?></h3>
                <p class="text-white mb-4">@<?php echo htmlspecialchars($user['username'] ?? '-'); ?></p>

                <!-- User Details -->
                <div class="row text-start mx-3">
                    <div class="col-md-6 mb-2"><i class="bi bi-envelope-fill me-2"></i><span class="info-label">Email:</span> <span class="info-value"><?php echo htmlspecialchars($user['email'] ?? '-'); ?></span></div>
                    <div class="col-md-6 mb-2"><i class="bi bi-telephone-fill me-2"></i><span class="info-label">Phone:</span> <span class="info-value"><?php echo htmlspecialchars($user['phone'] ?? '-'); ?></span></div>
                    <div class="col-md-6 mb-2"><i class="bi bi-gender-trans me-2"></i><span class="info-label">Gender:</span> <span class="info-value"><?php echo htmlspecialchars($user['gender'] ?? '-'); ?></span></div>
                    <div class="col-md-6 mb-2"><i class="bi bi-geo-alt-fill me-2"></i><span class="info-label">Address:</span> <span class="info-value"><?php echo htmlspecialchars($user['address'] ?? '-'); ?></span></div>
                    <div class="col-md-6 mb-2"><i class="bi bi-calendar-check-fill me-2"></i><span class="info-label">Registered:</span> <span class="info-value"><?php echo date("d M, Y", strtotime($user['created_at'] ?? date("Y-m-d"))); ?></span></div>
                </div>

                <!-- Action Buttons -->
                <div class="mt-4 d-flex justify-content-center gap-2">
                    <button class="btn btn-success" data-bs-toggle="collapse" data-bs-target="#editProfile">Edit Profile <i class="bi bi-pencil-square"></i></button>
                    <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#changePasswordModal">Change Password <i class="bi bi-key-fill"></i></button>
                </div>
            </div>

            <!-- Edit Profile Form -->
            <div class="collapse card p-4 mt-4" id="editProfile">
                <form method="post" enctype="multipart/form-data">
                    <div class="mb-3 text-center">
                        <label class="form-label">Change Profile Picture</label>
                        <input type="file" name="profile_img" class="form-control">
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label>Name</label>
                            <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($user['name'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label>Username</label>
                            <input type="text" name="username" class="form-control" value="<?php echo htmlspecialchars($user['username'] ?? ''); ?>" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label>Phone</label>
                            <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                        </div>
                        <div class="col-md-6">
                            <label>Gender</label>
                            <select name="gender" class="form-select">
                                <option value="">Select Gender</option>
                                <option value="Male" <?php if(($user['gender'] ?? '')=='Male') echo 'selected'; ?>>Male</option>
                                <option value="Female" <?php if(($user['gender'] ?? '')=='Female') echo 'selected'; ?>>Female</option>
                                <option value="Other" <?php if(($user['gender'] ?? '')=='Other') echo 'selected'; ?>>Other</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label>Address</label>
                        <input type="text" name="address" class="form-control" value="<?php echo htmlspecialchars($user['address'] ?? ''); ?>">
                    </div>
                    <button type="submit" name="update_profile" class="btn btn-success w-100">Save Changes</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Change Password Modal -->
<div class="modal fade" id="changePasswordModal" tabindex="-1" aria-labelledby="changePasswordLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4">
      <div class="modal-header bg-warning text-dark">
        <h5 class="modal-title" id="changePasswordLabel"><i class="bi bi-key-fill me-2"></i> Change Password</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
