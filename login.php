<?php
session_start();
include 'config.php';

// Check database connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    // Check if the user exists
    $sql = "SELECT * FROM accounts WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Verify the password
        if (password_verify($password, $user['password'])) {

            // 🔐 Prevent session fixation
            session_regenerate_id(true);

            // Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['user_email'] = $user['email'];

            // ✅ Welcome flag (show ONCE)
            $_SESSION['show_welcome'] = true;

            // Redirect to dashboard
            header("Location: admin/dashboard.php");
            exit;
        } else {
            // Invalid password
            $_SESSION['error'] = "Invalid email or password";
            header("location: loginForm.php");
        }
    } else {
        $_SESSION['error'] = "No account found on this email";
        header("location: loginForm.php");
    }
}

$conn->close();
