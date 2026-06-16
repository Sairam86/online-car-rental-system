<?php
session_start();

// ================================
// Check if admin is logged in
// ================================
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'admin') {
    header("Location: ind.html");  // redirect to login page
    exit;
}

// ================================
// Database connection
// ================================
$servername = "localhost";
$username   = "root";
$password   = "";
$database   = "carbooking";

$con = new mysqli($servername, $username, $password, $database);
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

// ================================
// Handle Add Car
// ================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_car'])) {
    $name = $con->real_escape_string($_POST['name']);
    $price = $con->real_escape_string($_POST['price']);
    $features = $con->real_escape_string($_POST['features']);
    $image_url = $con->real_escape_string($_POST['image_url']);

    $sql = "INSERT INTO cars (name, price_per_day, features, image_url) 
            VALUES ('$name', '$price', '$features', '$image_url')";
    if ($con->query($sql)) {
        echo "<script>alert('Car added successfully!'); window.location='admin_dashboard.php';</script>";
        exit;
    } else {
        echo "<script>alert('Error adding car: " . $con->error . "');</script>";
    }
}

// ================================
// Handle Remove Car
// ================================
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $con->query("DELETE FROM cars WHERE id=$delete_id");
    echo "<script>alert('Car removed successfully!'); window.location='admin_dashboard.php';</script>";
    exit;
}

// ================================
// Fetch Data
// ================================
$carsResult = $con->query("SELECT * FROM cars ORDER BY id DESC");
$bookingsResult = $con->query("SELECT * FROM booking ORDER BY booking_date DESC LIMIT 5");

// ================================
// Dashboard Stats
// ================================
$totalCars = $con->query("SELECT COUNT(*) as total FROM cars")->fetch_assoc()['total'];
$totalBookings = $con->query("SELECT COUNT(*) as total FROM booking")->fetch_assoc()['total'];
$totalRevenue = $con->query("
    SELECT SUM(c.price_per_day) as revenue 
    FROM booking b 
    JOIN cars c ON b.carName = c.name 
    WHERE b.payment_status='Paid'
")->fetch_assoc()['revenue'] ?? 0;
$activeUsers = $con->query("SELECT COUNT(DISTINCT email) as total FROM booking")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard - Car Rental</title>
<style>
body { font-family: Arial, sans-serif; background:#f3f4f6; margin:0; color:#333;}
header { background:#1e3a8a; color:#fff; padding:20px; display:flex; justify-content:space-between; align-items:center;}
header h2 { margin:0; }
nav a { color:#fff; margin-left:20px; text-decoration:none; font-weight:bold;}
nav a:hover { color:#facc15;}
section { padding:40px 30px; }
h1 { color:#1e3a8a; margin-bottom:10px; }
p { margin-bottom:30px; color:#555; }
.card { background:#fff; padding:25px; border-radius:10px; margin-bottom:30px; box-shadow:0 4px 8px rgba(0,0,0,0.05);}
.card h2 { margin-bottom:15px; }
table { width:100%; border-collapse:collapse; margin-top:15px; }
th, td { padding:14px; border-bottom:1px solid #e5e7eb; text-align:left; }
th { background:#1e3a8a; color:#fff; }
.grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:20px; margin-top:20px; }
.stat-box { background:#eef2ff; padding:20px; border-radius:10px; text-align:center; box-shadow:0 2px 6px rgba(0,0,0,0.05);}
.stat-box h3 { color:#1e3a8a; margin-bottom:5px;}
.stat-box p { font-size:24px; font-weight:bold; color:#111827; }
.car-img { width:100%; height:200px; object-fit:cover; border-radius:8px; margin-bottom:15px; }
.add-form { background:#eef2ff; padding:20px; border-radius:10px; margin-top:20px; }
.add-form input, .add-form textarea { width:100%; padding:10px; margin-bottom:10px; border:1px solid #ccc; border-radius:5px; }
.add-form button { background:#1e3a8a; color:#fff; padding:10px 20px; border:none; border-radius:5px; cursor:pointer; }
.add-form button:hover { background:#3748b5; }
.remove-btn { background:#dc2626; color:#fff; padding:8px 12px; border:none; border-radius:5px; cursor:pointer; font-size:14px; margin-top:10px; }
.remove-btn:hover { background:#b91c1c; }
</style>
</head>
<body>

<header>
  <h2>Admin Dashboard</h2>
  <nav>
    <a href="home.html">Home</a>
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="ind.html">Logout</a>
  </nav>
</header>

<section>
  <h1>Welcome, <?php echo htmlspecialchars($_SESSION['fullname']); ?></h1>
  <p>Use this dashboard to manage cars, monitor bookings, and analyze reports.</p>

  <!-- Dashboard Stats -->
  <div class="card">
    <h2>Dashboard Stats</h2>
    <div class="grid">
      <div class="stat-box"><h3>Total Cars</h3><p><?= $totalCars ?></p></div>
      <div class="stat-box"><h3>Total Bookings</h3><p><?= $totalBookings ?></p></div>
      <div class="stat-box"><h3>Total Revenue</h3><p>₹<?= number_format($totalRevenue,2) ?></p></div>
      <div class="stat-box"><h3>Active Users</h3><p><?= $activeUsers ?></p></div>
    </div>
  </div>

  <!-- Add Car Form -->
  <div class="card">
    <h2>Add New Car</h2>
    <form method="POST" class="add-form">
      <input type="text" name="name" placeholder="Car Name" required>
      <input type="number" name="price" placeholder="Price per day (₹)" step="0.01" required>
      <textarea name="features" placeholder="Enter features (comma separated)" required></textarea>
      <input type="text" name="image_url" placeholder="Image URL" required>
      <button type="submit" name="add_car">Add Car</button>
    </form>
  </div>

  <!-- Manage Cars -->
  <div class="card">
    <h2>Available Cars</h2>
    <div class="grid">
      <?php while($car = $carsResult->fetch_assoc()): ?>
      <div class="stat-box">
        <img src="<?= $car['image_url'] ?>" alt="<?= $car['name'] ?>" class="car-img">
        <h3><?= $car['name'] ?></h3>
        <p>₹<?= number_format($car['price_per_day'],2) ?>/day</p>
        <p><?= $car['features'] ?></p>
        <form method="GET" onsubmit="return confirm('Are you sure you want to remove this car?');">
          <input type="hidden" name="delete_id" value="<?= $car['id'] ?>">
          <button type="submit" class="remove-btn">Remove Car</button>
        </form>
      </div>
      <?php endwhile; ?>
    </div>
  </div>

  <!-- Recent Bookings -->
  <div class="card">
    <h2>Recent Bookings</h2>
    <table>
      <tr>
        <th>Booking ID</th>
        <th>Name</th>
        <th>Car</th>
        <th>From</th>
        <th>To</th>
        <th>Status</th>
      </tr>
      <?php while($row = $bookingsResult->fetch_assoc()): ?>
      <tr>
        <td><?= $row['booking_id'] ?></td>
        <td><?= $row['name'] ?></td>
        <td><?= $row['carName'] ?></td>
        <td><?= $row['pickup_date'] ?></td>
        <td><?= $row['return_date'] ?></td>
        <td><?= $row['payment_status'] ?></td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>

</section>

</body>
</html>
