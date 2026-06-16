<?php
$con = new mysqli("localhost","root","","carbooking");

if(isset($_GET['cancel_id'])){
    $id = intval($_GET['cancel_id']);

    // Check current status
    $res = $con->query("SELECT payment_status FROM booking WHERE booking_id=$id");
    $row = $res->fetch_assoc();

    if($row['payment_status'] == 'Paid'){
        // If already paid → refund
        $stmt = $con->prepare("UPDATE booking SET payment_status='Refunded' WHERE booking_id=?");
    } else {
        // If not paid → cancel normally
        $stmt = $con->prepare("UPDATE booking SET payment_status='Cancelled' WHERE booking_id=?");
    }

    $stmt->bind_param("i",$id);
    $stmt->execute();

    header("Location: my_bookings.php");
    exit;
}

$result = $con->query("SELECT * FROM booking ORDER BY booking_id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>My Bookings</title>

<style>
body {font-family:Arial; background:#f4f4f9; margin:0;}

header{
    background:#2c3e50;
    color:white;
    display:flex;
    justify-content:space-between;
    padding:15px;
}
nav a{
    color:white;
    margin-left:20px;
    text-decoration:none;
}

h2 {text-align:center;}

table {width:95%; margin:auto; border-collapse:collapse; background:white;}
th,td {padding:10px; border:1px solid #ddd; text-align:center;}
th {background:#4CAF50; color:white;}
img {width:80px;}

.btn {padding:6px 12px; color:white; text-decoration:none; border-radius:5px;}
.pay {background:green;}
.cancel {background:red;}

.pending{color:orange;}
.paid{color:green;}
.cancelled{color:red;}
.refunded{color:blue;}
</style>
</head>

<body>

<header>
<h2>CarRental</h2>
<nav>
<a href="home.html">Home</a>
<a href="cars.php">Cars</a>
<a href="review.php">Reviews</a>
</nav>
</header>

<h2>My Bookings</h2>

<table>
<tr>
<th>ID</th>
<th>Car</th>
<th>Image</th>
<th>Method</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row=$result->fetch_assoc()): ?>
<tr>

<td><?= $row['booking_id'] ?></td>
<td><?= htmlspecialchars($row['carName']) ?></td>
<td><img src="<?= htmlspecialchars($row['car_image']) ?>"></td>

<td><?= $row['payment_method'] ?: 'N/A' ?></td>

<td class="<?= strtolower($row['payment_status']) ?>">
<?= $row['payment_status'] ?>
</td>

<td>

<?php if($row['payment_status']=="Pending"): ?>
    <a class="btn pay" href="payment.php?booking_id=<?= $row['booking_id'] ?>">Pay</a>
    <a class="btn cancel" href="?cancel_id=<?= $row['booking_id'] ?>">Cancel</a>

<?php elseif($row['payment_status']=="Paid"): ?>
    <a class="btn cancel" href="?cancel_id=<?= $row['booking_id'] ?>">Cancel & Refund</a>

<?php elseif($row['payment_status']=="Refunded"): ?>
    💸 Refunded

<?php else: ?>
    ❌ Cancelled
<?php endif; ?>

</td>

</tr>
<?php endwhile; ?>

</table>

</body>
</html>