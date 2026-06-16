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
    $subject  = trim($_POST['subject']);
    $message  = trim($_POST['message']);

    // Validation
    if (empty($fullname) || empty($email) || empty($message)) {
        $errorMsg = "Please fill in all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMsg = "Please enter a valid email address.";
    } else {
        // Insert into database
        $stmt = $con->prepare("INSERT INTO contact_messages (fullname, email, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $fullname, $email, $subject, $message);

        if ($stmt->execute()) {
            $successMsg = "Your message has been sent successfully!";
        } else {
            $errorMsg = "Something went wrong. Please try again later.";
        }

        $stmt->close();
    }
}

$con->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us - Online Car Rental System</title>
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
      max-width: 700px;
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
    input, textarea {
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 16px;
      width: 100%;
    }
    textarea {
      resize: none;
      height: 120px;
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
  <h1>Contact Us</h1>
  <?php if(isset($_SESSION['fullname'])): ?>
    <p>Welcome, <?php echo htmlspecialchars($_SESSION['fullname']); ?>!</p>
  <?php endif; ?>
</header>

<nav>
  <a href="home.html">Home</a>
  <a href="cars.php">Cars</a>
  <a href="my_bookings.php">Bookings</a>
  <a href="ind.html">Logout</a>
</nav>

<div class="container">
  <h1>Get in Touch</h1>

  <?php if ($successMsg): ?>
    <div class="message success"><?php echo $successMsg; ?></div>
  <?php elseif ($errorMsg): ?>
    <div class="message error"><?php echo $errorMsg; ?></div>
  <?php endif; ?>

  <form action="contact.php" method="POST">
    <label for="fullname">Full Name *</label>
    <input type="text" id="fullname" name="fullname" placeholder="Enter your name" required>

    <label for="email">Email *</label>
    <input type="email" id="email" name="email" placeholder="Enter your valid email address" required>

    <label for="subject">Subject</label>
    <input type="text" id="subject" name="subject" placeholder="Enter subject">

    <label for="message">Message *</label>
    <textarea id="message" name="message" placeholder="Write your message here..." required></textarea>

    <button type="submit">Send Message</button>
  </form>
</div>

<footer>
  <p>&copy; 2025 CarBooking | All Rights Reserved</p>
</footer>

</body>
</html>
