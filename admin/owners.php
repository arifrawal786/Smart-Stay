<?php
session_start();
include('../db_connect.php');

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// Handle delete
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    $conn->query("DELETE FROM owners WHERE id = $delete_id");
    header("Location: owners.php?deleted=1");
    exit;
}

// Fetch all owners
$result = $conn->query("SELECT * FROM owners ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Owners | Admin Panel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<style>
body {
    background: linear-gradient(135deg, #e0f7fa, #ffffff);
    font-family: 'Poppins', sans-serif;
    color: #333;
}
.container {
    max-width: 1200px;
    margin-top: 40px;
}
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}
.page-header h2 {
    font-weight: 700;
    color: #0d6efd;
}
.btn-back {
    background-color: #6c757d;
    color: white;
    border-radius: 8px;
    transition: all 0.3s;
}
.btn-back:hover {
    background-color: #5c636a;
    transform: scale(1.05);
}
.owner-card {
    background: white;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
    padding: 20px;
    margin-bottom: 20px;
}
.owner-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.15);
}
.owner-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
}
.owner-name {
    font-weight: 600;
    font-size: 1.2rem;
    color: #0d6efd;
}
.owner-info p {
    margin-bottom: 5px;
}
.btn-view {
    background-color: #198754;
    color: white;
    border-radius: 8px;
    transition: all 0.3s;
}
.btn-view:hover {
    background-color: #157347;
    transform: scale(1.05);
}
.btn-delete {
    background-color: #dc3545;
    color: white;
    border-radius: 8px;
    transition: all 0.3s;
}
.btn-delete:hover {
    background-color: #bb2d3b;
    transform: scale(1.05);
}
.alert-success {
    border-radius: 10px;
}
@media(max-width:768px) {
    .owner-header {
        flex-direction: column;
        align-items: flex-start;
    }
    .owner-actions {
        margin-top: 10px;
    }
}
</style>
</head>
<body>

<div class="container">
    <div class="page-header">
        <h2><i class="bi bi-building"></i> Manage Owners</h2>
        <a href="dashboard.php" class="btn btn-back"><i class="bi bi-arrow-left"></i> Back to Dashboard</a>
    </div>

    <?php if (isset($_GET['deleted'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            ✅ Owner deleted successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if ($result->num_rows > 0): ?>
        <?php while ($owner = $result->fetch_assoc()): ?>
            <div class="owner-card">
                <div class="owner-header">
                    <div class="owner-name"><?= htmlspecialchars($owner['name']) ?> (ID: <?= $owner['id'] ?>)</div>
                    <div class="owner-actions">
                        <a href="owners_view.php?owner_id=<?= $owner['id'] ?>" class="btn btn-sm btn-view">
                            <i class="bi bi-eye-fill"></i> View
                        </a>
                        <a href="owners.php?delete=<?= $owner['id'] ?>" class="btn btn-sm btn-delete" onclick="return confirm('Are you sure you want to delete this owner?');">
                            <i class="bi bi-trash"></i> Delete
                        </a>
                    </div>
                </div>
                <div class="owner-info row">
                    <div class="col-md-3"><p><strong>Email:</strong> <?= htmlspecialchars($owner['email']) ?></p></div>
                    <div class="col-md-3"><p><strong>Phone:</strong> <?= !empty($owner['phone']) ? htmlspecialchars($owner['phone']) : '<span class="text-muted">Not provided</span>'; ?></p></div>
                    <div class="col-md-3"><p><strong>PG Name:</strong> <?= !empty($owner['pg_name']) ? htmlspecialchars($owner['pg_name']) : '<span class="text-muted">Not provided</span>'; ?></p></div>
                    <div class="col-md-3"><p><strong>Address:</strong> <?= !empty($owner['address']) ? htmlspecialchars($owner['address']) : '<span class="text-muted">Not provided</span>'; ?></p></div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="text-center text-muted py-5">
            <i class="bi bi-building-x display-4"></i>
            <p class="mt-3">No owners found in the system.</p>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
