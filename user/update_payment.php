<?php
session_start();
include('../db_connect.php');

// User actions
if(isset($_SESSION['user_id'])){
    $user_id = $_SESSION['user_id'];

    // Payment
    if(isset($_GET['id'], $_GET['type'])){
        $booking_id = intval($_GET['id']);
        $type = $_GET['type'];

        $b = $conn->query("SELECT * FROM bookings WHERE id=$booking_id AND user_id=$user_id")->fetch_assoc();
        if(!$b) { die("Booking not found"); }

        $amount = $b['amount'];
        $paid = $b['payment_amount'] ?? 0;
        $booking_fixed = 1000;

        if($type == 'booking'){
            $new_payment = $paid + min($booking_fixed, $amount - $paid);
        } elseif($type == 'full'){
            $new_payment = $amount;
        } else { $new_payment = $paid; }

        $payment_status = ($new_payment >= $amount) ? 'completed' : ($new_payment > 0 ? 'half' : 'pending');

        $conn->query("UPDATE bookings SET payment_amount=$new_payment, payment_status='$payment_status', status=IF(status='pending','booked',status) WHERE id=$booking_id");

        // If fully paid, mark room as booked
        if($new_payment > 0){
            $room_id = $b['room_id'];
            $conn->query("UPDATE rooms SET room_status='booked' WHERE id=$room_id");
        }

        header("Location: bookings.php");
        exit;
    }

    // Cancel Booking
    if(isset($_GET['cancel_booking'], $_GET['booking_id'])){
        $booking_id = intval($_GET['booking_id']);
        $b = $conn->query("SELECT * FROM bookings WHERE id=$booking_id AND user_id=$user_id")->fetch_assoc();
        if($b){
            $conn->query("UPDATE bookings SET status='cancelled', payment_status='pending' WHERE id=$booking_id");
            $conn->query("UPDATE rooms SET room_status='available' WHERE id=".$b['room_id']);
        }
        header("Location: bookings.php");
        exit;
    }
}

// Owner actions (optional)
if(isset($_SESSION['owner_id'])){
    $owner_id = $_SESSION['owner_id'];

    if(isset($_GET['booking_id'], $_GET['update_status'])){
        $booking_id = intval($_GET['booking_id']);
        $status = $_GET['update_status'];
        $valid_status = ['approved','cancelled'];

        if(in_array($status,$valid_status)){
            if($status=='approved'){
                $conn->query("UPDATE bookings b
                              JOIN rooms r ON b.room_id=r.id
                              SET b.status='booked', b.payment_status='pending', r.room_status='booked'
                              WHERE b.id=$booking_id AND r.owner_id=$owner_id");
            } else {
                $conn->query("UPDATE bookings b
                              JOIN rooms r ON b.room_id=r.id
                              SET b.status='cancelled', r.room_status='available'
                              WHERE b.id=$booking_id AND r.owner_id=$owner_id");
            }
        }
        header("Location: bookings.php");
        exit;
    }
}
?>
