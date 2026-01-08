<?php
session_start();
include('../db_connect.php');  // Make sure your db_connect.php has correct credentials

$message = "";

if(isset($_POST['login'])){
    $email = trim($_POST['email']);  // remove extra spaces
    $password = $_POST['password'];

    // Fetch admin data
    $stmt = $conn->prepare("SELECT * FROM admins WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows === 1){
        $admin = $result->fetch_assoc();
        // Verify password with hash
        if(password_verify($password, $admin['password'])){
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];
            header("Location: dashboard.php"); // Redirect to dashboard
            exit;
        } else {
            $message = "Incorrect password!";
        }
    } else {
        $message = "Admin not found!";
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login - Smart PG Finder</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<!-- Animate.css -->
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

.form-control {
    border-radius: 10px;
    padding: 12px;
}

.btn-danger {
    border-radius: 10px;
    transition: all 0.3s ease;
}
.btn-danger:hover {
    background: #ffcc00;
    border-color: #ffcc00;
    color: #000;
}

a {text-decoration: none;}
a:hover {text-decoration: underline;}
</style>
</head>

<body>

<!-- Logo & Project Name -->
<div class="text-center mb-4 animate__animated animate__fadeInDown">
    <img src="../images/pg logo.jpg" alt="Smart PG Finder Logo" class="project-logo">
    <div class="project-title">Smart Stay Finder</div>
</div>

<!-- Login Card -->
<div class="login-card animate__animated animate__fadeInUp">
    <div class="text-center mb-3">
        <h2 class="fw-bold mb-2">Admin Login</h2>
    </div>

    <?php if($message != ""): ?>
        <div class="alert alert-danger text-center"><?php echo $message; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label"><i class="bi bi-envelope"></i> Email</label>
            <input type="email" name="email" class="form-control" placeholder="Enter admin email" required>
        </div>

        <div class="mb-3">
            <label class="form-label"><i class="bi bi-lock"></i> Password</label>
            <input type="password" name="password" class="form-control" placeholder="Enter password" required>
        </div>

        <div class="d-grid gap-2">
            <button type="submit" name="login" class="btn btn-danger btn-lg btn-icon">
                <i class="bi bi-shield-lock"></i> Login
            </button>
        </div>

        <p class="mt-3 text-center text-muted">
            <a href="../index.php">&larr; Back to Home</a>
        </p>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
