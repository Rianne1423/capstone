<?php
session_start();
include 'config.php';

if (isset($_SESSION['user_id'])) {
    header("Location: ./admin/dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="./style/design.css">
    <link rel="stylesheet" href="./style/index.css">
    <link href="https://fonts.googleapis.com/css2?family=Segoe+UI:wght@400;600;700&family=Material+Symbols+Outlined" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <title>Admin Login</title>
    <style>
        body, html {
            margin: 0;
            padding: 0;
            height: 100%;
            width: 100%;
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: #004e92; 
            overflow: hidden;
        }

        .live-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #004e92 0%, #000428 100%);
            z-index: -1;
        }

        /* Animated Bubbles */
        .circles {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            overflow: hidden; margin: 0; padding: 0;
        }

        .circles li {
            position: absolute; display: block; list-style: none;
            width: 20px; height: 20px; background: rgba(255, 255, 255, 0.1);
            animation: animate 25s linear infinite; bottom: -150px;
        }

        .circles li:nth-child(1) { left: 25%; width: 80px; height: 80px; animation-delay: 0s; }
        .circles li:nth-child(2) { left: 10%; width: 20px; height: 20px; animation-delay: 2s; animation-duration: 12s; }
        .circles li:nth-child(3) { left: 70%; width: 20px; height: 20px; animation-delay: 4s; }
        .circles li:nth-child(4) { left: 40%; width: 60px; height: 60px; animation-delay: 0s; animation-duration: 18s; }
        .circles li:nth-child(5) { left: 65%; width: 20px; height: 20px; animation-delay: 0s; }
        .circles li:nth-child(6) { left: 75%; width: 110px; height: 110px; animation-delay: 3s; }

        @keyframes animate {
            0% { transform: translateY(0) rotate(0deg); opacity: 1; border-radius: 0; }
            100% { transform: translateY(-1000px) rotate(720deg); opacity: 0; border-radius: 50%; }
        }

        .loginForm {
            position: fixed;
            top: 50%; left: 50%; transform: translate(-50%, -50%);
            display: flex; justify-content: center; align-items: center;
            width: 95%; max-width: 720px; z-index: 2000;
        }

        .login-wrapper {
            display: flex; flex-direction: row; width: 100%; min-height: 420px;
            border-radius: 16px; overflow: hidden;
            box-shadow: 0 30px 70px rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(0, 13, 26, 0.8);
            backdrop-filter: blur(10px);
        }

        .login-image {
            flex: 1; display: flex; flex-direction: column; justify-content: center;
            align-items: center; background: rgba(0, 78, 146, 0.3);
            color: #fff; padding: 30px;
        }

        .login-image img { max-width: 130px; height: auto; margin-bottom: 15px; }

        .login {
            flex: 1.2; padding: 40px; display: flex; flex-direction: column; justify-content: center;
        }

        .login h2 { color: #ffffff; text-align: center; font-weight: 700; margin-bottom: 25px; }
        .login label { color: #80bfff; font-size: 13px; display: block; margin-bottom: 6px; }
        
        /* Container for password field and eye icon */
        .password-container {
            position: relative;
            width: 100%;
        }

        .login input {
            width: 100%; padding: 12px; margin-bottom: 20px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(0, 123, 255, 0.3);
            border-radius: 8px; color: white;
        }

        /* Styling for the eye icon */
        .toggle-password {
            position: absolute;
            right: 12px;
            top: 12px;
            cursor: pointer;
            color: #80bfff;
            user-select: none;
        }

        .login button {
            width: 100%; padding: 12px;
            background: linear-gradient(90deg, #0052cc, #007bff);
            color: white; border: none; border-radius: 8px;
            font-weight: 700; cursor: pointer; transition: 0.3s;
        }

        .login button:hover { filter: brightness(1.2); }

        .top-bar { position: fixed; top: 0; width: 100%; z-index: 1000; padding: 15px 20px; }
    </style>
</head>

<body>
    <div class="live-bg">
        <ul class="circles">
            <li></li><li></li><li></li><li></li><li></li><li></li>
        </ul>
    </div>

    <?php include './include/aside2.php'; ?>

    <div class="top-bar d-flex justify-content-between align-items-center">
        <a id="toggle-sidebar" href="#" style="color: #ffffff; text-decoration: none;">
            <span class="material-symbols-outlined" style="font-size: 28px;">menu</span>
        </a>
    </div>

    <div class="loginForm">
        <div class="login-wrapper">
            <div class="login-image">
                <img src="./img/CPSU_thumbnail_no_bg.png" alt="Logo">
                <div class="logo-text">LANGUAGE TRANSLATOR</div>
            </div>

            <div class="login">
                <h2>LOGIN</h2>

                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger py-2" style="font-size: 13px; background: rgba(255,0,0,0.2); border: 1px solid red; color: white;">
                        <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                    </div>
                <?php endif; ?>
                
                <form action="login.php" method="POST">
                    <label for="email">Email Address</label>
                    <input type="text" id="email" name="email" placeholder="Enter email" required>

                    <label for="password">Password</label>
                    <div class="password-container">
                        <input type="password" id="password" name="password" placeholder="Enter password" required>
                        <span class="material-symbols-outlined toggle-password" id="togglePassword">visibility</span>
                    </div>

                    <button type="submit">Log In</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Password Visibility Toggle
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');

        togglePassword.addEventListener('click', function () {
            // toggle the type attribute
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            
            // toggle the eye icon
            this.textContent = type === 'password' ? 'visibility' : 'visibility_off';
        });

        // Sidebar Toggle
        document.addEventListener("DOMContentLoaded", function() {
            const toggleButton = document.getElementById("toggle-sidebar");
            const topBar = document.querySelector(".top-bar");
            const sidebar = document.getElementById("sidebar") || document.querySelector("aside");

            if(toggleButton) {
                toggleButton.addEventListener("click", function(e) {
                    e.preventDefault();
                    if (sidebar) sidebar.classList.toggle("collapsed");
                    if (topBar) topBar.classList.toggle("collapsed");
                });
            }
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>