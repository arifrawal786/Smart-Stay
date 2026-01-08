<?php


// Check login
$is_logged_in = isset($_SESSION['user_name']);
$user_name = $_SESSION['user_name'] ?? '';
$profile_img = $_SESSION['profile_img'] ?? 'default.png'; // fallback image

// Determine active page
$current_page = basename($_SERVER['PHP_SELF']); // gets the current filename
?>

<!-- Navbar CSS -->
<style>
/* Navbar overall */
.navbar {
  padding: 0.35rem 1rem;
  transition: all 0.5s ease;
  box-shadow: 0 4px 15px rgba(0,0,0,0.2);
  background: linear-gradient(90deg, #1e3c72, #2a5298, #4e73df, #6a82fb, #8a94ff);
}

/* Logo */
.navbar-brand {
  display: flex;
  align-items: center;
  font-weight: 700;
  color: #fff !important;
  font-size: 1.1rem;
}
.logo-img {
  width: 36px;
  height: 36px;
  border-radius: 50%;
  margin-right: 8px;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.logo-img:hover {
  transform: scale(1.2) rotate(-10deg);
  box-shadow: 0 6px 20px rgba(255,255,255,0.4);
}

/* Navbar links */
.nav-link {
  color: #fff !important;
  font-weight: 500;
  position: relative;
  transition: all 0.3s ease;
  padding: 0.35rem 0.6rem;
}
.nav-link::after {
  content: '';
  position: absolute;
  width: 0%;
  height: 2px;
  bottom: 0;
  left: 0;
  background: #ffeb3b;
  transition: width 0.4s ease, background 0.4s ease;
}
.nav-link:hover::after {
  width: 100%;
  background: #ff6a00; /* Animated underline color */
}
.nav-link:hover {
  color: #ffeb3b !important;
  text-shadow: 0 0 6px #ffeb3b;
}
.nav-link.active {
  color: #ffeb3b !important;
  font-weight: 600;
  text-shadow: 0 0 4px #ffeb3b;
}

/* Navbar Toggler */
.navbar-toggler {
  border: none;
  transition: transform 0.4s ease;
}
.navbar-toggler:hover {
  transform: rotate(90deg);
}

/* Profile/Logout hover */
.nav-item .text-danger:hover {
  text-shadow: 0 0 6px #ff4d4d;
  color: #ff4d4d !important;
}
</style>

<!-- Navbar HTML -->
<nav class="navbar navbar-expand-lg sticky-top">
  <div class="container">
    <a class="navbar-brand" href="dashboard.php">
      <img src="../images/pg logo.jpg" alt="Logo" class="logo-img">
      Smart Stay Finder
    </a>

    <!-- Mobile toggle -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
    </button>

    <!-- Navbar links -->
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item">
          <a class="nav-link <?php if($current_page=='dashboard.php') echo 'active'; ?>" href="dashboard.php">Dashboard</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php if($current_page=='rooms.php') echo 'active'; ?>" href="rooms.php">Rooms</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php if($current_page=='wishlist.php') echo 'active'; ?>" href="wishlist.php">Wishlist</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php if($current_page=='bookings.php') echo 'active'; ?>" href="bookings.php">Bookings</a>
        </li>
        
        <!-- Dynamic Profile/Login -->
        <?php if($is_logged_in): ?>
        <li class="nav-item">
          <a class="nav-link <?php if($current_page=='profile.php') echo 'active'; ?>" href="profile.php"><?php echo htmlspecialchars($user_name); ?></a>
        </li>
        <li class="nav-item">
          <!-- Trigger Logout Modal -->
          <a class="nav-link text-danger fw-bold" href="#" data-bs-toggle="modal" data-bs-target="#logoutModal">Logout</a>
        </li>
        <?php else: ?>
        <li class="nav-item">
          <a class="nav-link fw-bold <?php if($current_page=='login.php') echo 'active'; ?>" href="login.php">Login</a>
        </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<!-- Logout Confirmation Modal -->
<?php if($is_logged_in): ?>
<div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="logoutModalLabel"><i class="bi bi-exclamation-triangle-fill"></i> Confirm Logout</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Are you sure you want to logout, <strong><?php echo htmlspecialchars($user_name); ?></strong>?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-rounded" data-bs-dismiss="modal">Cancel</button>
        <a href="logout.php" class="btn btn-danger btn-rounded"><i class="bi bi-box-arrow-right"></i> Logout</a>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
