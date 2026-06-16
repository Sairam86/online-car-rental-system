<?php
$conn = new mysqli("localhost","root","","carbooking");

$id = intval($_GET['booking_id']);
$stmt = $conn->prepare("UPDATE booking SET payment_status='Paid' WHERE booking_id=?");
$stmt->bind_param("i",$id);
$stmt->execute();

$row = $conn->query("SELECT * FROM booking WHERE booking_id=$id")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<style>
body {font-family:Arial; background:linear-gradient(to right,#2c3e50,#4ca1af); display:flex; justify-content:center; align-items:center; height:100vh;}
.box {background:white; padding:30px; border-radius:10px; text-align:center;}
.btn {padding:10px; background:orange; color:white; text-decoration:none;}
</style>
</head>

<body>
<div class="box">

<h2>Payment <?= htmlspecialchars($row['payment_status']) ?></h2>
<p><?= htmlspecialchars($row['payment_method']) ?></p>

<a class="btn" href="my_bookings.php">My Bookings</a>

</div>
</body>
</html>