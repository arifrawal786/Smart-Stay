<?php
session_start();
include('../db_connect.php');

$message = "";

if(isset($_POST['send_reset'])){
    $email = $_POST['reset_email'];
    
    // Check if user exists
    $stmt = $conn->prepare("SELECT id, name FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if($result->num_rows === 1){
        $user = $result->fetch_assoc();
        $user_id = $user['id'];
        
        // Generate secure token
        $token = bin2hex(random_bytes(50));
        $expires = date("Y-m-d H:i:s", strtotime('+1 hour'));
        
        // Store token in database
        $stmt2 = $conn->prepare("INSERT INTO password_resets (user_id, token, expires_at) VALUES (?, ?, ?)");
        $stmt2->bind_param("iss", $user_id, $token, $expires);
        $stmt2->execute();
        
        // Send email (PHPMailer recommended; here simple mail)
        $reset_link = "http://localhost/smart_pg/user/reset_password.php?token=$token";
        $subject = "Password Reset Request - Smart PG Finder";
        $body = "Hi ".$user['name'].",\n\nClick the link below to reset your password:\n$reset_link\n\nLink expires in 1 hour.\n\nIf you didn't request this, ignore this email.";
        $headers = "From: no-reply@smartpgfinder.com";
        
        if(mail($email, $subject, $body, $headers)){
            $message = "Reset link sent to your email!";
        } else {
            $message = "Failed to send email. Contact admin.";
        }
    } else {
        $message = "Email not found!";
    }
    
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Forgot Password</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-body">
                    <h3 class="card-title mb-3">Forgot Password</h3>
                    <?php if($message != ""): ?>
                        <div class="alert alert-info"><?php echo $message; ?></div>
                    <?php endif; ?>
                    <form method="post">
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="reset_email" class="form-control" placeholder="Enter your registered email" required>
                        </div>
                        <button type="submit" name="send_reset" class="btn btn-primary w-100">Send Reset Link</button>
                        <a href="login.php" class="btn btn-link mt-2">Back to Login</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
