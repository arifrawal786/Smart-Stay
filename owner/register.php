<?php
session_start();
include('../db_connect.php');

$message = "";

if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];
    $pg_name = $_POST['pg_name'];
    $location = $_POST['location'];
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];

    if($password !== $cpassword){
        $message = "Passwords do not match!";
    } else {
        $hashed_pass = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO owners (name, email, contact, pg_name, location, password) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $name, $email, $contact, $pg_name, $location, $hashed_pass);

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
<title>Owner Registration - Smart PG Finder</title>

<!-- Bootstrap & Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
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
@keyframes floatLogo {
    0%, 100% {transform: translateY(0);}
    50% {transform: translateY(-10px);}
}
.project-title {
    color: #fff;
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 30px;
    text-shadow: 1px 1px 6px rgba(0,0,0,0.5);
}

.register-card {
    width: 100%;
    max-width: 500px;
    border-radius: 15px;
    padding: 30px;
    background: #ffffffee;
    box-shadow: 0 15px 30px rgba(0,0,0,0.3);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.register-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 25px 50px rgba(0,0,0,0.4);
}

.form-control {
    border-radius: 10px;
    padding: 12px;
}

.btn-primary {
    border-radius: 10px;
    transition: all 0.3s ease;
}
.btn-primary:hover {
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

<!-- Registration Card -->
<div class="register-card animate__animated animate__fadeInUp">
    <div class="text-center mb-3">
        <h2 class="fw-bold mb-2">Owner Registration</h2>
        <p class="text-muted mb-3">Register your PG or Room for Rent</p>
    </div>

    <?php if($message != ""): ?>
        <div class="alert alert-info"><?php echo $message; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label"><i class="bi bi-person"></i> Name</label>
            <input type="text" name="name" class="form-control" placeholder="Enter full name" required>
        </div>

        <div class="mb-3">
            <label class="form-label"><i class="bi bi-envelope"></i> Email</label>
            <input type="email" name="email" class="form-control" placeholder="Enter email address" required>
        </div>

        <div class="mb-3">
            <label class="form-label"><i class="bi bi-telephone"></i> Contact</label>
            <input type="text" name="contact" class="form-control" placeholder="Enter contact number" required>
        </div>

        <div class="mb-3">
            <label class="form-label"><i class="bi bi-building"></i> PG/Hostel Name</label>
            <input type="text" name="pg_name" class="form-control" placeholder="Enter PG or hostel name" required>
        </div>

        <div class="mb-3">
            <label class="form-label"><i class="bi bi-geo-alt"></i> Location</label>
            <input type="text" name="location" class="form-control" placeholder="Enter location" required>
        </div>

        <div class="mb-3">
            <label class="form-label"><i class="bi bi-lock"></i> Password</label>
            <input type="password" name="password" class="form-control" placeholder="Enter password" required>
        </div>

        <div class="mb-3">
            <label class="form-label"><i class="bi bi-lock-fill"></i> Confirm Password</label>
            <input type="password" name="cpassword" class="form-control" placeholder="Confirm password" required>
        </div>

        <div class="d-grid gap-2">
            <button type="submit" name="register" class="btn btn-primary btn-lg btn-icon">
                <i class="bi bi-person-plus"></i> Register
            </button>
        </div>

        <p class="mt-3 text-center text-muted">Already registered? <a href="login.php">Login here</a></p>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
