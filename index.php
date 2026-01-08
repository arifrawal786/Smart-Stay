<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Stay Finder</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Background Animation -->
    <div class="bg-animation"></div>

    <!-- Logo and Project Name -->
    <div class="container text-center mt-5 animate__animated animate__fadeInDown">
        <div class="logo-container mx-auto mb-3">
            <img src="images/pg logo.jpg" alt="Smart PG Logo" class="logo-img shadow-lg">
        </div>
        <h1 class="project-name fw-bold">Smart Stay Finder</h1>
        <p class="project-tagline text-light">Find the perfect PG, Hostel, or Room with ease</p>
    </div>

    <!-- Login/Register Section -->
    <div class="container d-flex justify-content-center align-items-center mt-5">
        <div class="card login-card shadow-lg animate__animated animate__fadeInUp">
            <h3 class="text-center mb-4 fw-semibold text-primary">
                <i class="bi bi-door-open-fill"></i> Login / Register
            </h3>
            <div class="d-grid gap-3">
                <a href="user/login.php" class="btn btn-primary btn-lg btn-icon">
                    <i class="bi bi-person"></i> User Login / Register
                </a>
                <a href="owner/login.php" class="btn btn-success btn-lg btn-icon">
                    <i class="bi bi-house-door"></i> Owner Login / Register
                </a>
                <!-- ❌ Hidden Admin Login (accessible only via secret URL) -->
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="text-center mt-5 text-white small">
        &copy; 2025 Smart Stay Finder. All Rights Reserved.
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Secret Shortcut (Optional) -->
    <script>
        // Hidden Admin Shortcut: Ctrl + Shift + A
        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey && e.shiftKey && e.key === 'A') {
                window.location.href = 'admin/login.php?key=mysecretkey123';
            }
        });
    </script>
</body>
</html>
