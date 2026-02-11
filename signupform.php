<?php
include 'config.php'; 
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="./style/design.css">
  <title>Admin Register</title>
</head>
<body>

  <div class="layer layer1"></div>
  <div class="layer layer2"></div>
  <div class="layer layer3"></div>
  <div class="layer layer4"></div>

  <div class="loginForm">
    <div class="login">
      <h2>REGISTER</h2>
      <form action="register.php" method="POST">
        <label for="name">Full Name</label>
        <input type="text" id="name" name="name" placeholder="Enter your full name" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="Enter your email" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Enter your password" required>

        <label for="confirm-password">Confirm Password</label>
        <input type="password" id="confirm-password" name="confirm_password" placeholder="Confirm your password" required>

        <button type="submit">Register</button>
      </form>
      <span>Already have an account?</span>
      <a href="loginform.php">Login</a>
    </div>
  </div>

</body>
</html>