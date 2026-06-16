<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $email = trim($_POST['email']);
    $password = trim($_POST['password1']);

    // Database connection
    $servername = "localhost";
    $username   = "root";
    $dbpassword = "";
    $database   = "carbooking";

    $con = new mysqli($servername, $username, $dbpassword, $database);
    if ($con->connect_error) {
        die("Connection failed: " . $con->connect_error);
    }

    // Prepare SQL to fetch user/admin by email
    $sql = "SELECT * FROM register WHERE email = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        // Compare plain text password
        if ($password === $row['password1']) {
            // Set session variables
            $_SESSION['fullname'] = $row['fullname'];
            $_SESSION['email']    = $row['email'];
            $_SESSION['role']     = $row['role'];

            // Redirect based on role
            if ($row['role'] === 'admin') {
                echo "<script>
                        alert('Admin Login Successful!');
                        window.location.href='admin_dashboard.php';
                      </script>";
            } else {
                echo "<script>
                        alert('User Login Successful!');
                        window.location.href='home.html';
                      </script>";
            }
        } else {
            echo "<script>
                    alert('Incorrect password!');
                    window.history.back();
                  </script>";
        }
    } else {
        echo "<script>
                alert('Email not found!');
                window.history.back();
              </script>";
    }

    $stmt->close();
    $con->close();
}
?>
