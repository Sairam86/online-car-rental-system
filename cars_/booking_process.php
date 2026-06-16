<?php
$con = new mysqli("localhost","root","","carbooking");
if ($con->connect_error) die("DB Error");

// GET DATA
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$license = $_POST['license'];
$aadhar = $_POST['aadhar'];
$carName = $_POST['carName'];
$car_image = $_POST['car_image'];
$price = intval($_POST['price']); // ✅ FIX
$pickup_date = $_POST['pickup_date'];
$return_date = $_POST['return_date'];

// INSERT
$stmt = $con->prepare("INSERT INTO booking 
(name,email,phone,license,aadhar,carName,car_image,pickup_date,return_date,price,payment_status)
VALUES (?,?,?,?,?,?,?,?,?,?, 'Pending')");

$stmt->bind_param("sssssssssi",
$name,$email,$phone,$license,$aadhar,
$carName,$car_image,$pickup_date,$return_date,$price
);

if($stmt->execute()){
    $id = $stmt->insert_id;
    header("Location: payment.php?booking_id=".$id);
    exit;
}else{
    echo "Error: ".$stmt->error;
}
?>