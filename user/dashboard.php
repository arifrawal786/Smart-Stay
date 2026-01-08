<?php
session_start();
include('../db_connect.php');

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>User Dashboard - Smart Stay Finder</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">

<!-- Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
:root{
  --primary: #ff512f;
  --secondary: #dd2476;
  --accent: #ffe600;
  --muted: #6c757d;
  --glass: rgba(255,255,255,0.08);
  --soft-shadow: 0 12px 30px rgba(0,0,0,0.08);
}

*{box-sizing:border-box}
html,body{height:100%}
body {
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(135deg,#fdfbfb 0%,#ebedee 100%);
  color: #1f2937;
  margin: 0;
}

/* Navbar */
.navbar {
  background: linear-gradient(90deg, rgba(255,81,47,0.9), rgba(221,36,118,0.9));
  padding: 0.7rem 1rem;
  box-shadow: 0 6px 24px rgba(0,0,0,0.1);
}

/* Banner */
.banner-section {
  width: 100%;
  height: 75vh;
  position: relative;
  border-bottom-left-radius: 24px;
  border-bottom-right-radius: 24px;
  overflow: hidden;
  box-shadow: 0 12px 40px rgba(0,0,0,0.15);
  background-position: center;
  background-size: cover;
  background-repeat: no-repeat;
}
.banner-overlay {
  position: absolute;
  inset: 0;
  background: linear-gradient(180deg, rgba(0,0,0,0.4), rgba(0,0,0,0.2));
  z-index: 1;
}
.site-title {
  position: absolute;
  top: 38%;
  left: 50%;
  transform: translate(-50%, -38%);
  font-size: clamp(32px, 5vw, 64px);
  font-weight: 800;
  color: #fff;
  text-shadow: 0 8px 32px rgba(0,0,0,0.6);
  z-index: 5;
  text-align: center;
}
.site-sub {
  position: absolute;
  top: 52%;
  left: 50%;
  transform: translate(-50%, -50%);
  color: rgba(255,255,255,0.95);
  z-index: 5;
  font-weight: 500;
  font-size: clamp(14px,2vw,20px);
}

/* Search Card */
.search-card {
  width: 92%;
  max-width: 1100px;
  margin: -50px auto 40px;
  position: relative;
  z-index: 20;
  background: linear-gradient(180deg,#ffffff, #fff8f8);
  border-radius: 18px;
  padding: 22px;
  box-shadow: var(--soft-shadow);
  border: 1px solid rgba(255,81,47,0.1);
  transition: transform .3s ease, box-shadow .3s ease;
}
.search-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 18px 48px rgba(0,0,0,0.18);
}
.form-control:focus {
  box-shadow: 0 6px 24px rgba(221,36,118,0.12);
  border-color: var(--secondary);
}
.btn-search {
  background: linear-gradient(90deg,var(--primary),var(--secondary));
  color: #fff;
  border: none;
  font-weight: 600;
  letter-spacing: .2px;
  box-shadow: 0 10px 28px rgba(221,36,118,0.12);
  transition: transform .2s ease, box-shadow .2s ease;
}
.btn-search:hover {
  transform: translateY(-3px) scale(1.03);
  box-shadow: 0 14px 36px rgba(221,36,118,0.18);
}

/* Why Section */
.why-section {
  padding: 70px 0;
  background: linear-gradient(180deg,#fff 0%, #fff0f5 100%);
}
.why-card {
  background: linear-gradient(180deg, rgba(255,81,47,0.05), rgba(255,255,255,0.9));
  border-radius: 16px;
  padding: 28px;
  box-shadow: 0 14px 40px rgba(255,81,47,0.05);
  border-left: 6px solid var(--primary);
  transition: transform .25s ease, box-shadow .25s ease;
}
.why-card:hover { transform: translateY(-6px); box-shadow: 0 20px 48px rgba(255,81,47,0.1); }
.why-list { list-style:none; padding:0; margin:0; }
.why-list li { padding: 12px 0; display:flex; gap:14px; align-items:flex-start; }
.circle-icon {
  width:50px; height:50px; border-radius:12px; display:flex; align-items:center; justify-content:center;
  background: linear-gradient(135deg, rgba(255,81,47,0.2), rgba(221,36,118,0.1));
  font-size:22px; color: var(--primary);
  box-shadow: 0 6px 20px rgba(221,36,118,0.08);
}

/* Amenities Section */
.amenities {
  padding: 60px 0;
  background: linear-gradient(135deg,#ffdee9 0%,#b5fffc 100%);
}
.amenities .container { position: relative; z-index: 2; }
.amen-card {
  background: linear-gradient(180deg,#ffffff, #fff5f5);
  border-radius: 16px;
  padding: 22px;
  text-align: center;
  box-shadow: 0 14px 36px rgba(255,81,47,0.08);
  transition: transform .25s ease, box-shadow .25s ease;
  border: 1px solid rgba(255,81,47,0.06);
}
.amen-card:hover { transform: translateY(-10px); box-shadow: 0 22px 48px rgba(255,81,47,0.15); }
.amen-icon {
  font-size: 36px;
  width: 78px; height:78px; display:inline-flex; align-items:center; justify-content:center;
  border-radius: 16px; margin-bottom: 14px;
  background: linear-gradient(135deg, rgba(255,81,47,0.1), rgba(221,36,118,0.05));
  color: var(--primary);
  box-shadow: 0 10px 28px rgba(255,81,47,0.08);
}

/* Footer */
.site-footer {
  padding: 50px 0;
  text-align: center;
  color: var(--muted);
  font-size: 14px;
  background: linear-gradient(90deg, #ff512f 0%, #dd2476 100%);
  color: #fff;
}

/* Responsive */
@media (max-width: 991px) {
  .banner-section { height: 60vh; }
  .site-title { top: 32%; transform: translate(-50%,-32%); font-size: clamp(24px,6vw,48px); }
  .site-sub { top: 46%; font-size: 14px; }
  .search-card { margin-top: -35px; padding: 18px; }
}
@media (max-width: 576px) {
  .banner-section { height: 48vh; }
  .site-title { font-size: 22px; top: 34%; }
  .site-sub { top: 48%; font-size: 12px; }
  .search-card { width: 96%; margin-top: -28px; }
}
</style>
</head>
<body>

<!-- NAVBAR -->
<?php include('navbar.php'); ?>

<!-- ✅ Static Banner Section -->
<div class="banner-section" style="background-image:url('../images/17.jpg');">
  <div class="banner-overlay"></div>
  <div class="site-title animate__animated animate__fadeInDown">Smart Stay Finder</div>
  <div class="site-sub animate__animated animate__fadeInUp">Find safe, affordable and verified PGs & Rooms</div>
</div>

<!-- Search Card -->
<div class="search-card animate__animated animate__fadeInUp">
  <form action="rooms.php" method="GET" class="row g-2 align-items-center">
    <div class="col-md-4">
      <label for="state" class="form-label small text-muted">State</label>
      <input id="state" name="state" type="text" class="form-control"  required>
    </div>
    <div class="col-md-4">
      <label for="city" class="form-label small text-muted">City</label>
      <input id="city" name="city" type="text" class="form-control" required>
    </div>
    <div class="col-md-3">
      <label for="type" class="form-label small text-muted">Room Type</label>
      <select id="type" name="room_type" class="form-select">
        <option value="any">Any</option>
        <option value="pg">PG</option>
        <option value="single_room">Room</option>
      </select>
    </div>
    <div class="col-md-1 d-grid">
      <label class="form-label d-block invisible">Search</label>
      <button type="submit" class="btn btn-search">Search</button>
    </div>
  </form>
</div>

<!-- Why Section -->
<section class="why-section">
  <div class="container">
    <div class="row align-items-center gy-4">
      <div class="col-lg-6">
        <div class="why-card animate__animated animate__fadeInLeft">
          <h2 style="color:var(--primary); font-weight:800; margin-bottom:12px;">Why Smart PG Finder?</h2>
          <ul class="why-list">
            <li><div class="circle-icon"><i class="bi bi-shield-check"></i></div><div><strong>Verified Listings</strong><div style="color:var(--muted); font-size:14px;">Photos & owner verification included.</div></div></li>
            <li><div class="circle-icon"><i class="bi bi-speedometer2"></i></div><div><strong>Fast Search & Filters</strong><div style="color:var(--muted); font-size:14px;">Search by state, city, amenities, and room types.</div></div></li>
            <li><div class="circle-icon"><i class="bi bi-wallet2"></i></div><div><strong>Secure Booking & Payments</strong><div style="color:var(--muted); font-size:14px;">Transparent pricing and safe payment flow.</div></div></li>
            <li><div class="circle-icon"><i class="bi bi-geo-alt"></i></div><div><strong>Local Recommendations</strong><div style="color:var(--muted); font-size:14px;">Commute times & nearby essentials for easy decision.</div></div></li>
          </ul>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="p-4 rounded-3" style="background: linear-gradient(180deg, rgba(221,36,118,0.06), rgba(255,255,255,0.5)); border: 1px solid rgba(221,36,118,0.08); box-shadow: 0 12px 36px rgba(221,36,118,0.05);">
          <img src="../images/17.jpg" alt="why" class="img-fluid animate__animated animate__zoomIn" style="max-height:300px;">
          <div class="mt-3">
            <p style="color:var(--muted);">Explore trending PGs, compare prices and check amenities side-by-side with an intuitive interface.</p>
            <a href="rooms.php" class="btn btn-outline-danger" style="font-weight:600;">Browse Rooms</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Amenities Section -->
<section class="amenities">
  <div class="container">
    <div class="text-center mb-5">
      <h3 style="color:#fff; font-weight:800;">Popular Amenities</h3>
      <p style="color:rgba(255,255,255,0.85); max-width:800px; margin: 0 auto;">Find rooms/PGs with features that match your comfort and lifestyle.</p>
    </div>
    <div class="row g-4">
      <?php
      $amenities = [
        ['icon'=>'wifi','title'=>'Wi-Fi','desc'=>'Unlimited internet'],
        ['icon'=>'snow','title'=>'Air Conditioning','desc'=>'Split/Window AC'],
        ['icon'=>'droplet','title'=>'Hot/Cold Water','desc'=>'Geyser & continuous'],
        ['icon'=>'bicycle','title'=>'Parking','desc'=>'Two/Four wheeler'],
        ['icon'=>'tv','title'=>'TV / Entertainment','desc'=>'Common TV area'],
        ['icon'=>'fire','title'=>'Gas / Kitchen','desc'=>'Shared / Private'],
        ['icon'=>'person-check','title'=>'24/7 Security','desc'=>'Gated & CCTV'],
        ['icon'=>'house-door','title'=>'Furnished','desc'=>'Bed, Cupboard, Study table'],
      ];
      foreach($amenities as $i=>$amen){
        $delay = 0.05 * $i;
        echo '
        <div class="col-6 col-sm-4 col-md-3">
          <div class="amen-card animate__animated animate__fadeInUp" style="animation-delay:'.$delay.'s;">
            <div class="amen-icon"><i class="bi bi-'.$amen['icon'].'"></i></div>
            <h6 class="mb-0">'.$amen['title'].'</h6>
            <small class="d-block text-muted">'.$amen['desc'].'</small>
          </div>
        </div>';
      }
      ?>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="site-footer mt-5">
  <div class="container">
    <p>© <?php echo date("Y"); ?> Smart Stay Finder — Built with care.</p>
  </div>
</footer>

</body>
</html>
