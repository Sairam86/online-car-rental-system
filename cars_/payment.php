<?php
$con = new mysqli("localhost","root","","carbooking");

$id = intval($_GET['booking_id']);
$res = $con->query("SELECT * FROM booking WHERE booking_id=$id");
$row = $res->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $method = $_POST['payment_method'];

    $stmt = $con->prepare("UPDATE booking SET payment_method=?, payment_status='Paid' WHERE booking_id=?");
    $stmt->bind_param("si",$method,$id);
    $stmt->execute();

    header("Location: payment_status.php?booking_id=".$id);
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Payment</title>

<style>
body {
    font-family:Arial;
    background:#2c3e50;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}
.box {
    background:white;
    padding:30px;
    border-radius:10px;
    text-align:center;
    width:350px;
}
img {width:100%; height:180px; border-radius:8px;}

select, input {
    width:100%;
    padding:10px;
    margin:8px 0;
}

button {
    padding:10px;
    width:100%;
    background:green;
    color:white;
    border:none;
}

#upiBox, #cardBox {
    margin-top:10px;
}
</style>
</head>

<body>

<div class="box">

<h2><?= htmlspecialchars($row['carName']) ?></h2>
<img src="<?= htmlspecialchars($row['car_image']) ?>">

<form method="post">

<select name="payment_method" required>
<option value="">Select Payment</option>
<option value="UPI">UPI</option>
<option value="Card">Card</option>
</select>

<!-- UPI -->
<div id="upiBox" style="display:none;">
<p><strong>UPI ID:</strong> carrental@upi</p>
<img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=carrental@upi" width="120">
</div>

<!-- CARD -->
<div id="cardBox" style="display:none;">
<input type="text" placeholder="Card Number">
<input type="text" placeholder="Card Holder Name">
<input type="text" placeholder="Expiry (MM/YY)">
<input type="text" placeholder="CVV">
</div>

<button>Pay Now</button>

</form>

</div>

<script>
document.querySelector("select").addEventListener("change", function(){
    let val = this.value;

    document.getElementById("upiBox").style.display = "none";
    document.getElementById("cardBox").style.display = "none";

    if(val === "UPI"){
        document.getElementById("upiBox").style.display = "block";
    }
    if(val === "Card"){
        document.getElementById("cardBox").style.display = "block";
    }
});
</script>

</body>
</html>