<?php
session_start();
if (isset($_SESSION['admin'])) {
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Login Admin</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url('../assets/img/background.webp') no-repeat center center;
            background-size: cover;
            background-color: #f4f4f4;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 15px;
        }

        .login-container {
            background-color: rgba(255, 255, 255, 0.95);
            padding: 30px 20px;
            border-radius: 14px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }

        .login-container img.logo {
            width: 80px;
            margin-bottom: 10px;
        }

        .login-container .logo-text {
            font-weight: bold;
            font-size: 20px;
            margin-bottom: 20px;
            color: #2c3e50;
        }

        h2 {
            color: #2f3542;
            margin-bottom: 20px;
            font-size: 18px;
        }

        input[type="text"], 
        input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            margin: 8px 0 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background-color: #f8f9fa;
            font-size: 16px;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s ease;
            margin-top: 10px;
        }

        button:hover {
            background-color: #2980b9;
        }

        .signup-link {
            margin-top: 20px;
            font-size: 14px;
            color: #333;
        }

        .signup-link a {
            color: #2c3e50;
            text-decoration: none;
            font-weight: 500;
        }

        /* Media queries untuk responsif */
        @media (min-width: 768px) {
            .login-container {
                padding: 40px 30px;
            }
            
            .login-container img.logo {
                width: 90px;
            }
            
            .login-container .logo-text {
                font-size: 22px;
                margin-bottom: 25px;
            }
            
            h2 {
                font-size: 24px;
                margin-bottom: 25px;
            }
            
            input[type="text"], 
            input[type="password"] {
                padding: 14px 20px;
                margin: 10px 0 20px;
                font-size: 16px;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 10px;
                background-size: auto;
            }
            
            .login-container {
                padding: 25px 15px;
                border-radius: 10px;
            }
            
            .login-container img.logo {
                width: 70px;
            }
            
            input[type="text"], 
            input[type="password"] {
                padding: 12px;
                font-size: 15px;
            }
            
            button {
                padding: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <img src="../assets/img/logo.webp" alt="Logo PT Aplikasi Dagang Teknologi" class="logo">
        <div class="logo-text">absensipkl</div>

        <h2>Login Admin</h2>
        <form method="post" action="../controller/login.php">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        <div class="signup-link">
            <p>Belum punya akun? <a href="../view/signup.php">Daftar di sini</a></p>
        </div>
    </div>
</body>
</html>