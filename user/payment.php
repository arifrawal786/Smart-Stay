<?php
session_start();
include('../db_connect.php');

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if(!isset($_GET['booking_id'])){
    die("Booking ID missing.");
}

$booking_id = intval($_GET['booking_id']);

// Fetch booking details
$query = "
    SELECT b.*, r.title AS room_title, r.location AS room_location, r.price AS room_price, o.name AS owner_name
    FROM bookings b
    JOIN rooms r ON b.room_id = r.id
    JOIN owners o ON r.owner_id = o.id
    WHERE b.id = $booking_id AND b.user_id = $user_id
";
$result = $conn->query($query);
if($result->num_rows == 0) die("Booking not found.");
$booking = $result->fetch_assoc();

$paid = $booking['payment_amount'] ?? 0;
$total_price = $booking['room_price'] ?? 0;
$booking_amount = 1000; // Fixed booking amount
$pending = max($total_price - $paid,0);

// Determine which buttons should be disabled
$booking_paid = $booking['payment_status']=='half' || $booking['payment_status']=='completed';
$full_paid = $booking['payment_status']=='completed';

// Handle payment submission
if(isset($_POST['payment_step'])){
    $step = $_POST['payment_step'];

    if($step == 1 && isset($_POST['pay_type'])){
        $pay_type = $_POST['pay_type'];
        $_SESSION['pay_amount'] = ($pay_type == 'booking') ? $booking_amount : $total_price;
        $_SESSION['pay_type'] = $pay_type;
        $step = 2;
    }
    elseif($step == 2 && isset($_POST['pay_method'])){
        $pay_method = $_POST['pay_method'];
        $_SESSION['pay_method'] = $pay_method;
        $step = 3;
    }
    elseif($step == 3 && isset($_POST['confirm_payment'])){
        $pay_amount = $_SESSION['pay_amount'] ?? 0;
        $pay_type = $_SESSION['pay_type'] ?? 'full';

        if($pay_type == 'booking'){
            $conn->query("UPDATE bookings SET payment_amount = $pay_amount, payment_status='half' WHERE id=$booking_id");
        } else {
            $conn->query("UPDATE bookings SET payment_amount = $pay_amount, payment_status='completed', status='booked' WHERE id=$booking_id");
        }

        $_SESSION['payment_done'] = true;
        $step = 4;
    }
} else {
    $step = 1;
}

// Helper for badges
function getStatusBadge($status){
    return match($status){
        'pending'=>'<span class="badge bg-secondary">Pending</span>',
        'approved'=>'<span class="badge bg-success">Approved</span>',
        'booked'=>'<span class="badge bg-primary">Booked</span>',
        'cancelled'=>'<span class="badge bg-danger">Cancelled</span>',
        default=>'<span class="badge bg-dark">Unknown</span>',
    };
}

