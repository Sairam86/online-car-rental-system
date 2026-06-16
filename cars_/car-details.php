<?php
$conn = new mysqli("localhost", "root", "", "car_rental"); // change db name if needed
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM cars";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Car Details</title>
  <style>
    /* Use same CSS as before (cut for shortness) */
  </style>
</head>
<body>

<header>
  <h2>CarRental</h2>
  <nav>
    <a href="index.html">Home</a>
    <a href="cars.html">Cars</a>
    <a href="about.html">About</a>
    <a href="contact.html">Contact</a>
    <a href="view.html">View Bookings</a>
  </nav>
</header>

<div class="main-container">
  <div class="car-grid">
    <?php while($car = $result->fetch_assoc()): ?>
      <div class="car-card">
        <img src="<?= $car['image_url'] ?>" alt="<?= $car['name'] ?>">
        <div class="details">
          <h2><?= $car['name'] ?></h2>
          <p><strong>Price:</strong> ₹<?= $car['price_per_day'] ?>/day</p>
          <p><strong>Features:</strong> <?= $car['features'] ?></p>
          <a href="booking.php?car=<?= urlencode($car['name']) ?>" class="btn">Book Now</a>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</div>

<footer>
  <p>© 2025 CarRental. All rights reserved.</p>
</footer>

</body>
</html>

<?php $conn->close(); ?>
