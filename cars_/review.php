<?php
session_start();

// Database connection
$servername = "localhost";
$username   = "root";
$password   = "";
$database   = "carbooking";

$con = new mysqli($servername, $username, $password, $database);
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

// Handle form submission
$successMsg = $errorMsg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullname = trim($_POST['fullname']);
    $email    = trim($_POST['email']);
    $car_image = trim($_POST['car_image']);  // new field
    $rating   = intval($_POST['rating']);
    $review   = trim($_POST['review']);

    if (empty($fullname) || empty($email) || empty($rating) || empty($review) || empty($car_image)) {
        $errorMsg = "All fields are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMsg = "Please enter a valid email address!";
    } elseif ($rating < 1 || $rating > 5) {
        $errorMsg = "Rating must be between 1 and 5!";
    } else {
        $stmt = $con->prepare("INSERT INTO reviews (fullname, email, car_image, rating, review) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssis", $fullname, $email, $car_image, $rating, $review);

        if ($stmt->execute()) {
            $successMsg = "Thank you for your feedback!";
        } else {
            $errorMsg = "Error submitting review. Please try again.";
        }

        $stmt->close();
    }
}

// Fetch all reviews
$result = $con->query("SELECT * FROM reviews ORDER BY submitted_at DESC");
$reviews = $result->fetch_all(MYSQLI_ASSOC);

$con->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reviews & Ratings - Online Car Rental System</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f6f8;
      margin: 0;
      color: #333;
    }
    header {
      background: #1e3a8a;
      color: white;
      padding: 20px;
      text-align: center;
    }
    nav {
      background: #142b6f;
      text-align: center;
      padding: 10px 0;
    }
    nav a {
      color: white;
      text-decoration: none;
      margin: 0 20px;
      font-weight: bold;
    }
    nav a:hover {
      color: #facc15;
    }
    .container {
      max-width: 950px;
      margin: 40px auto;
      background: white;
      padding: 40px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    h1 {
      text-align: center;
      color: #1e3a8a;
      margin-bottom: 20px;
    }
    form {
      display: flex;
      flex-direction: column;
    }
    label {
      margin: 10px 0 5px;
      font-weight: bold;
    }
    input, textarea, select {
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 16px;
      width: 100%;
    }
    textarea {
      resize: none;
      height: 100px;
    }
    button {
      background: #1e3a8a;
      color: white;
      padding: 12px;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      margin-top: 20px;
      cursor: pointer;
    }
    button:hover {
      background: #142b6f;
    }
    .message {
      text-align: center;
      font-weight: bold;
      margin-bottom: 10px;
    }
    .success {
      color: green;
    }
    .error {
      color: red;
    }
    .review-card {
      background: #f9fafb;
      border-left: 5px solid #1e3a8a;
      padding: 15px;
      margin: 25px 0;
      border-radius: 6px;
      display: flex;
      align-items: flex-start;
      gap: 20px;
    }
    .review-card img {
      width: 140px;
      height: 100px;
      object-fit: cover;
      border-radius: 6px;
      border: 1px solid #ccc;
    }
    .review-info {
      flex: 1;
    }
    .review-header {
      font-weight: bold;
      color: #1e3a8a;
      margin-bottom: 5px;
    }
    .stars {
      color: #facc15;
      font-size: 18px;
      margin-bottom: 5px;
    }
    footer {
      background: #1e3a8a;
      color: white;
      text-align: center;
      padding: 15px;
      margin-top: 50px;
    }
  </style>
</head>
<body>

<header>
  <h1>Customer Reviews & Ratings</h1>
  <?php if(isset($_SESSION['fullname'])): ?>
    <p>Welcome, <?php echo htmlspecialchars($_SESSION['fullname']); ?>!</p>
  <?php endif; ?>
</header>

<nav>
  <a href="home.html">Home</a>
  <a href="cars.php">Cars</a>
  <a href="my_bookings.php">My Bookings</a>
  <a href="contact.php">Contact</a>
  <a href="ind.html">Logout</a>
</nav>

<div class="container">
  <h1>Leave a Review</h1>

  <?php if ($successMsg): ?>
    <div class="message success"><?php echo $successMsg; ?></div>
  <?php elseif ($errorMsg): ?>
    <div class="message error"><?php echo $errorMsg; ?></div>
  <?php endif; ?>

  <form action="review.php" method="POST">
    <label for="fullname">Full Name *</label>
    <input type="text" id="fullname" name="fullname" placeholder="Enter your name" required>

    <label for="email">Email *</label>
    <input type="email" id="email" name="email" placeholder="Enter your email address" required>

    <label for="car_image">Car Image URL *</label>
    <input type="url" id="car_image" name="car_image" placeholder="Paste car image link" required>

    <label for="rating">Rating (1 to 5) *</label>
    <select id="rating" name="rating" required>
      <option value="">Select Rating</option>
      <option value="5">⭐⭐⭐⭐⭐ - Excellent</option>
      <option value="4">⭐⭐⭐⭐ - Good</option>
      <option value="3">⭐⭐⭐ - Average</option>
      <option value="2">⭐⭐ - Poor</option>
      <option value="1">⭐ - Very Poor</option>
    </select>

    <label for="review">Your Review *</label>
    <textarea id="review" name="review" placeholder="Write your feedback..." required></textarea>

    <button type="submit">Submit Review</button>
  </form>

  <h1>What Our Customers Say</h1>

  <?php if (count($reviews) > 0): ?>
    <?php foreach ($reviews as $r): ?>
      <div class="review-card">
        <img src="<?php echo htmlspecialchars($r['car_image']); ?>" alt="Car image">
        <div class="review-info">
          <div class="review-header">
            <?php echo htmlspecialchars($r['fullname']); ?>
            <span style="float:right;"><?php echo date("d M Y", strtotime($r['submitted_at'])); ?></span>
          </div>
          <div class="stars"><?php echo str_repeat("⭐", $r['rating']); ?></div>
          <p><?php echo htmlspecialchars($r['review']); ?></p>
        </div>
      </div>
    <?php endforeach; ?>
  <?php else: ?>
    <!-- Default Sample Reviews -->
    <div class="review-card">
      <img src="https://cdn.motor1.com/images/mgl/Pee9x/s1/tesla-model-3.jpg" alt="Tesla Model 3">
      <div class="review-info">
        <div class="review-header">Rahul Sharma <span style="float:right;">12 Oct 2025</span></div>
        <div class="stars">⭐⭐⭐⭐⭐</div>
        <p>The Tesla Model 3 was in perfect condition! Smooth ride, clean interior, and easy booking process. Highly recommend this platform!</p>
      </div>
    </div>

    <div class="review-card">
      <img src="https://cdn.motor1.com/images/mgl/0ANeo/s1/hyundai-verna.jpg" alt="Hyundai Verna">
      <div class="review-info">
        <div class="review-header">Sneha Reddy <span style="float:right;">05 Oct 2025</span></div>
        <div class="stars">⭐⭐⭐⭐</div>
        <p>I rented the Hyundai Verna for a weekend trip. Comfortable drive and affordable price. Just wish pickup was a bit faster.</p>
      </div>
    </div>
  <?php endif; ?>
</div>

<footer>
  <p>&copy; 2025 CarBooking | All Rights Reserved</p>
</footer>

</body>
</html>
