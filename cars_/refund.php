<?php
// refund.php
$servername = "localhost";
$username   = "root";
$password   = "";
$database   = "carbooking";

$con = new mysqli($servername, $username, $password, $database);
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

if (isset($_POST['process_refund'])) {
    $booking_id = intval($_POST['booking_id']);
    $upi = $con->real_escape_string($_POST['upi']);
    $update = "UPDATE bookings SET payment_status='Refunded' WHERE booking_id=$booking_id";
    if ($con->query($update)) {
        echo "<script>alert('Refund processed successfully!');window.location='my_bookings.php';</script>";
    } else {
        echo "<script>alert('Error processing refund');</script>";
    }
    exit;
}

$booking_id = $_GET['booking_id'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Refund - CarRental</title>
<style>
body {font-family: Arial, sans-serif; background:#f4f4f4; margin:0; padding:0;}
.container {width: 400px; margin: 80px auto; background:white; padding:30px; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,0.1);}
h2 {text-align:center; color:#2c3e50;}
input, button {width:100%; padding:10px; margin:10px 0; border-radius:5px; border:1px solid #ccc;}
button {background:#27ae60; color:white; border:none; font-weight:bold;}
button:hover {background:#1e8449;}
</style>
</head>
<body>
<div class="container">
  <h2>Refund Payment</h2>
  <form method="POST">
    <input type="hidden" name="booking_id" value="<?= htmlspecialchars($booking_id) ?>">
    <label>Enter UPI ID for refund:</label>
    <input type="text" name="upi" placeholder="example@upi" required>
    <button type="submit" name="process_refund">Submit Refund</button>
  </form>
</div>
</body>
</html>
