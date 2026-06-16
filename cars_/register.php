<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data safely
    $fullname = trim($_POST['fullname']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password1']);
    $confirm  = trim($_POST['confirm_password1'] ?? '');

    // Basic validation (server-side, matches your HTML validation)
    if (!preg_match("/^[a-zA-Z ]+$/", $fullname)) {
        echo "<script>alert('Full name must contain only letters and spaces!'); window.history.back();</script>";
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match("/@gmail\.com$/", $email)) {
        echo "<script>alert('Please enter a valid Gmail address!'); window.history.back();</script>";
        exit;
    }

    if ($password !== $confirm) {
        echo "<script>alert('Passwords do not match!'); window.history.back();</script>";
        exit;
    }

    // Database connection
    $servername = "localhost";
    $username   = "root";
    $passwordDB = ""; // your MySQL root password (empty by default in WAMP)
    $database   = "carbooking";

    $con = new mysqli($servername, $username, $passwordDB, $database);
    if ($con->connect_error) {
        die("Connection failed: " . $con->connect_error);
    }

    // Check if email already exists
    $stmt = $con->prepare("SELECT email FROM register WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo "<script>alert('Email already registered!'); window.history.back();</script>";
        $stmt->close();
        $con->close();
        exit;
    }
    $stmt->close();

    // Insert new user (admin cannot register here)
    $role = 'user';
    $stmt = $con->prepare("INSERT INTO register (fullname, email, password1, role) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $fullname, $email, $password, $role);

    if ($stmt->execute()) {
        echo "<script>alert('Registered successfully! Please log in.'); window.location.href='ind.html';</script>";
    } else {
        echo "<script>alert('Registration failed! Please try again.'); window.history.back();</script>";
    }

    $stmt->close();
    $con->close();
}
?>
