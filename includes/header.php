<?php
if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit;
}
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="dashboard.php">Smart Stay Finder Admin</a>
    <div class="d-flex">
      <span class="text-white me-3"><i class="bi bi-person-circle"></i> 
        <?php echo $_SESSION['admin_name']; ?></span>
      <a href="logout.php" class="btn btn-outline-danger btn-sm"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>
  </div>
</nav>
