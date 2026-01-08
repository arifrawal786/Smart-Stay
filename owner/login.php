<?php
session_start();
include('../db_connect.php');

$message = "";
$forgot_msg = "";

// Handle login
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM owners WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $owner = $result->fetch_assoc();

        if (password_verify($password, $owner['password'])) {
            $_SESSION['owner_id'] = $owner['id'];
            $_SESSION['owner_name'] = $owner['name'];
            header("Location: dashboard.php");
            exit();
        } else {
            $message = "Invalid password!";
        }
    } else {
        $message = "No account found with this email!";
    }
    $stmt->close();
}

// Handle forgot password
if(isset($_POST['send_reset'])){
    $email = $_POST['reset_email'];

    $stmt = $conn->prepare("SELECT id, name FROM owners WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows === 1){
        $owner = $result->fetch_assoc();
        $owner_id = $owner['id'];
        $token = bin2hex(random_bytes(50));
        $expires = date("Y-m-d H:i:s", strtotime('+1 hour'));

        $stmt2 = $conn->prepare("INSERT INTO password_resets (user_id, token, expires_at) VALUES (?, ?, ?)");
        $stmt2->bind_param("iss", $owner_id, $token, $expires);
        $stmt2->execute();

        $reset_link = "http://localhost/smart_pg/owner/reset_password.php?token=$token";
        $subject = "Password Reset Request";
        $body = "Hi ".$owner['name'].",\nClick the link to reset your password: $reset_link \nExpires in 1 hour.";
        $headers = "From: no-reply@smartpgfinder.com";

        if(mail($email,$subject,$body,$headers)){
            $forgot_msg = "Reset link sent to your email!";
        } else {
            $forgot_msg = "Failed to send email. Contact admin.";
        }
    } else {
        $forgot_msg = "Email not found!";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Owner Login - Smart Stay Finder</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
body {
    font-family:'Poppins',sans-serif;
    min-height: 100vh;
    margin:0;
    background: linear-gradient(-45deg, #1e3c72, #2a5298, #1e3c72, #2a5298);
    background-size: 400% 400%;
    animation: gradientBG 15s ease infinite;
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
}
@keyframes gradientBG {
    0%{background-position:0% 50%;}
    50%{background-position:100% 50%;}
    100%{background-position:0% 50%;}
}

/* Logo & Project Title */
.project-logo {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    margin-bottom: 10px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.4);
    animation: floatLogo 3s ease-in-out infinite;
}

.project-title {
    color: #fff;
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 30px;
    text-shadow: 1px 1px 6px rgba(0,0,0,0.5);
}

/* Login Card */
.login-card {
    width: 100%;
    max-width: 450px;
    border-radius: 15px;
    padding: 30px;
    background: #ffffffee;
    box-shadow: 0 15px 30px rgba(0,0,0,0.3);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.login-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 25px 50px rgba(0,0,0,0.4);
}

/* Form Inputs */
.form-control {
    border-radius: 10px;
    padding: 12px;
    box-shadow: inset 0 1px 3px rgba(0,0,0,0.1);
}

/* Buttons */
.btn-primary {
    border-radius: 10px;
    transition: all 0.3s ease;
}
.btn-primary:hover {
    background: #ffcc00;
    border-color: #ffcc00;
    color: #000;
}

/* Links */
a {text-decoration: none;}
a:hover {text-decoration: underline;}
</style>
</head>

<body>

<!-- Logo & Project Name -->
<div class="text-center mb-4 animate__animated animate__fadeInDown">
    <img src="../images/pg logo.jpg" alt="Smart PG Finder Logo" class="project-logo">
    <div class="project-title">Smart PG Finder</div>
</div>

<!-- Login Card -->
<div class="login-card animate__animated animate__fadeInUp">
    <div class="text-center mb-3">
        <h2 class="fw-bold mb-2">Owner Login</h2>
      
    </div>

    <?php if ($message != ""): ?>
        <div class="alert alert-danger text-center"><?php echo $message; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3 text-start">
            <label class="form-label"><i class="bi bi-envelope"></i> Email</label>
            <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
        </div>

        <div class="mb-3 text-start">
            <label class="form-label"><i class="bi bi-lock"></i> Password</label>
            <input type="password" name="password" class="form-control" placeholder="Enter password" required>
        </div>

        <div class="d-grid gap-2">
            <button type="submit" name="login" class="btn btn-primary btn-lg btn-icon">
                <i class="bi bi-box-arrow-in-right"></i> Login
            </button>
        </div>

        <div class="mt-3 text-center">
            <a href="#" data-bs-toggle="modal" data-bs-target="#forgotModal">
                <i class="bi bi-question-circle"></i> Forgot Password?
            </a>
        </div>

        <p class="mt-3 text-center text-muted">Don’t have an account? 
            <a href="register.php">Register here</a>
        </p>
    </form>
</div>

<!-- Forgot Password Modal -->
<div class="modal fade" id="forgotModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-info text-white">
        <h5 class="modal-title">Forgot Password</h5>
        <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <?php if($forgot_msg != ""): ?>
            <div class="alert alert-info"><?php echo $forgot_msg; ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="mb-3">
                <label>Enter your registered email</label>
                <input type="email" name="reset_email" class="form-control" placeholder="Email" required>
            </div>
            <button type="submit" name="send_reset" class="btn btn-success w-100">
                Send Reset Link
            </button>
        </form>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
