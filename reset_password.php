<?php
session_start();
include('../db_connect.php');

$message = "";
$show_form = false;

if(isset($_GET['token'])){
    $token = $_GET['token'];
    
    // Check token validity
    $stmt = $conn->prepare("SELECT user_id, expires_at FROM password_resets WHERE token=? LIMIT 1");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if($result->num_rows === 1){
        $row = $result->fetch_assoc();
        if(strtotime($row['expires_at']) >= time()){
            $user_id = $row['user_id'];
            $show_form = true;
        } else {
            $message = "Token expired!";
        }
    } else {
        $message = "Invalid token!";
    }
    
    $stmt->close();
} 

if(isset($_POST['reset_password'])){
    $user_id = $_POST['user_id'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    $stmt = $conn->prepare("UPDATE users SET password=? WHERE id=?");
    $stmt->bind_param("si", $password, $user_id);
    $stmt->execute();
    
    // Delete token after successful reset
    $stmt2 = $conn->prepare("DELETE FROM password_resets WHERE user_id=?");
    $stmt2->bind_param("i", $user_id);
    $stmt2->execute();
    
    $message = "Password reset successful! <a href='login.php'>Login now</a>";
    $show_form = false;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Reset Password</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-body">
                    <h3 class="card-title mb-3">Reset Password</h3>
                    <?php if($message != ""): ?>
                        <div class="alert alert-info"><?php echo $message; ?></div>
                    <?php endif; ?>
                    <?php if($show_form): ?>
                    <form method="post">
                        <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
                        <div class="mb-3">
                            <label>New Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Enter new password" required>
                        </div>
                        <button type="submit" name="reset_password" class="btn btn-success w-100">Reset Password</button>
                    </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
