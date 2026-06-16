<?php
$carName = $_GET['carName'] ?? '';
$car_image = $_GET['car_image'] ?? '';

if (empty($carName)) {
    die("No car selected!");
}
?>

<!DOCTYPE html>
<html>
<head>
<style>
body {font-family:Arial; background:#eef2f3; display:flex; justify-content:center; align-items:center; height:100vh;}
.box {background:white; padding:30px; border-radius:10px; width:350px; text-align:center;}
input {width:100%; padding:10px; margin:8px 0;}
button {width:100%; padding:10px; background:green; color:white;}
</style>
</head>

<body>
<div class="box">

<h2><?= htmlspecialchars($carName) ?></h2>
<img src="<?= htmlspecialchars($car_image) ?>" width="150">

<form action="booking_process.php" method="post">

<!-- ✅ DYNAMIC VALUES (NO INNOVA HARDCODED) -->
<input type="hidden" name="carName" value="<?= htmlspecialchars($carName) ?>">
<input type="hidden" name="car_image" value="<?= htmlspecialchars($car_image) ?>">

<input name="name" placeholder="Name" required>
<input name="email" placeholder="Email" required>
<input name="phone" placeholder="Phone" required>

<label>Pickup Date</label>
<input type="date" name="pickup_date" required>

<label>Return Date</label>
<input type="date" name="return_date" required>

<button type="submit">Book Now</button>

</form>

</div>
</body>
</html>