function getPaymentBadge($status){
    return match(strtolower($status)){
        'pending'=>'<span class="badge bg-danger">Pending</span>',
        'half'=>'<span class="badge bg-warning text-dark">Half Paid</span>',
        'completed'=>'<span class="badge bg-success">Paid</span>',
        default=>'<span class="badge bg-secondary">Unknown</span>',
    };
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Payment Gateway</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<style>
/* --- Background --- */
body {
    font-family:'Poppins',sans-serif;
    background: linear-gradient(135deg,#1e3c72,#2a5298,#5f9ea0,#a1c4fd);
    background-size: 400% 400%;
    animation: gradientBG 15s ease infinite;
    height:100vh;
    overflow-x:hidden;
}

@keyframes gradientBG{
    0%{background-position:0% 50%;}
    50%{background-position:100% 50%;}
    100%{background-position:0% 50%;}
}

/* Container */
.container { max-width:500px; margin-top:50px; }

/* Hero */
.hero {
    display:flex; align-items:center; justify-content:center; gap:10px; margin-bottom:20px;
    padding:15px 20px; background:rgba(255,255,255,0.15); border-radius:12px;
    backdrop-filter: blur(8px); box-shadow:0 4px 15px rgba(0,0,0,0.2);
}
.hero i { font-size:35px; color:#fff; animation: float 3s ease-in-out infinite; }
.hero span { font-weight:600; color:#fff; font-size:1.3rem; }

@keyframes float{
    0%,100%{transform:translateY(0);}
    50%{transform:translateY(-8px);}
}

/* Card */
.card {
    border-radius:15px; padding:25px; background:rgba(255,255,255,0.95);
    box-shadow:0 8px 25px rgba(0,0,0,0.2);
    transition: transform 0.3s;
}
.card:hover { transform:translateY(-5px); }

/* Progress Bar */
.progress-container {
    width:100%; height:10px; background:#ddd; border-radius:10px; margin-bottom:25px; overflow:hidden;
}
.progress-bar {
    height:100%; background: linear-gradient(90deg,#1e3c72,#2a5298); width:0%; border-radius:10px; transition:width 0.5s ease-in-out;
}

/* Step Indicator */
.step-indicator { display:flex; justify-content:space-between; margin-bottom:20px; }
.step { text-align:center; flex:1; position:relative; }
.step .circle { width:35px; height:35px; border-radius:50%; background:#ddd; line-height:35px; color:#fff; font-weight:bold; margin:0 auto; z-index:2; }
.step.active .circle { background: linear-gradient(90deg,#1e3c72,#2a5298); }
.step-label { margin-top:5px; font-weight:600; font-size:0.85rem; color:#333; }
.step::after { content:''; position:absolute; top:17px; right:-50%; height:3px; width:100%; background:#ddd; z-index:1; }
.step:last-child::after { display:none; }
.step.active::after { background: linear-gradient(90deg,#1e3c72,#2a5298); }

/* Buttons */
.btn-custom { font-size:1rem; padding:10px 20px; margin:5px 2px; border-radius:12px; width:48%; transition:0.3s; }
.btn-pay { background: linear-gradient(90deg,#1e3c72,#2a5298); color:#fff; border:none; }
.btn-upi { background:#28a745; color:#fff; border:none; }
.btn-cash { background:#ffc107; color:#000; border:none; }
.btn-custom:disabled { background:#999; cursor:not-allowed; }

/* QR */
.qr-container { display:flex; flex-direction:column; align-items:center; margin-top:15px; }
.qr-img { width:220px; height:220px; cursor:pointer; border-radius:15px; transition:0.3s; }
.qr-img:hover { transform:scale(1.05); box-shadow:0 6px 15px rgba(30,60,114,0.3); }

/* Alerts */
.alert-success { margin-top:20px; font-weight:600; }

/* Bottom Buttons */
.bottom-buttons { margin-top:20px; display:flex; justify-content:center; gap:15px; flex-wrap:wrap; }
.bottom-buttons .btn { width:45%; }

/* Floating decorative dots */
body::before, body::after{
    content:""; position:absolute; width:150px; height:150px; border-radius:50%; background:rgba(255,255,255,0.1);
    top:20%; left:-50px; z-index:0; animation: floatBG 20s linear infinite;
}
body::after{ top:70%; right:-50px; animation-delay:10s; }

@keyframes floatBG{
    0%{transform:translateY(0);}
    50%{transform:translateY(-20px);}
    100%{transform:translateY(0);}
}
</style>
</head>
<body>

<div class="container text-center">

    <!-- Hero -->
    <div class="hero">
        <i class="bi bi-credit-card-fill"></i>
        <span>Payment Gateway</span>
    </div>

    <!-- Card -->
    <div class="card text-center">

        <h5 class="mb-3">Payment Details</h5>

        <!-- Progress Bar -->
        <div class="progress-container">
            <div class="progress-bar" id="progressBar"></div>
        </div>

        <p><strong>Total Price:</strong> ₹<?php echo number_format($total_price); ?></p>
        <p><strong>Paid:</strong> ₹<?php echo number_format($paid); ?></p>
        <p><strong>Pending:</strong> ₹<?php echo number_format($pending); ?></p>
        <p><strong>Status:</strong> <?php echo getStatusBadge($booking['status']); ?></p>
        <p><strong>Payment Status:</strong> <?php echo getPaymentBadge($booking['payment_status']); ?></p>

        <?php if(isset($_SESSION['payment_done'])): ?>
            <div class="alert alert-success">Payment Completed Successfully!</div>
            <?php unset($_SESSION['payment_done']); ?>
        <?php elseif($step==1): ?>
            <form method="post">
                <input type="hidden" name="payment_step" value="1">
                <p><strong>Select Payment Type:</strong></p>
                <button type="submit" name="pay_type" value="booking" class="btn btn-custom btn-pay" <?php echo $booking_paid?'disabled':''; ?>>Booking Amount (₹<?php echo $booking_amount; ?>)</button>
                <button type="submit" name="pay_type" value="full" class="btn btn-custom btn-pay" <?php echo $full_paid?'disabled':''; ?>>Full Amount (₹<?php echo $total_price; ?>)</button>
            </form>
        <?php elseif($step==2): ?>
            <form method="post">
                <input type="hidden" name="payment_step" value="2">
                <p><strong>Select Payment Method:</strong></p>
                <button type="submit" name="pay_method" value="upi" class="btn btn-upi">UPI</button>
                <button type="submit" name="pay_method" value="cash" class="btn btn-cash">Cash</button>
            </form>
        <?php elseif($step==3): ?>
            <?php if($_SESSION['pay_method']=='upi'): ?>
                <div class="qr-container">
                    <p><strong>Click QR after paying via UPI</strong></p>
                    <form method="post">
                        <input type="hidden" name="payment_step" value="3">
                        <input type="hidden" name="confirm_payment" value="1">
                        <button type="submit" style="border:none;background:none;padding:0;">
                            <img src="../images/qr_code.png" class="qr-img" alt="UPI QR Code">
                        </button>
                    </form>
                </div>
            <?php elseif($_SESSION['pay_method']=='cash'): ?>
                <form method="post">
                    <input type="hidden" name="payment_step" value="3">
                    <input type="hidden" name="confirm_payment" value="1">
                    <button type="submit" class="btn btn-custom btn-cash mt-3">Confirm Cash Payment</button>
                </form>
            <?php endif; ?>
        <?php endif; ?>

        <!-- Bottom Buttons -->
        <div class="bottom-buttons">
            <a href="dashboard.php" class="btn btn-primary btn-custom">Go to Home</a>
            <a href="bookings.php" class="btn btn-secondary btn-custom">Go to Bookings</a>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Animate Progress Bar based on current step
let step = <?php echo $step; ?>;
let progress = document.getElementById("progressBar");
let percent = 0;
if(step==1) percent = 33;
else if(step==2) percent = 66;
else if(step>=3) percent = 100;
progress.style.width = percent + "%";
</script>

</body>
</html>
