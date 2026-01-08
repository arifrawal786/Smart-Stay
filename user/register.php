<?php
session_start();
include('../db_connect.php'); // Database connection

$message = "";

// Handle form submission
if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];

    // Basic validation
    if($password !== $cpassword){
        $message = "Passwords do not match!";
    } else {
        // Hash password
        $hashed_pass = password_hash($password, PASSWORD_DEFAULT);

        // Insert into database
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, contact) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $hashed_pass, $contact);

        if($stmt->execute()){
            $message = "Registration successful! <a href='login.php'>Login here</a>";
        } else {
            $message = "Error: Email may already exist.";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register - Smart PG Finder</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
/* Animated gradient background */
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

/* Project logo and title */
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

/* Registration card */
.register-card {
    width: 100%;
    max-width: 450px;
    border-radius: 15px;
    overflow: hidden;
    padding: 30px;
    background: #ffffffee;
    box-shadow: 0 15px 30px rgba(0,0,0,0.3);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.register-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 25px 50px rgba(0,0,0,0.4);
}

/* Inputs */
.form-control {
    border-radius: 10px;
    padding: 12px;
    box-shadow: inset 0 1px 3px rgba(0,0,0,0.1);
}

/* Register button */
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
    <div class="project-title">Smart Stay Finder</div>
</div>

<!-- Registration Card -->
<div class="register-card animate__animated animate__fadeInUp">
    <div class="text-center mb-4">
        <h3 class="fw-bold mb-2">Create your account</h3>
        <p class="text-muted mb-3">Register to find the perfect PG or room</p>
    </div>

    <?php if($message != ""): ?>
        <div class="alert alert-info"><?php echo $message; ?></div>
    <?php endif; ?>

    <form action="" method="post">
        <div class="mb-3 text-start">
            <label class="form-label"><i class="bi bi-person"></i> Name</label>
            <input type="text" name="name" class="form-control" placeholder="Enter full name" required>
        </div>
        <div class="mb-3 text-start">
            <label class="form-label"><i class="bi bi-envelope"></i> Email</label>
            <input type="email" name="email" class="form-control" placeholder="Enter email" required>
        </div>
        <div class="mb-3 text-start">
            <label class="form-label"><i class="bi bi-telephone"></i> Contact</label>
            <input type="text" name="contact" class="form-control" placeholder="Enter contact number" required>
        </div>
        <div class="mb-3 text-start">
            <label class="form-label"><i class="bi bi-lock"></i> Password</label>
            <input type="password" name="password" class="form-control" placeholder="Enter password" required>
        </div>
        <div class="mb-3 text-start">
            <label class="form-label"><i class="bi bi-lock-fill"></i> Confirm Password</label>
            <input type="password" name="cpassword" class="form-control" placeholder="Confirm password" required>
        </div>

        <div class="d-grid gap-2">
            <button type="submit" name="register" class="btn btn-primary btn-lg btn-icon">
                <i class="bi bi-person-plus"></i> Register
            </button>
        </div>

        <p class="mt-3 text-center text-muted">Already have an account? <a href="login.php">Login here</a></p>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
