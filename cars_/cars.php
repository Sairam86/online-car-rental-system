<?php
$con = new mysqli("localhost","root","","carbooking");
if ($con->connect_error) die("DB Error");

$result = $con->query("SELECT * FROM cars ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Cars</title>

<style>
body {font-family:Arial;margin:0;background:#f4f4f9;}

/* NAVBAR */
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

/* SEARCH BAR */
.search-box{
    text-align:center;
    margin:20px;
}
.search-box input{
    width:60%;
    padding:12px;
    border-radius:8px;
    border:1px solid #ccc;
    font-size:16px;
}

/* CAR GRID */
.container{
    display:flex;
    flex-wrap:wrap;
    justify-content:center;
}
.car{
    background:white;
    margin:15px;
    padding:15px;
    width:260px;
    border-radius:10px;
    text-align:center;
}
.car img{
    width:100%;
    height:160px;
    border-radius:8px;
}
.btn{
    background:#f39c12;
    padding:10px;
    color:white;
    text-decoration:none;
    display:inline-block;
    margin-top:10px;
}
</style>

</head>
<body>

<header>
<h2>CarRental</h2>
<nav>
<a href="home.html">Home</a>
<a href="my_bookings.php">Bookings</a>
</nav>
</header>

<h2 style="text-align:center;">Available Cars</h2>

<!-- 🔍 SEARCH BAR -->
<div class="search-box">
<input type="text" id="searchInput" placeholder="Search car (name, features...)" onkeyup="filterCars()">
</div>

<div class="container">

<?php while($car=$result->fetch_assoc()): 
$text = strtolower($car['name']." ".$car['features']);
?>

<div class="car" data-text="<?= htmlspecialchars($text) ?>">

<img src="<?= htmlspecialchars($car['image_url']) ?>">
<h3><?= htmlspecialchars($car['name']) ?></h3>
<p><?= htmlspecialchars($car['features']) ?></p>
<p>₹<?= $car['price_per_day'] ?>/day</p>

<a class="btn"
href="booking.html?carName=<?= urlencode($car['name']) ?>&car_image=<?= urlencode($car['image_url']) ?>&price=<?= $car['price_per_day'] ?>">
Book Now
</a>

</div>

<?php endwhile; ?>

</div>

<!-- 🔥 SEARCH SCRIPT -->
<script>
function filterCars(){
    let input = document.getElementById("searchInput").value.toLowerCase();
    let cards = document.querySelectorAll(".car");

    cards.forEach(card => {
        let text = card.getAttribute("data-text");
        card.style.display = text.includes(input) ? "block" : "none";
    });
}
</script>

</body>
</html>