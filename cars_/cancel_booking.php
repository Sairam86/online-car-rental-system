<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $booking_id = $_POST['booking_id'];
    $cancel_reason = $_POST['cancel_reason'];

    $sql = "UPDATE bookings SET payment_status='Cancelled', cancel_reason='$cancel_reason' WHERE booking_id='$booking_id'";
    if ($con->query($sql) === TRUE) {
        echo "<script>alert('Booking cancelled successfully.'); window.location.href='my_bookings.php';</script>";
    } else {
        echo "<script>alert('Error cancelling booking.'); window.location.href='my_bookings.php';</script>";
    }
}
?>
